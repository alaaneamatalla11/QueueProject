{{-- <x-mail::message>
# Introduction

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message> --}}


<html>
<head><title>Newsletter</title></head>
<body>
    <h2>{{ $content }}</h2>
    <p>شكراً لاهتمامك ✨</p>
</body>
</html>
