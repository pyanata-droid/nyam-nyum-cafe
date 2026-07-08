<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nyam Nyum Cafe</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="overflow-x-hidden">

    <!-- Background -->
    <div class="fixed inset-0">

        <img
            src="{{ asset('images/galaxy.png') }}"
            class="w-full h-full object-cover object-center">

        <div class="absolute inset-0 bg-slate-900/55"></div>

    </div>

    <!-- Login -->
    <div class="relative z-10 min-h-screen flex justify-center px-4 py-12">

        <div class="flex items-center">

            {{ $slot }}

        </div>

    </div>

</body>

</html>