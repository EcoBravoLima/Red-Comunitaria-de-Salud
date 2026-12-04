<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal de Clínicas Comunitarias') - Red de Salud Pública</title>

    <!-- Tailwind CSS CDN con configuración personalizada -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#075985',
                            800: '#0c4a6e',
                            900: '#082f49'
                        },
                        accent: {
                            500: '#f97316',
                            600: '#ea580c'
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Fuentes Google: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Estilos y transiciones complementarias -->
    <link rel="stylesheet" href="{{ asset('css/transiciones.css') }}">

    <style>
        /* Tipografía Fluida y Adaptativa Automática (Mobile-First) */
        html {
            font-size: 14.5px;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        @media (min-width: 768px) {
            html {
                font-size: 15.5px;
            }
        }

        @media (min-width: 1024px) {
            html {
                font-size: 16px;
            }
        }

        @media (min-width: 1440px) {
            html {
                font-size: 16.5px;
            }
        }

        p, span, li, input, select, textarea {
            line-height: 1.6;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased">

    @include('components.header')

    <!-- Contenido Dinámico de la Página -->
    <main class="flex-grow page-transition" id="main-content">
        @yield('content')
    </main>

    @include('components.footer')

    <!-- Script para Toggle de Menú Móvil -->
    <script>
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                menuBtn.setAttribute('aria-expanded', !isHidden);
                if (isHidden) {
                    menuIcon.classList.remove('fa-xmark');
                    menuIcon.classList.add('fa-bars');
                } else {
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-xmark');
                }
            });
        }
    </script>
</body>
</html>
