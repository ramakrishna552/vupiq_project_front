<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>VUPIQ Build</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Orbitron Font -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('images/vupiq-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/vupiq-logo.png') }}">

    <!-- styles -->
    <link rel="stylesheet" href="{{ asset('css/faqs.css') }}"> 
    
</head>

<body class="user-layout">

    {{--  USER HEADER (after login) --}}
    @include('layouts.user-header')

    <!-- PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

    {{-- SAME FOOTER --}}
    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')

</body>
</html>
