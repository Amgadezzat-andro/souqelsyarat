@component('mail::message')
# New Contact Message

**Name:** {{ $messageModel->name }}
**Email:** {{ $messageModel->email ?: '—' }}
**Phone:** {{ $messageModel->phone ?: '—' }}
**Subject:** {{ $messageModel->subject ?: '—' }}
**Received:** {{ $messageModel->created_at->format('Y-m-d H:i') }} ({{ $messageModel->created_at->diffForHumans() }})

---
{{ $messageModel->message }}

@component('mail::panel')
IP: {{ $messageModel->ip_address ?: '—' }}
UA: {{ Str::limit($messageModel->user_agent,120) ?: '—' }}
@endcomponent

@component('mail::button', ['url' => route('admin.contact-messages.show',$messageModel)])
View in Admin
@endcomponent

Thanks,
{{ config('app.name') }}
@endcomponent
