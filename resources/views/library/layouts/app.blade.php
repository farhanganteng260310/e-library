<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="E-Library - Your digital library for borrowing and reading books online">
    <meta name="keywords" content="e-library, books, digital library, borrowing">
    <meta name="author" content="E-Library Team">
    <meta name="theme-color" content="#1F2937">
    <title>@yield('title', 'E-Library')</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Styles Stack -->
    @stack('styles')

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #F9FAFB;
        }

        /* Smooth transitions */
        .transition-smooth {
            transition: all 0.3s ease-in-out;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #F3F4F6;
        }

        ::-webkit-scrollbar-thumb {
            background: #D1D5DB;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #9CA3AF;
        }
    </style>
</head>
<body>
    <!-- Navbar Component -->
    @include('library.components.navbar')

    <!-- Main Content Area -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer Component -->
    @include('library.components.footer')

    <!-- Scripts Stack -->
    @stack('scripts')

    <!-- Default Scripts -->
    <script>
        // Toggle mobile menu
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        // Toggle user dropdown
        function toggleUserDropdown() {
            const dropdown = document.getElementById('user-dropdown');
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const userMenu = document.getElementById('user-dropdown');
            const userButton = document.querySelector('[data-user-menu-button]');
            
            if (userMenu && !userMenu.contains(event.target) && !userButton.contains(event.target)) {
                userMenu.classList.add('hidden');
            }
        });

        // Search functionality (placeholder)
        function handleSearch(event) {
            if (event.key === 'Enter') {
                const query = event.target.value;
                console.log('Search query:', query);
                // Will be connected to backend route when ready
            }
        }
    </script>
</body>
</html>