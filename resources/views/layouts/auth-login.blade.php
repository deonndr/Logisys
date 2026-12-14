<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Logisys') }} - Login</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white text-[#1C1B1F] antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif;">
        <div id="login-stage" class="flex min-h-screen w-full items-center justify-center overflow-x-hidden bg-white xl:h-screen xl:overflow-hidden">
            {{ $slot }}
        </div>
        <script>
            (function () {
                var artboard = document.getElementById('login-artboard');
                function fit() {
                    if (window.innerWidth >= 1280) {
                        var scale = Math.min(window.innerWidth / 1451, window.innerHeight / 816);
                        artboard.style.transformOrigin = 'center center';
                        artboard.style.transform = 'scale(' + scale + ')';
                    } else {
                        artboard.style.transform = 'none';
                    }
                }
                fit();
                window.addEventListener('resize', fit);
            })();
        </script>
    </body>
</html>
