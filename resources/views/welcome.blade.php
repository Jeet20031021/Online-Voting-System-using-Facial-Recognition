<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Commission of India</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom CSS from user's previous code */
        .mobile-menu {
            transition: max-height 0.3s ease-out, opacity 0.3s ease-out;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
        }
        .mobile-menu.active {
            max-height: 500px; /* A value greater than the expected height */
            opacity: 1;
        }
        .hero {
            background-color: #f7f9fd;
            background-size: cover;
            background-position: center;
        }
        /* NEW CUSTOM CSS FOR FOOTER */
        .footer-arrow {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #ef4444; /* Tailwind red-500/600 */
            color: white;
            font-size: 1.5rem;
            line-height: 40px;
            text-align: center;
            cursor: pointer;
            z-index: 999;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s, transform 0.3s;
        }
        .footer-arrow:hover {
            background-color: #dc2626; /* Tailwind red-700 */
            transform: scale(1.1);
        }

        /* CUSTOM CSS FOR MAIN SECTION COLORS (since Tailwind doesn't have these exact colors) */
        .button-purple { background-color: #8b5cf6; /* Indigo-500 */ }
        .button-purple:hover { background-color: #7c3aed; /* Indigo-600 */ }
        .button-blue { background-color: #3b82f6; /* Blue-500 */ }
        .button-blue:hover { background-color: #2563eb; /* Blue-600 */ }
        .button-light-blue { background-color: #60a5fa; /* Blue-400 */ }
        .button-light-blue:hover { background-color: #3b82f6; /* Blue-500 */ }
        .button-gray { background-color: #6b7280; /* Gray-500 */ }
        .button-gray:hover { background-color: #4b5563; /* Gray-600 */ }
    </style>
</head>
<body>

    <nav class="bg-indigo-600 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0">
                    <a href="#" class="text-white text-2xl font-bold tracking-wider">
                        Election Commission of India
                    </a>
                </div>

                <div class="hidden md:flex space-x-4">
                    <a href="{{ route('home') }}" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium transition duration-150">Home</a>
                    <a href="#" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium transition duration-150">About</a>
                    <a href="#" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium transition duration-150">Services</a>
                </div>
                
                <div class="hidden md:flex items-center space-x-2">
                    <a style="cursor: pointer;" class="bg-red-600 text-white hover:bg-red-700 px-3 py-1.5 rounded-md text-sm font-medium transition duration-150 border-2 border-red-400">
                        Application
                    </a>
                    <a href="{{ route('log_voter') }}" class="bg-white text-indigo-600 hover:bg-gray-200 px-3 py-1.5 rounded-md text-sm font-medium transition duration-150 border-2 border-white">
                        Voter
                    </a>
                    <a href="/Admin/Login" class="bg-yellow-400 text-indigo-900 hover:bg-yellow-500 px-3 py-1.5 rounded-md text-sm font-medium transition duration-150 border-2 border-yellow-400">
                        Admin
                    </a>
                </div>

                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-indigo-200 hover:text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="mobile-menu md:hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#" class="text-white hover:bg-indigo-700 block px-3 py-2 rounded-md text-base font-medium transition duration-150">Home</a>
                <a href="#" class="text-white hover:bg-indigo-700 block px-3 py-2 rounded-md text-base font-medium transition duration-150">About</a>
                <a href="#" class="text-white hover:bg-indigo-700 block px-3 py-2 rounded-md text-base font-medium transition duration-150">Services</a>
                
                <a style="cursor: pointer;" class="bg-red-600 text-white hover:bg-red-700 block px-3 py-2 rounded-md text-base font-medium mt-2 transition duration-150">
                    Application
                </a>
                <a href="{{ route('log_voter') }}" class="bg-white text-indigo-600 hover:bg-gray-200 block px-3 py-2 rounded-md text-base font-medium mt-2 transition duration-150">
                    Voter
                </a>
                <a href="{{ route('login') }}" class="bg-yellow-400 text-indigo-900 hover:bg-yellow-500 block px-3 py-2 rounded-md text-base font-medium transition duration-150">
                    Admin
                </a>
            </div>
        </div>
    </nav>

    <div class="content bg-gray-50">
        <div class="hero max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-indigo-800 mb-4 tracking-tight">
                Welcome to Election Commission Portal
            </h1>
            <p class="text-xl md:text-2xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Search your name in E-Roll, check application status, download E-EPIC, and more.
            </p>
            <button 
                onclick="funct()" 
                class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg text-lg shadow-lg transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-red-300"
            >
                🔍 Search in Electoral Roll
            </button>
        </div>
    </div>

    <main class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <h2 class="text-3xl font-extrabold text-gray-800 mb-8 text-center">Electoral Updates & Results</h2>
        
        <div class="election-sections grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="state-map-section lg:col-span-1 bg-white p-6 rounded-lg shadow-xl border border-gray-100 h-full">
                <h2 class="text-xl font-bold text-indigo-700 mb-4">Visit Our State CEO's Website</h2>
                <p class="text-sm text-gray-600 mb-4">
                    Get state-specific information and updates directly from the Chief Electoral Officer's portal.
                </p>
                <div class="flex justify-center items-center h-48 lg:h-80 bg-gray-50 border border-dashed border-gray-300 rounded-md overflow-hidden">
                    <img 
                        src="{{ asset('images/India.jpg') }}" 
                        alt="Map of India with States and Union Territories" 
                        class="state-map object-cover w-full h-full"
                    >
                </div>
            </div>

            <div class="election-buttons-section lg:col-span-2 space-y-8">

                <div class="election-category bg-white p-6 rounded-lg shadow-xl border border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2 border-indigo-100">✨ Current Elections</h3>
                    <div class="button-grid grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <a href="#" class="election-button button-purple text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Vice-Presidential Elections</a>
                        <a href="#" class="election-button button-blue text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Bye Elections</a>
                    </div>
                </div>

                <div class="election-category bg-white p-6 rounded-lg shadow-xl border border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2 border-indigo-100">📅 Previous Elections</h3>
                    <div class="button-grid grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <a href="#" class="election-button button-gray text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">NCT of Delhi</a>
                        <a href="#" class="election-button button-light-blue text-gray-800 font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Maharashtra</a>
                        <a href="#" class="election-button button-blue text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Jharkhand</a>
                        <a href="#" class="election-button button-purple text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">GE to Lok Sabha 2024</a>
                        <a href="#" class="election-button button-purple text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Assembly Elections</a>
                        <a href="#" class="election-button button-blue text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Bye Elections</a>
                    </div>
                </div>

                <div class="election-category bg-white p-6 rounded-lg shadow-xl border border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2 border-indigo-100">⏳ Past Elections (Archive)</h3>
                    <div class="button-grid grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <a href="#" class="election-button button-gray text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Presidential Elections</a>
                        <a href="#" class="election-button button-purple text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Vice-Presidential Elections</a>
                        <a href="#" class="election-button button-purple text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Lok-Sabha Elections</a>
                        <a href="#" class="election-button button-blue text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Assembly Elections</a>
                        <a href="#" class="election-button button-blue text-white font-medium py-3 px-4 rounded-lg shadow transition duration-200 hover:shadow-lg text-center text-sm">Bye Elections</a>
                    </div>
                </div>
                
            </div>
            
        </div>
    </main>
    <footer class="bg-gray-900 text-white py-10 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center justify-between lg:items-start space-y-6 lg:space-y-0 lg:space-x-12">
                
                <div class="footer-logo-section flex flex-col items-center lg:items-start w-full lg:w-1/3 text-center lg:text-left">
                    <img 
                        src="{{ asset('images/images.png') }}" 
                        alt="Election Commission of India Logo" 
                        class="h-16 w-auto mb-4" 
                    >
                    <div class="footer-info text-gray-400 text-sm">
                        <p class="max-w-md mx-auto lg:mx-0">
                            The **Election Commission of India** is an autonomous constitutional authority responsible for administering election processes in India. The body administers elections to the Lok Sabha, Rajya Sabha, State Legislative Assemblies in India, and the offices of the President and Vice President in the country.
                        </p>
                    </div>
                </div>

                <div class="footer-address-section w-full lg:w-1/3 text-center lg:text-left">
                    <h3 class="text-xl font-semibold text-indigo-400 mb-4">Contact & Location</h3>
                    <div class="footer-address flex items-center justify-center lg:justify-start space-x-2 text-gray-300">
                        <span class="map-icon text-2xl text-red-500">📍</span>
                        <span class="text-base">Nirvachan Sadan, Ashoka Road, New Delhi 110001</span>
                    </div>
                    <p class="text-gray-400 text-sm mt-2">
                        <span class="font-semibold">Phone:</span> +91-11-23052200
                    </p>
                </div>
                
                <div class="w-full lg:w-1/3 text-center lg:text-right">
                    <h3 class="text-xl font-semibold text-indigo-400 mb-4">Quick Links</h3>
                    <div class="space-x-4 text-gray-400 text-sm">
                        <a href="#" class="hover:text-white transition duration-200">RTI</a>
                        <a href="#" class="hover:text-white transition duration-200">Legal</a>
                        <a href="#" class="hover:text-white transition duration-200">Site Map</a>
                    </div>
                    
                </div>

            </div>

            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-500">
                &copy; <span id="current-year">2025</span> MyBrand. All rights reserved.
            </div>
        </div>
    </footer>
    
    <div class="footer-arrow" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">↑</div>
    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            const button = this;

            menu.classList.toggle('active');

            const closedIcon = button.querySelector('svg:first-child');
            const openIcon = button.querySelector('svg:last-child');

            if (menu.classList.contains('active')) {
                closedIcon.classList.add('hidden');
                openIcon.classList.remove('hidden');
            } else {
                closedIcon.classList.remove('hidden');
                openIcon.classList.add('hidden');
            }
        });
        
        // Placeholder function for the button click
        function funct() {
            window.location.href = "{{ route('sd') }}";
        }

        // Add Current Year for Copyright
        const currentYearSpan = document.getElementById('current-year');
        if (currentYearSpan) {
            currentYearSpan.textContent = new Date().getFullYear();
        }
    </script>

</body>
</html>