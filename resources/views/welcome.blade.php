<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="refresh" content="0;url={{ route('dashboard') }}">
        <title>{{ config('app.name', 'HBMS')</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <script>
            window.location.replace("{{ route('dashboard') }}");
       </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
   </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        <p class="p-8 text-sm text-gray-500">
            Redirecting to <a class="text-[#7793b2] hover:underline" href="{{ route('dashboard') }}">dashboard</a>&hellip;
       </p>
   </body>
</html>
