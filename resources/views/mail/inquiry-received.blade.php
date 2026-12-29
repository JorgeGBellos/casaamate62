<x-mail::message>
# Nuevo {{ $kind === 'volunteer' ? 'voluntariado' : 'contacto' }}

@foreach ($payload as $label => $value)
**{{ $label }}:** {{ $value }}

@endforeach

Revisa el detalle en el panel: {{ url('/admin') }}

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>
