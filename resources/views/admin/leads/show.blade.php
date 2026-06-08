@extends('layouts.admin')

@section('title', 'View Lead')
@section('page-title', 'Lead Details')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">{{ $lead->name }}</h2>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 text-sm rounded-full
                        {{ $lead->type === 'buy' ? 'bg-brand-primary/10 text-brand-primary' : '' }}
                        {{ $lead->type === 'sell' ? 'bg-purple-100 text-purple-800' : '' }}
                        {{ $lead->type === 'financing' ? 'bg-yellow-100 text-yellow-800' : '' }}
                    ">
                        {{ ucfirst($lead->type) }}
                    </span>
                    <span class="px-3 py-1 text-sm rounded-full
                        {{ $lead->status === 'new' ? 'bg-brand-primary/10 text-brand-primary' : '' }}
                        {{ $lead->status === 'contacted' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $lead->status === 'converted' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $lead->status === 'lost' ? 'bg-red-100 text-red-800' : '' }}
                    ">
                        {{ ucfirst($lead->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-1">Name</h4>
                    <p class="text-lg text-gray-900">{{ $lead->name }}</p>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-1">Phone</h4>
                    <p class="text-lg text-gray-900">
                        <a href="tel:{{ $lead->phone }}" class="text-brand-primary hover:underline">{{ $lead->phone }}</a>
                    </p>
                </div>

                @if($lead->email)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Email</h4>
                        <p class="text-lg text-gray-900">
                            <a href="mailto:{{ $lead->email }}" class="text-brand-primary hover:underline">{{ $lead->email }}</a>
                        </p>
                    </div>
                @endif
            </div>

            @if($lead->type === 'buy')
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Buy Request Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Budget</h4>
                        <p class="text-lg text-gray-900">@price($lead->budget)</p>
                    </div>

                    @if($lead->brand)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Preferred Brand</h4>
                            <p class="text-lg text-gray-900">{{ $lead->brand }}</p>
                        </div>
                    @endif

                    @if($lead->model)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Preferred Model</h4>
                            <p class="text-lg text-gray-900">{{ $lead->model }}</p>
                        </div>
                    @endif

                    @if($lead->message)
                        <div class="md:col-span-2">
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Additional Notes</h4>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $lead->message }}</p>
                        </div>
                    @endif
                </div>
            @elseif($lead->type === 'sell')
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Sell Request Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Brand</h4>
                        <p class="text-lg text-gray-900">{{ $lead->brand }}</p>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Model</h4>
                        <p class="text-lg text-gray-900">{{ $lead->model }}</p>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Year</h4>
                        <p class="text-lg text-gray-900">{{ $lead->year }}</p>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Mileage</h4>
                        <p class="text-lg text-gray-900">{{ number_format($lead->mileage) }} km</p>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Condition</h4>
                        <p class="text-lg text-gray-900">{{ ucfirst($lead->condition) }}</p>
                    </div>

                    @if($lead->message)
                        <div class="md:col-span-2">
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Additional Notes</h4>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $lead->message }}</p>
                        </div>
                    @endif

                    @if($lead->photos)
                        <div class="md:col-span-2">
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Photos</h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach(json_decode($lead->photos) as $photo)
                                    <a href="{{ Storage::url($photo) }}" target="_blank" class="block">
                                        <img src="{{ Storage::url($photo) }}" alt="Car photo" class="w-full h-32 object-cover rounded-lg">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Financing Request Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Financing Amount</h4>
                        <p class="text-lg text-gray-900">@price($lead->amount)</p>
                    </div>

                    @if($lead->message)
                        <div class="md:col-span-2">
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Additional Notes</h4>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $lead->message }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <div class="mt-8 pt-6 border-t">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Submitted</h4>
                        <p class="text-gray-900">{{ $lead->created_at->format('F d, Y H:i') }}</p>
                        <p class="text-sm text-gray-500">{{ $lead->created_at->diffForHumans() }}</p>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Last Updated</h4>
                        <p class="text-gray-900">{{ $lead->updated_at->format('F d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 bg-gray-50 border-t space-y-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <form action="{{ route('admin.leads.update-status', $lead) }}" method="POST" class="flex items-center space-x-3" id="status-form">
                    @csrf
                    <label for="status" class="text-sm font-medium text-gray-700">Update Status:</label>
                    <select name="status" id="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary">
                        <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>Converted</option>
                        <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow">Update</button>
                    <span id="status-feedback" class="text-xs text-gray-500 hidden">Saved</span>
                </form>
                <a href="{{ route('admin.leads.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Back to List</a>
            </div>

            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Internal Notes</h3>
                <form action="{{ route('admin.leads.add-note', $lead) }}" method="POST" class="mb-6">
                    @csrf
                    <div class="flex flex-col md:flex-row gap-4">
                        <textarea name="note" rows="2" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary" placeholder="Add a note for the team..." required></textarea>
                        <button type="submit" class="px-5 h-11 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow self-start">Add Note</button>
                    </div>
                    @error('note')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </form>
                @if($lead->notes->isEmpty())
                    <p class="text-sm text-gray-500">No notes yet.</p>
                @else
                    <ul class="space-y-4">
                        @foreach($lead->notes as $note)
                            <li class="p-4 bg-white border rounded-lg shadow-sm">
                                <div class="flex items-start justify-between">
                                    <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $note->note }}</p>
                                    <span class="ml-4 text-[10px] uppercase tracking-wide text-gray-400">{{ $note->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">By {{ $note->user->name }}</div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        @push('scripts')
        <script>
        document.getElementById('status-form').addEventListener('submit', function(e){
            e.preventDefault();
            const form = e.target;
            const data = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept':'application/json' },
                body: data
            }).then(r=>r.json()).then(j=>{
                if(j.success){
                    const fb = document.getElementById('status-feedback');
                    fb.classList.remove('hidden');
                    setTimeout(()=>fb.classList.add('hidden'), 2000);
                }
            });
        });
        </script>
        @endpush
    </div>
</div>
@endsection
