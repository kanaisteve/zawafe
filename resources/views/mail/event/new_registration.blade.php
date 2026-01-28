<x-mail::message>
# New {{ $type }} Registration

{{ $message }}

<x-mail::button :url="$url">
View Event Details
</x-mail::button>

Thank you for using our platform!

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
