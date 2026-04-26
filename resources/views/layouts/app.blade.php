<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <title>@yield('title', 'PLV Website')</title>
    
    <link rel="icon" href="{{ asset('uploads/PLVFav.png') }}" type="image/png">
</head>
<body>

    <div class="user-dashboard-container">

        {{-- SIDEBAR --}}
        @include('layouts.sidebar')

        {{-- MAIN WRAPPER --}}
        <div class="user-main-wrapper">
            
            {{-- TOP BAR --}}
            @include('layouts.navbar')

            {{-- PAGE CONTENT --}}
            <main class="user-dashboard-content">
                @yield('content')
            </main>
        </div>

    </div>

    @include('partials.global-swal')
    @yield('scripts')
</body>
</html>