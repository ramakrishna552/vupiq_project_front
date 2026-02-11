<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VUPIQ Build - @yield('title', 'Dashboard')</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<!-- Bootstrap Icons (for bi-trash) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">


    <!-- Bootstrap 5 CSS with integrity check -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">
    
    <!-- Orbitron Font -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&display=swap" 
          rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/vupiq-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/vupiq-logo.png') }}">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/faqs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user_pricing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/history.css') }}">
    <link rel="stylesheet" href="{{ asset('css/payment.css') }}">
    <link rel="stylesheet" href="{{ asset('css/support_ticket.css') }}">

    <link rel="stylesheet" href="{{ asset('css/profile-setting.css') }}">

    <link rel="stylesheet" href="{{ asset('css/change-password.css') }}">

    
    <!-- Page-specific styles -->
    @stack('styles')
    
</head>

<body class="user-layout">
    {{-- USER HEADER (after login) --}}
    @include('layouts.user-header')

    <!-- PAGE CONTENT -->
    <main class="main-content">
        @yield('content')
        
    </main>

    {{-- FOOTER --}}
    @include('layouts.footer')

    <!-- Bootstrap 5 Bundle JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
            crossorigin="anonymous"></script>
    
    <!-- jQuery (if needed) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" 
            integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" 
            crossorigin="anonymous"></script>
    
    <!-- Page-specific scripts -->
    @yield('scripts')
    @stack('scripts')
    
</body>
</html>