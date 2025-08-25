<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('style/style.css') }}">
    <link rel="stylesheet" href="{{ asset('style/font.css') }}">
    <link rel="stylesheet" href="{{ asset('icon/icon.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script defer src="//unpkg.com/alpinejs"></script>

    @livewireStyles


    <style>
        #content-loader-overlay {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.7);
            z-index: 50;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .loader-circle {
            width: 48px;
            height: 48px;
            border: 6px solid rgba(59, 130, 246, 0.2);
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="flex min-h-screen bg-gray-100 overflow-x-hidden">
    @unless (Request::is('login'))
        @include('sidebar')
    @endunless

    <div id="main-content-area"
        class="relative flex-1 flex flex-col @unless(Request::is('login')) lg:ml-64 @endunless transition-all duration-300 ease-in-out">
        <div id="content-loader-overlay">
            <div class="loader-circle"></div>
        </div>

        @unless (Request::is('login'))
            @include('header')
        @endunless

        @yield('content')

        @unless (Request::is('login'))
            @include('footer')
        @endunless
    </div>

    <script src="{{ asset('js/app.js') }}"></script>

    @livewireScripts
    <script src="{{ asset('js/app.js') }}"></script>
    @livewireScripts
    <script>
        // Listen for the Livewire event to open the modal
        Livewire.on('show-employee-modal', ({ employeeId, mode }) => {
            // Dispatch the event to the EmployeModal component directly
            // No setTimeout needed here, Livewire handles component mounting.
            Livewire.dispatch('open-employee-modal-for-id', { employeeId: employeeId, mode: mode });
        });
    </script>

    @livewireScripts

</body>

</html>