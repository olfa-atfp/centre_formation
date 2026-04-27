<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>@yield('title') — CFPTI Tozeur</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries -->
    <link href="{{ asset('Front_template/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Front_template/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Bootstrap + Style -->
    <link href="{{ asset('Front_template/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Front_template/css/style.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #f0f4f8;
        }

        .navbar-transparent {
            position: absolute !important;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 999;
            background: transparent !important;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .section-wrapper {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(10,45,69,0.08);
            margin: 0 1rem 2rem 1rem;
            overflow: hidden;
        }

        .navbar-transparent .dropdown-menu {
            background: rgba(10,29,45,0.97) !important;
            backdrop-filter: blur(12px);
        }
    </style>

    @stack('styles')
</head>

<body>

@include('Front.layout.nav')

<main id="mainContent">
    @yield('content')
</main>

@include('Front.layout.footer')
@include('Front.layout.backtotop')
@include('Front.layout.spinner')

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('Front_template/lib/wow/wow.min.js') }}"></script>
<script src="{{ asset('Front_template/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('Front_template/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('Front_template/lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('Front_template/js/main.js') }}"></script>

@stack('scripts')
</body>
</html>