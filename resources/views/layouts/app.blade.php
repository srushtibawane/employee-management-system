<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? ($pageTitle ?? 'EMS Dashboard') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans overflow-hidden">

    <div class="flex h-screen">

        @include('dashboard.partials.sidebar')

        <div id="overlay" class="fixed inset-0 bg-black/40 hidden z-30 md:hidden"></div>

        <main class="flex-1 overflow-y-auto w-full">

            <section class="">
                @yield('header')
            </section>  

            <section class="p-4 md:p-6">
                @yield('content')
            </section>

        </main>

    </div>

    <script>
        const sidebar = document.getElementById("sidebar");
        const menuBtn = document.getElementById("menuBtn");
        const closeBtn = document.getElementById("closeBtn");
        const overlay = document.getElementById("overlay");

        if (menuBtn) {
            menuBtn.addEventListener("click", () => {
                sidebar.classList.remove("left-[-100%]");
                sidebar.classList.add("left-0");
                overlay.classList.remove("hidden");
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener("click", () => {
                sidebar.classList.remove("left-0");
                sidebar.classList.add("left-[-100%]");
                overlay.classList.add("hidden");
            });
        }

        if (overlay) {
            overlay.addEventListener("click", () => {
                sidebar.classList.remove("left-0");
                sidebar.classList.add("left-[-100%]");
                overlay.classList.add("hidden");
            });
        }
    </script>

    @stack('scripts')

</body>

</html>
