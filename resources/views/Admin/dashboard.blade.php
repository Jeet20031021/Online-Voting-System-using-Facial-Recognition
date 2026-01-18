<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
    <title>Admin Dashboard</title>
    <!-- Load Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/two.css') }}">
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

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

        <div class="p-4 sm:ml-64 mt-16"> <div class="bg-white p-6 rounded-lg shadow-xl">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">👋 Welcome Back, Admin!</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition duration-300 border-l-4 border-indigo-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Voters</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $vc }}</p>
                {{-- <p class="text-xs text-green-500 mt-2">▲ 12% increase this month</p> --}}
            </div>
            <div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition duration-300 border-l-4 border-green-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Active Parties</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $pc }}</p>
                <p class="text-xs text-gray-500 mt-2">Registered and verified</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition duration-300 border-l-4 border-red-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Upcoming Assembly Elections</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $ca }}</p>
                {{-- <p class="text-xs text-blue-500 mt-2">Assembly and Bye-Election</p> --}}
            </div>
            <div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition duration-300 border-l-4 border-yellow-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Upcoming Bye Elections</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $cb }}</p>
                {{-- <p class="text-xs text-blue-500 mt-2">Assembly and Bye-Election</p> --}}
            </div>
        </div>
    </div>
    

    <script src="{{ asset('js/app.js') }}"></script>


</body>
</html>
