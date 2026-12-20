@php($m = $contactMessage)
<x-mail::message :preheader="$body">
{!! nl2br(e($body)) !!}

<x-mail::panel>
**Em {{ $m->created_at->format('d/m/Y \à\s H:i') }}, {{ $m->name }} escreveu pelo site:**<br>
*{{ $m->subject }}*<br><br>
{!! nl2br(e($m->message)) !!}
</x-mail::panel>
</x-mail::message>
