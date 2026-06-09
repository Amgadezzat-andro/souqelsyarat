<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\ActivityLogger;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class LeadController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:leads.view', only: ['index', 'show', 'exportCsv']),
            new Middleware('permission:leads.manage', only: ['updateStatus', 'addNote', 'destroy']),
        ];
    }

    public function index(Request $request)
    {
        $query = Lead::query();

        // Filter by type
        if ($request->has('type') && $request->type != '') {
            $query->where('lead_type', $request->type);
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $leads = $query->latest()->paginate(20);

        return view('admin.leads.index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        return view('admin.leads.show', compact('lead'));
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,converted,lost',
        ]);

    $before = $lead->status;
    $lead->update(['status' => $validated['status']]);
    ActivityLogger::log('lead.status_changed', $lead, ['before' => $before, 'after' => $lead->status]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Lead status updated successfully.');
    }

    public function addNote(Request $request, Lead $lead)
    {
        $data = $request->validate([
            'note' => 'required|string|max:5000',
        ]);

        $note = LeadNote::create([
            'lead_id' => $lead->id,
            'user_id' => Auth::id(),
            'note' => $data['note'],
        ]);
        ActivityLogger::log('lead.note_added', $lead, ['note_id' => $note->id]);

        return redirect()->back()->with('success', 'Note added.');
    }

    public function destroy(Lead $lead)
    {
    $snapshot = $lead->toArray();
    $lead->delete();
    ActivityLogger::log('lead.deleted', null, ['attributes' => $snapshot], $snapshot['id'] ?? null);

        return redirect()->route('admin.leads.index')
            ->with('success', 'Lead deleted successfully.');
    }

    public function exportCsv()
    {
        $leads = Lead::all();
        $filename = 'leads_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($leads) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Type', 'Status', 'Name', 'Phone', 'Email', 'Car Type/Model', 'Price', 'Created At']);

            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id,
                    $lead->lead_type,
                    $lead->status,
                    $lead->name,
                    $lead->phone,
                    $lead->email,
                    $lead->car_type_model,
                    $lead->lead_type == 'buy' ? $lead->target_price : $lead->asking_price,
                    $lead->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
