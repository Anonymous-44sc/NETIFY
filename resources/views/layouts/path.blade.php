<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Netify | @yield('title')</title>

    {{-- CSS --}}
    <link rel="website icon" type="png" href="img/Netify-logo-white.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body>
    <div id="scroll-bg"></div>
    {{-- NAVBAR --}}
    {{-- @include('components.nav') --}}

    {{-- MAIN CONTENT --}}
    <main class="container mt-4">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('components.footer')

</body>

</html>
