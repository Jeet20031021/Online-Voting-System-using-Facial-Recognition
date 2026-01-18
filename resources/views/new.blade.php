<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Show Party Information</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/two.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom CSS for the modal */
        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 9999; /* Ensure it's on top */
        }
        .modal-content {
            animation: fadeIn 0.3s ease-out;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        /* Your existing CSS for sidebar and navbar */
        /* Note: If 'css/two.css' contains conflicting styles, you might need to adjust them. */
        /* Assuming 'two.css' defines the styles for .navbar, .sidebar, etc. */
    </style>
</head>
<body>

    <div id="confirmModal" class="fixed inset-0 hidden items-center justify-center modal-overlay">
        <div class="bg-white p-6 rounded-lg shadow-2xl max-w-sm w-full modal-content transform transition-all">
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-3"></i>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Confirm Deletion</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to delete this party? This action cannot be undone.</p>
            </div>
            <div class="flex justify-end space-x-4">
                <button id="cancelDelete" class="py-2 px-4 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition duration-150 ease-in-out">
                    Cancel
                </button>
                <button id="confirmDelete" data-party-name="" class="py-2 px-4 bg-red-600 text-white font-semibold rounded-lg shadow-md hover:bg-red-700 transition duration-150 ease-in-out">
                    Delete
                </button>
            </div>
        </div>
    </div>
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

    <div class="p-4 sm:ml-64 mt-16">
        <div class="bg-white p-6 rounded-lg shadow-xl">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">Registered Parties List</h2>

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200 bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sr. No</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Symbol</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Party Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Presedent Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">View</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Update</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Delete
                            </th>
                        </tr>
                    </thead>
                    <tbody id="voters-table-body" class="divide-y divide-gray-200">
                        <tr>
                            <td colspan="7" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                Loading parties data...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>


    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Placeholder for the delete function - You need to implement this
        function callDeleteFunction(pname) {
            var form = new FormData();
            form.append('party', pname);
            const token = document.querySelector('meta[name="csrf-token"]').content;
            fetch("{{ route('deP') }}",{
                method:"POST",
                body: form,
                headers:{
                    "X-CSRF-TOKEN" : token,
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                if(data.msg === 'success'){
                    window.location.href = "/Admin/Show Party";
                }
            })
            .catch((error)=>{
                console.log(error);
            })
        }

        // Functions to show/hide the modal
        const confirmModal = document.getElementById('confirmModal');
        const confirmDeleteButton = document.getElementById('confirmDelete');
        const cancelDeleteButton = document.getElementById('cancelDelete');

        function showConfirmModal(pname) {
            confirmDeleteButton.setAttribute('data-party-name', pname);
            confirmModal.classList.remove('hidden');
            confirmModal.classList.add('flex');
        }

        function hideConfirmModal() {
            confirmModal.classList.add('hidden');
            confirmModal.classList.remove('flex');
            confirmDeleteButton.removeAttribute('data-party-id');
        }

        // Event listener for the Cancel button
        cancelDeleteButton.addEventListener('click', () => {
            hideConfirmModal();
        });

        // Event listener for the Confirm Delete button
        confirmDeleteButton.addEventListener('click', () => {
            const pname = confirmDeleteButton.getAttribute('data-party-name');
            if (pname) {
                callDeleteFunction(pname); 
                hideConfirmModal();
            } else {
                hideConfirmModal();
            }
        });

        function loadData(){
            fetch("{{ route('gD') }}",{
                method: "GET",
                headers: {
                    "Content-Type" : "application/json",
                }
            })
            .then((res)=>{
                // Ensure res.json() is only called if the response is valid JSON
                return res.json();
            })
            .then((data)=>{
                if(data.msg === 'success'){
                    var table = document.querySelector("#voters-table-body");
                    var td = ``;
                    for(i=0;i<data.data.length;i++){
                        // Assuming you have a unique identifier for the party, let's use data.data[i].id as a placeholder
                        // If 'id' is not the correct unique key, please replace it with the correct one (e.g., 'Party_ID').
                        const partyId = data.data[i].id; // <--- **Crucial: Replace 'id' with your actual unique party identifier!**

                        td = td + `
                        <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${i+1}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <img src="{{ asset('/storage/${data.data[i].Symbol}') }}" class="
                        w-30
                        h-20
                        object-cover
                        object-center
                        transition-transform
                        duration-700
                        ease-in-out

                        group-hover:scale-105
                        group-hover:brightness-75
                        ">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${data.data[i].Party_Name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${data.data[i].Party_Presedent_Name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <a href="" role="button" class="bg-indigo-500 inline-flex items-center justify-center text-white font-medium py-2 px-6 rounded-lg shadow-lg shadow-indigo-500/50 cursor-pointer transition-all duration-200 ease-in-out hover:bg-indigo-500 hover:scale-105 hover:shadow-xl hover:shadow-indigo-700/80">View</a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <a href="" role="button" class="bg-green-500 inline-flex items-center justify-center text-white font-medium py-2 px-6 rounded-lg shadow-lg shadow-green-500/50 cursor-pointer transition-all duration-200 ease-in-out hover:scale-105 hover:shadow-xl hover:shadow-green-500/70">Update</a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <a role="button" onclick="showConfirmModal('${data.data[i].Party_Name}')" class="bg-red-500 text-white inline-flex items-center justify-center font-medium py-2 px-6 rounded-lg shadow-lg shadow-red-500/50 cursor-pointer transition-all duration-200 ease-in-out hover:scale-105 hover:shadow-xl hover:shadow-red-500/70">Delete</a>
                        </td>
                        </tr>
                        `;
                    }
                    table.innerHTML = td;
                } else {
                    // Handle case where data.msg is not 'success'
                    document.querySelector("#voters-table-body").innerHTML = `<tr><td colspan="7" class="px-6 py-4 whitespace-nowrap text-center text-sm text-red-500">Failed to load party data.</td></tr>`;
                }
            })
            .catch((er)=>{
                console.error("Error loading party data:", er);
                document.querySelector("#voters-table-body").innerHTML = `<tr><td colspan="7" class="px-6 py-4 whitespace-nowrap text-center text-sm text-red-500">An error occurred while fetching data.</td></tr>`;
            })
        }

        loadData();

        // Optional: Function to toggle sidebar (assuming this is defined in app.js or similar)
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            // You might need to adjust the main content margin as well
        }

    </script>


</body>
</html>
