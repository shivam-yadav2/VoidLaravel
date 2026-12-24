New enquiry from the website contact form.

Name:     {{ $lead->name }}
Email:    {{ $lead->email }}
Phone:    {{ $lead->phone ?: '—' }}
Company:  {{ $lead->company ?: '—' }}
Wants:    {{ $lead->kind ?: '—' }}
Budget:   {{ $lead->budget ?: '—' }}
Received: {{ $lead->created_at->displayTz()->format('d M Y, H:i T') }}

What they're building:
{{ $lead->brief }}

@if ($lead->whatsappUrl())
Reply on WhatsApp: {{ $lead->whatsappUrl() }}
@endif
Open in admin: {{ route('admin.leads.show', $lead) }}
