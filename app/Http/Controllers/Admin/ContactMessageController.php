<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ContactMessageController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:contact_messages.view', only: ['index', 'show']),
            new Middleware('permission:contact_messages.manage', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $query = ContactMessage::query()->latest();
        if ($search = $request->get('q')) {
            $query->where(function($q) use ($search){
                                $q->where('name','like',"%$search%")
                                    ->orWhere('email','like',"%$search%")
                                    ->orWhere('phone','like',"%$search%")
                                    ->orWhere('subject','like',"%$search%")
                                    ->orWhere('message','like',"%$search%");
            });
        }
        $messages = $query->paginate(25)->withQueryString();
        return view('admin.contact-messages.index', compact('messages'));
    }

    public function show(ContactMessage $contactMessage)
    {
        return view('admin.contact-messages.show', ['message' => $contactMessage]);
    }

    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();
        return redirect()->route('admin.contact-messages.index')->with('success','Message deleted.');
    }
}
