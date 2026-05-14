<x-mail::message>
# {{ $website->url }} is down!

{{ $website->url }} is down!

We detected that **{{ $website->url }}** is unreachable as of {{ now()->toDateTimeString() }} UTC.

Please investigate and take the necessary action.

*This is an automated message. Please do not reply to this email.*
</x-mail::message>
