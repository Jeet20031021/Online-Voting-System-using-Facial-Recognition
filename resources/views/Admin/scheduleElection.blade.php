<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Schedule New Election</title>
    <!-- Load Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/two.css') }}">
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-100 to-gray-200 min-h-screen font-[Inter]">

    <!-- Navbar -->
    <div class="navbar">
        <div class="left flex items-center">
            <span class="menu-icon" onclick="toggleSidebar()">☰</span>
            <span class="text-xl font-semibold">Admin Dashboard</span>
        </div>
        <div class="right">
            <a href="{{ route('log_out') }}" style="color:white">
                <i class="fa-solid fa-right-from-bracket"></i>Logout
            </a>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="profile-container">
            <img src="https://placehold.co/60x60/FFC107/000?text=AD" alt="Profile Picture" class="profile-pic">
            <p class="user-name" id="auth-email">{{ $email }}</p>
        </div>
        <span class="close-btn" onclick="toggleSidebar()">×</span>

        <h3>VOTER MANAGEMENT</h3>
        <ul>
            <li><a href="{{ route('newRegi') }}">New Register</a></li>
            <li><a href="#">Application Request</a></li>
            <li><a href="{{ route('sd') }}">Search Electoral Roll</a></li>
            <li><a href="#">Forms For Registration</a></li>
        </ul>

        <h3>PARTY MANAGEMENT</h3>
        <ul>
            <li><a href="{{ route('party') }}">New Party Register</a></li>
            <li><a href="{{ route('showP') }}">Shows Party</a></li>
        </ul>

        <h3>ELECTION MANAGEMENT</h3>
        <ul>
            <li><a href="{{ route('elePage') }}">Schedule New Election</a></li>
            <li><a href="{{ route('sCP') }}">Add New Candidate</a></li>
            <li><a href="{{ route('showcan') }}">Show Candidate</a></li>
            <li><a href="{{ route('shCE') }}">Current Elections</a></li>
            <li><a href="{{ route('pastAS') }}">Past Assembly Elections</a></li>
            <li><a href="{{ route('pastPAL') }}">Past Parliamentary Elections</a></li>
            <li><a href="{{ route('pastBE') }}">Past Bye Elections</a></li>
            <li><a href="#">Election Results</a></li>
            <li><a href="#">Electoral Roll</a></li>
        </ul>
    </div>

    <!-- ===================== -->
    <!-- Redesigned Interactive Election Form -->
    <!-- ===================== -->
    <div class="p-8 sm:ml-64 mt-10">
        <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-2xl border border-gray-100 p-10 relative overflow-hidden transition-all duration-500 hover:shadow-[0_0_40px_-10px_rgba(79,70,229,0.5)]">

            <!-- Decorative gradient -->
            <div class="absolute inset-0 bg-gradient-to-tr from-blue-50 via-indigo-50 to-transparent pointer-events-none"></div>

            <h2 class="relative text-3xl font-extrabold text-center mb-8 bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                🗳️ Schedule New Election
            </h2>

            {{-- <!-- ✅ Interactive Alert Box (Initially hidden) -->
            <div id="successAlert" class="hidden mb-6 p-4 rounded-2xl bg-gradient-to-r from-green-50 to-emerald-100 border border-emerald-300 shadow-md animate-fadeIn flex items-start justify-between">
                <div class="flex items-center">
                    <div class="flex-shrink-0 text-emerald-600">
                        <i class="fa-solid fa-circle-check text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-emerald-800 font-semibold">Success!</p>
                        <p class="text-emerald-700 text-sm">Election details submitted successfully.</p>
                    </div>
                </div>
                <button onclick="closeAlert()" class="ml-4 text-emerald-700 hover:text-emerald-900 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div> --}}

            <form id="electionForm" class="space-y-6 relative z-10">
                @csrf
                <!-- Election Name -->
                <div class="relative">
                    <label for="electionName" class="block text-gray-700 font-medium mb-2">Election Name</label>
                    <div class="flex items-center border border-gray-300 rounded-xl bg-gray-50 focus-within:ring-2 focus-within:ring-indigo-500 transition">
                        <span class="pl-3 text-indigo-500">
                            <i class="fa-solid fa-pen-nib"></i>
                        </span>
                        <input type="text" id="electionName" placeholder="Enter election name" required
                            class="w-full px-4 py-3 bg-transparent border-none focus:outline-none rounded-xl text-gray-800 placeholder-gray-400" />
                    </div>
                </div>

                <!-- Election Type -->
                <div class="relative">
                    <label for="electionType" class="block text-gray-700 font-medium mb-2">Election Type</label>
                    <div class="flex items-center border border-gray-300 rounded-xl bg-gray-50 focus-within:ring-2 focus-within:ring-indigo-500 transition">
                        <span class="pl-3 text-indigo-500">
                            <i class="fa-solid fa-list-check"></i>
                        </span>
                        <select id="electionType" required
                            class="w-full px-4 py-3 bg-transparent border-none focus:outline-none rounded-xl text-gray-800">
                            <option disabled selected>Select Election Type</option>
                            <option value="parliamentary">Parliamentary Election</option>
                            <option value="assembly">Assembly Election</option>
                            <option value="bye">Parliamentary Bye Election</option>
                        </select>
                    </div>
                </div>

                <!-- State (Hidden by default) -->
                <div id="stateField" class="hidden relative animate-fadeIn">
                    <label for="state" class="block text-gray-700 font-medium mb-2">State</label>
                    <div class="flex items-center border border-gray-300 rounded-xl bg-gray-50 focus-within:ring-2 focus-within:ring-indigo-500 transition">
                        <span class="pl-3 text-indigo-500">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </span>
                        <select id="state" onchange="load_const()"
                            class="w-full px-4 py-3 bg-transparent border-none focus:outline-none rounded-xl text-gray-800">
                        </select>
                    </div>
                </div>

                <!-- Constituency (Hidden by default) -->
                <div id="constituencyField" class="hidden relative animate-fadeIn">
                    <label for="constituency" class="block text-gray-700 font-medium mb-2">Constituency Name</label>
                    <div class="flex items-center border border-gray-300 rounded-xl bg-gray-50 focus-within:ring-2 focus-within:ring-indigo-500 transition">
                        <span class="pl-3 text-indigo-500">
                            <i class="fa-solid fa-city"></i>
                        </span>
                        <select id="constituency"
                            class="w-full px-4 py-3 bg-transparent border-none focus:outline-none rounded-xl text-gray-800">
                            <option selected disabled>Select Constituency</option>
                        </select>
                    </div>
                </div>

                <!-- Election Year -->
                <div class="relative">
                    <label for="electionYear" class="block text-gray-700 font-medium mb-2">Election Year</label>
                    <div class="flex items-center border border-gray-300 rounded-xl bg-gray-50 focus-within:ring-2 focus-within:ring-indigo-500 transition">
                        <span class="pl-3 text-indigo-500">
                            <i class="fa-solid fa-calendar-days"></i>
                        </span>
                        <input type="number" value="{{ date('Y') }}" id="electionYear" placeholder="Enter election year" required
                            class="w-full px-4 py-3 bg-transparent border-none focus:outline-none rounded-xl text-gray-800 placeholder-gray-400" />
                    </div>
                </div>

                <!-- Election Date -->
                <div class="relative">
                    <label for="electionDate" class="block text-gray-700 font-medium mb-2">Election Date</label>
                    <div class="flex items-center border border-gray-300 rounded-xl bg-gray-50 focus-within:ring-2 focus-within:ring-indigo-500 transition">
                        <span class="pl-3 text-indigo-500">
                            <i class="fa-solid fa-clock"></i>
                        </span>
                        <input type="date" id="electionDate" required
                            class="w-full px-4 py-3 bg-transparent border-none focus:outline-none rounded-xl text-gray-800" />
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center pt-4">
                    <button type="submit" id="btn"
                        class="bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold px-10 py-3 rounded-full shadow-lg shadow-indigo-300/50 hover:shadow-indigo-400/70 transform hover:scale-105 transition-all duration-300">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Submit Election Details
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Message Box (Instead of alert()) -->
    <div id="message-box" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center p-4 z-[1001]">
        <div class="bg-white p-6 rounded-xl shadow-2xl max-w-sm w-full">
            <h3 id="message-title" class="text-xl font-bold mb-3 text-indigo-700"></h3>
            <p id="message-text" class="text-gray-700 mb-4"></p>
            <button onclick="hideMessage()" class="w-full py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">OK</button>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>

    <!-- ===================== -->
    <!-- Form Behavior -->
    <!-- ===================== -->
    <script>
        const electionType = document.getElementById("electionType");
        const stateField = document.getElementById("stateField");
        const constituencyField = document.getElementById("constituencyField");

        function showMessage(title, msg) {
            document.getElementById('message-title').textContent = title;
            document.getElementById('message-text').textContent = msg;
            document.getElementById('message-box').classList.remove('hidden');
            document.getElementById('message-box').classList.add('flex');
        }

        function hideMessage() {
            document.getElementById('message-box').classList.add('hidden');
            document.getElementById('message-box').classList.remove('flex');
        }

        electionType.addEventListener("change", () => {
            const type = electionType.value;
            if (type === "assembly") {
                stateField.classList.remove("hidden");
                constituencyField.classList.add("hidden");
            }
            else if(type === "bye"){
                stateField.classList.remove("hidden");
                constituencyField.classList.remove("hidden");
            }
             else {
                stateField.classList.add("hidden");
                constituencyField.classList.add("hidden");
            }
        });

    </script>
    <script src="{{ asset('js/sub.js') }}"></script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn { animation: fadeIn 0.4s ease-in-out; }
    </style>

</body>
</html>
