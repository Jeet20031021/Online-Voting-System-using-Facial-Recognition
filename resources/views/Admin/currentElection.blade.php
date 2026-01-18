<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
    <title>Current Election</title>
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
            <h2 class="text-2xl font-bold mb-4 text-gray-800">Current Election List</h2>

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200 bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sr. No</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Election Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Election Type</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Constituency Name(Only for Bye Election)</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Update</th>
                        </tr>
                    </thead>
                    <tbody id="elections-table-body" class="divide-y divide-gray-200">
                        <tr>
                            <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                Loading Current elections data...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    

    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        function load_data(){
            fetch("{{ route('getCE') }}",{
                method: "GET",
                headers: {
                    "Content-Type" : "application/json",
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                    var table = document.querySelector("#elections-table-body");
                    var td = ``;
                if(data.msg === 'success' && data.data.length > 0){
                    for(i=0;i<data.data.length;i++){
                        if(data.data[i].Election_Type === 'bye'){
                        td = td + `
                        <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${i+1}</td> 
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${data.data[i].Election_Name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Parlimentary Bye Election</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${data.data[i].Constituency_Name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${data.data[i].Election_Date}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <a href="" role="button" class="bg-green-500 inline-flex items-center justify-center text-white font-medium py-2 px-6 rounded-lg shadow-lg shadow-green-500/50 cursor-pointer transition-all duration-200 ease-in-out hover:scale-105 hover:shadow-xl hover:shadow-green-500/70">Update</a>
                        </td>
                        </tr>
                        `;
                        }
                        else if(data.data[i].Election_Type === 'assembly'){
                        td = td + `
                        <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${i+1}</td> 
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${data.data[i].Election_Name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Assembly Election</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">NO</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${data.data[i].Election_Date}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <a href="" role="button" class="bg-green-500 inline-flex items-center justify-center text-white font-medium py-2 px-6 rounded-lg shadow-lg shadow-green-500/50 cursor-pointer transition-all duration-200 ease-in-out hover:scale-105 hover:shadow-xl hover:shadow-green-500/70">Update</a>
                        </td>
                        </tr>
                        `;
                        }
                        else{
                        td = td + `
                        <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${i+1}</td> 
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${data.data[i].Election_Name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Parlimentary Election</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">NO</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${data.data[i].Election_Date}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <a href="" role="button" class="bg-green-500 inline-flex items-center justify-center text-white font-medium py-2 px-6 rounded-lg shadow-lg shadow-green-500/50 cursor-pointer transition-all duration-200 ease-in-out hover:scale-105 hover:shadow-xl hover:shadow-green-500/70">Update</a>
                        </td>
                        </tr>
                        `;
                        }
                    }
                }
                else{
                        td = td + `
                            <tr>
                            <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                No Current Election is Schedule Right Now.........
                            </td>
                        </tr>
                        `;
                    }

                    table.innerHTML = td;
            })
            .catch((er)=>{
                console.log(er);
            })
        }
        load_data();
    </script>


</body>
</html>