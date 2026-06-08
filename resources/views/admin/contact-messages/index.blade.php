@extends('layouts.admin')

@section('title','Contact Messages')
@section('page-title','Contact Messages')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <form method="GET" class="mb-4 flex items-center gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="px-4 py-2 border rounded-lg w-64" />
        <button class="px-4 py-2 bg-brand-primary text-white rounded-lg">Search</button>
        @if(request('q'))
            <a href="{{ route('admin.contact-messages.index') }}" class="text-sm text-gray-500">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <th class="px-3 py-2">Date</th>
                    <th class="px-3 py-2">Name</th>
                    <th class="px-3 py-2">Contact</th>
                    <th class="px-3 py-2">Subject</th>
                    <th class="px-3 py-2">Excerpt</th>
                    <th class="px-3 py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($messages as $msg)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 whitespace-nowrap text-gray-500">{{ $msg->created_at->format('Y-m-d H:i') }}</td>
                        <td class="px-3 py-2 font-medium">{{ $msg->name }}</td>
                        <td class="px-3 py-2 text-xs">
                            @if($msg->email)<a href="mailto:{{ $msg->email }}" class="text-brand-primary hover:underline">{{ $msg->email }}</a><br>@endif
                            @if($msg->phone)<a href="tel:{{ $msg->phone }}" class="text-gray-700 hover:underline">{{ $msg->phone }}</a>@endif
                        </td>
                        <td class="px-3 py-2">{{ Str::limit($msg->subject,40) }}</td>
                        <td class="px-3 py-2 text-gray-500">{{ Str::limit($msg->message,60) }}</td>
                        <td class="px-3 py-2 text-right space-x-2">
                            <a href="{{ route('admin.contact-messages.show',$msg) }}" class="text-brand-primary hover:underline">View</a>
                            <form action="{{ route('admin.contact-messages.destroy',$msg) }}" method="POST" class="inline" onsubmit="return confirm('Delete this message?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-6 text-center text-gray-500">No messages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $messages->links() }}</div>
</div>
@endsection
