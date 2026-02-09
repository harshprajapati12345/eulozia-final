<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fashion Store')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#000000',
                        secondary: '#FFFFFF',
                        accent: '#D1D5DB',
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
</head>

<body class="bg-primary text-secondary font-sans">
    <!-- Top Marquee -->
    <div class="bg-primary text-secondary py-2 overflow-hidden relative">
        <div class="animate-marquee whitespace-nowrap">
            <span class="mx-4">✨ Free shipping on orders over $50 ✨</span>
            <span class="mx-4">🎁 New collection just dropped! 🎁</span>
            <span class="mx-4">🔥 Limited time offer: 20% off hoodies 🔥</span>
            <span class="mx-4">✨ Free shipping on orders over $50 ✨</span>
            <span class="mx-4">🎁 New collection just dropped! 🎁</span>
            <span class="mx-4">🔥 Limited time offer: 20% off hoodies 🔥</span>
        </div>
    </div>

    @include('partials.header')

    <main class="py-0">
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Modals and Drawers -->
    @include('partials.cart-drawer')
    @include('partials.login-modal')
    @include('partials.signup-modal')

    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>
