@extends('layouts.admin')

@section('title','Message #'.$message->id)
@section('page-title','Contact Message')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h2 class="text-xl font-semibold">Message from {{ $message->name }}</h2>
                <p class="text-xs text-gray-500 mt-1">Received {{ $message->created_at->diffForHumans() }} ({{ $message->created_at->format('Y-m-d H:i') }})</p>
            </div>
            <form action="{{ route('admin.contact-messages.destroy',$message) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                @csrf @method('DELETE')
                <button type="submit" class="px-3 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700">Delete</button>
            </form>
        </div>
        <dl class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
            <div>
                <dt class="font-medium text-gray-600">Name</dt>
                <dd class="mt-1">{{ $message->name }}</dd>
            </div>
            <div>
                <dt class="font-medium text-gray-600">Email</dt>
                <dd class="mt-1">@if($message->email)<a href="mailto:{{ $message->email }}" class="text-brand-primary hover:underline">{{ $message->email }}</a>@else <span class="text-gray-400">—</span>@endif</dd>
            </div>
            <div>
                <dt class="font-medium text-gray-600">Phone</dt>
                <dd class="mt-1">@if($message->phone)<a href="tel:{{ $message->phone }}" class="hover:underline">{{ $message->phone }}</a>@else <span class="text-gray-400">—</span>@endif</dd>
            </div>
            <div class="md:col-span-3">
                <dt class="font-medium text-gray-600">Subject</dt>
                <dd class="mt-1">{{ $message->subject ?: '—' }}</dd>
            </div>
            <div class="md:col-span-3">
                <dt class="font-medium text-gray-600">Message</dt>
                <dd class="mt-1 whitespace-pre-line bg-gray-50 p-4 rounded border">{{ $message->message }}</dd>
            </div>
            <div>
                <dt class="font-medium text-gray-600">IP Address</dt>
                <dd class="mt-1">{{ $message->ip_address ?: '—' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="font-medium text-gray-600">User Agent</dt>
                <dd class="mt-1 text-xs text-gray-500 break-all">{{ $message->user_agent ?: '—' }}</dd>
            </div>
        </dl>
        <div class="mt-6 flex space-x-3">
            <a href="{{ route('admin.contact-messages.index') }}" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg">Back</a>
            @if($message->email)
                <a href="mailto:{{ $message->email }}?subject=Re: {{ rawurlencode($message->subject ?? 'Your inquiry') }}" class="px-4 py-2 text-sm bg-brand-primary text-white rounded-lg hover:bg-brand-primary/90">Reply by Email</a>
            @endif
            @if($message->phone)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$message->phone) }}" target="_blank" class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700">WhatsApp</a>
            @endif
        </div>
    </div>
</div>
@endsection
