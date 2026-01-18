<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
    <title>Voter Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom CSS to ensure the sidebar is fixed and for the transition */
        .sidebar {
            transition: transform 0.3s ease-in-out, width 0.3s ease-in-out;
            /* Default: Hidden on mobile, fixed for larger screens */
            position: fixed;
            top: 0;
            left: 0;
            z-index: 40; /* Above content, below modal/overlay */
        }
        /* Mobile: Sidebar is hidden by default and slides in */
        .sidebar-mobile-hidden {
            transform: translateX(-100%);
        }
        .sidebar-mobile-visible {
            transform: translateX(0);
        }
        /* Desktop/Laptop (md breakpoint and up): Fixed width, always visible */
        @media (min-width: 768px) {
            .sidebar {
                transform: translateX(0) !important; /* Override JS for desktop */
                width: 256px; /* md:w-64 */
                height: 100vh;
            }
        }

        /* Overlay for mobile view when sidebar is open */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 30;
            display: none;
        }
        .overlay-visible {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="overlay md:hidden" id="overlay" onclick="toggleSidebar()"></div>

    <div class="sidebar w-64 h-full bg-indigo-800 text-white shadow-xl sidebar-mobile-hidden" id="sidebar">
        <button class="md:hidden absolute top-3 right-3 text-2xl p-2 rounded-full hover:bg-indigo-700 transition" onclick="toggleSidebar()" aria-label="Close Sidebar">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="profile-container p-6 border-b border-indigo-700 flex flex-col items-center">
            <img src="{{ asset($photo) }}" alt="Profile Picture" class="profile-pic w-16 h-16 rounded-full border-2 border-yellow-400 object-cover mb-2">
            <p class="user-name text-sm font-medium truncate max-w-full" id="auth-email">{{ $email }}</p>
            <span class="text-xs text-indigo-300">Voter Account</span>
        </div>
        
        <ul class="py-4 space-y-2">
            <li>
                <a href="{{ route('Vdash') }}" class="flex items-center space-x-3 p-3 mx-2 rounded-lg bg-indigo-700 text-yellow-400 font-semibold transition hover:bg-indigo-600 group">
                    <i class="fa-solid fa-gauge w-5 h-5 group-hover:scale-110 transition"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}" class="flex items-center space-x-3 p-3 mx-2 rounded-lg transition text-indigo-200 hover:bg-indigo-600 hover:text-white group">
                    <i class="fa-solid fa-house w-5 h-5 group-hover:scale-110 transition"></i>
                    <span>Home</span>
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center space-x-3 p-3 mx-2 rounded-lg transition text-indigo-200 hover:bg-indigo-600 hover:text-white group">
                    <i class="fa-solid fa-chart-simple w-5 h-5 group-hover:scale-110 transition"></i>
                    <span>Current Status</span>
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center space-x-3 p-3 mx-2 rounded-lg transition text-indigo-200 hover:bg-indigo-600 hover:text-white group">
                    <i class="fa-solid fa-circle-info w-5 h-5 group-hover:scale-110 transition"></i>
                    <span>Details</span>
                </a>
            </li>
        </ul>

        <div class="absolute bottom-4 w-full px-4">
            <a href="{{ route('vLogout') }}" class="w-full flex items-center justify-center space-x-2 py-3 px-4 bg-red-600 text-white font-semibold rounded-lg shadow-md hover:bg-red-700 transition">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <div class="md:ml-64 p-4 transition-all duration-300" id="main-content">
        <div class="navbar bg-white shadow-md p-4 flex items-center justify-between md:hidden sticky top-0 z-20">
            <div class="left flex items-center space-x-4">
                <button class="text-gray-700 text-2xl focus:outline-none" onclick="toggleSidebar()" aria-label="Open Sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <span class="text-xl font-semibold text-gray-800">Voter Dashboard</span>
            </div>
            <a href="{{ route('vLogout') }}" class="text-red-500 hover:text-red-700 transition" aria-label="Logout">
                <i class="fa-solid fa-right-from-bracket text-xl"></i>
            </a>
        </div>
        
        <main class="mt-4 p-6 bg-white rounded-lg shadow-xl">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Welcome, {{ $name }}</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="bg-indigo-500 text-white p-5 rounded-xl shadow-lg hover:shadow-2xl transition duration-300 transform hover:scale-[1.02]">
                    <div class="flex justify-between items-center">
                        <p class="text-sm font-medium opacity-80">Your Total Votes</p>
                        <i class="fa-solid fa-check-to-slot text-2xl opacity-70"></i>
                    </div>
                    <p class="text-4xl font-extrabold mt-1" id="total-votes">{{ $coun }}</p>
                    <p class="text-xs mt-2 opacity-80">Vote Recorded</p>
                </div>

                <div class="bg-green-500 text-white p-5 rounded-xl shadow-lg hover:shadow-2xl transition duration-300 transform hover:scale-[1.02]">
                    <div class="flex justify-between items-center">
                        <p class="text-sm font-medium opacity-80">Current Election</p>
                        <i class="fa-solid fa-calendar-check text-2xl opacity-70"></i>
                    </div>
                    <p class="text-4xl font-extrabold mt-1" id="election-status">{{ $status }}</p>
                    @if($status === 'Active')
                        <p class="text-xs mt-2 opacity-80">Vote is Open</p>
                    @endif
                </div>

                <div class="bg-yellow-500 text-white p-5 rounded-xl shadow-lg hover:shadow-2xl transition duration-300 transform hover:scale-[1.02]">
                    <div class="flex justify-between items-center">
                        <p class="text-sm font-medium opacity-80">Next Vote Date</p>
                        <i class="fa-solid fa-hourglass-start text-2xl opacity-70"></i>
                    </div>
                    <p class="text-4xl font-extrabold mt-1" id="next-date">{{ $edate ?? 'TBD' }}</p>
                    <p class="text-xs mt-2 opacity-80">Stay tuned for updates</p>
                </div>

                <div class="bg-red-500 text-white p-5 rounded-xl shadow-lg hover:shadow-2xl transition duration-300 transform hover:scale-[1.02]">
                    <div class="flex justify-between items-center">
                        <p class="text-sm font-medium opacity-80">Candidates</p>
                        <i class="fa-solid fa-users text-2xl opacity-70"></i>
                    </div>
                    <p class="text-4xl font-extrabold mt-1" id="candidates-count">{{ $Candidate }}</p>
                    <p class="text-xs mt-2 opacity-80">Total Running</p>
                </div>
            </div>

            <h2 style="display: none;" id="h2" class="text-2xl font-semibold text-gray-800 mt-10 mb-4 border-b pb-2">Voting Information</h2>

            <div style="display: none;" id="divId" class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                <p class="text-lg font-medium text-gray-700">Latest Update:</p>
                <p class="text-gray-600 mt-2">Your voter registration is **Confirmed** and eligible for Voting.</p>
                <button onclick="cast()" id="cast" disabled class="mt-4 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded transition">
                    Cast Your Vote
                </button>
            </div>
        </main>
        
        <footer class="text-center py-4 mt-8 text-gray-500 text-sm border-t">
            &copy; 2025 Voter Dashboard. All rights reserved.
        </footer>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const body = document.body;
            
            // Toggle classes for mobile responsiveness
            if (sidebar.classList.contains('sidebar-mobile-hidden')) {
                // Open sidebar (Mobile)
                sidebar.classList.remove('sidebar-mobile-hidden');
                sidebar.classList.add('sidebar-mobile-visible');
                overlay.classList.add('overlay-visible');
                body.classList.add('overflow-hidden'); // Prevent scrolling of body when sidebar is open
            } else {
                // Close sidebar (Mobile)
                sidebar.classList.remove('sidebar-mobile-visible');
                sidebar.classList.add('sidebar-mobile-hidden');
                overlay.classList.remove('overlay-visible');
                body.classList.remove('overflow-hidden');
            }
        }

        // On desktop/laptop (md breakpoint and up), the sidebar is fixed and always visible.
        // We use CSS for this (see <style> tag). The JavaScript toggle is primarily for mobile.

        // Initial check to remove mobile classes on load for large screens
        window.addEventListener('load', () => {
             const sidebar = document.getElementById('sidebar');
             if (window.innerWidth >= 768) {
                sidebar.classList.remove('sidebar-mobile-hidden');
             }
        });

        // Event listener for window resize
        window.addEventListener('resize', () => {
            const sidebar = document.getElementById('sidebar');
            // If screen size is desktop/laptop (>= 768px), ensure sidebar is visible
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('sidebar-mobile-hidden', 'sidebar-mobile-visible');
                document.getElementById('overlay').classList.remove('overlay-visible');
                document.body.classList.remove('overflow-hidden');
            } else {
                // If screen size is mobile, make sure the sidebar starts as hidden
                 if (!sidebar.classList.contains('sidebar-mobile-visible')) {
                    sidebar.classList.add('sidebar-mobile-hidden');
                 }
            }
        });

        function cast(){
            window.location.href = "{{ route('authP') }}";
        }

        function onOpen(){
            const st = @json($status);
            if(st === 'Active'){
                document.getElementById('h2').style.display = 'block';
                document.getElementById('divId').style.display = 'block';
                document.getElementById('cast').disabled = false;
            }
        }
        onOpen();
    </script>
</body>
</html>  