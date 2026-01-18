<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
    <title>Add New Candidate</title>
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
<div class="main-content p-8 md:p-12 bg-indigo-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
        
        <header class="text-center mb-10">
            <svg class="w-14 h-14 text-indigo-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20h2c.075-.12.164-.233.266-.334C6.273 17.653 8.272 16 12 16s5.727 1.653 6.734 3.666c.102.101.191.214.266.334h2m-4-7a1 1 0 100-2 1 1 0 000 2z"></path>
            </svg>
            <h2 class="text-3xl font-extrabold text-gray-900">Register New Candidate</h2>
            <p class="text-indigo-700 mt-2 font-medium">Streamline candidate registration for the next election cycle.</p>
        </header>

        <form id="candidateForm" class="bg-white shadow-3xl rounded-3xl p-8 md:p-10 space-y-8 border-t-4 border-indigo-500 ring-2 ring-indigo-100/50" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div>
                    <label for="currentElection" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-indigo-800">Current Election</span>
                    </label>
                    <select id="currentElection" name="currentElection" class="w-full p-3 border border-gray-300 rounded-xl bg-white hover:border-indigo-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out appearance-none cursor-pointer">
                        <option value="">-- Select Election --</option>
                    </select>
                </div>

                <div id="constituencyField">
                    <label for="constituencyName" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="text-indigo-800">Constituency Name</span>
                    </label>
                    <select id="constituencyName" name="constituencyName" class="w-full p-3 border border-gray-300 rounded-xl bg-white hover:border-indigo-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out appearance-none cursor-pointer">
                        <option value="">-- Select Constituency --</option>
                        </select>
                </div>

            </div>

            <div>
                <label for="candidateName" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span class="text-indigo-800">Candidate Full Name</span>
                </label>
                <input type="text" id="candidateName" name="candidateName" placeholder="e.g., Jane Doe"
                    class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div>
                    <label for="candidateParty" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M12 20a9 9 0 100-18 9 9 0 000 18z"></path></svg>
                        <span class="text-indigo-800">Candidate Party</span>
                    </label>
                    <select id="candidateParty" name="candidateParty" class="w-full p-3 border border-gray-300 rounded-xl bg-white hover:border-indigo-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out appearance-none cursor-pointer" required>
                        <option value="">-- Select Party --</option>
                    </select>
                </div>

                <div>
                    <label for="candidateImage" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-indigo-800">Candidate Image (Photo)</span>
                    </label>
                    <input type="file" id="candidateImage" name="candidateImage" accept="image/*"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 transition duration-150 ease-in-out p-3 border border-gray-300 rounded-xl bg-white focus:outline-none" required>
                </div>

            </div>
            
            <hr class="border-indigo-100">

            <div class="flex justify-center pt-4">
                <button type="submit" id="btn" class="w-full md:w-auto px-10 py-3 bg-indigo-600 text-white font-bold rounded-full text-lg shadow-xl hover:bg-indigo-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50
                    bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700">
                    <span class="flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Register Candidate
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

    <!-- Message Box (Custom modal for alerts/confirmations) -->
    <div id="message-box" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white p-6 rounded-xl shadow-2xl max-w-sm w-full">
            <h3 id="message-title" class="text-xl font-bold mb-3 text-indigo-700"></h3>
            <p id="message-text" class="text-gray-700 mb-4"></p>
            <button onclick="hideMessage()" class="w-full py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">OK</button>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
     <!-- JavaScript -->
    <script>

        // Dynamically change constituency field based on election type
        document.getElementById('currentElection').addEventListener('change', function(e) {
            const type = document.getElementById('currentElection').value;
            fetch(`/Admin/Get Candidate Constituency/${type}`,
                {
                    method: "GET",
                    headers:{
                        "Content-Type":"application/json",
                    }
                }
            )
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
            const electionType = this.value;
            const constituencyDiv = document.getElementById('constituencyField');
            constituencyDiv.innerHTML = ''; // Clear existing field

            const label = document.createElement('label');
            label.className = 'block text-gray-700 font-medium mb-2';
            label.textContent = 'Constituency Name';
            constituencyDiv.appendChild(label);
                if(data.msg === 'bye'){
                const input = document.createElement('input');
                input.type = 'text';
                input.id = 'constituencyName';
                input.name = 'constituencyName';
                input.value = data.data;
                input.readOnly = true;
                input.className = 'w-full p-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-700';
                constituencyDiv.appendChild(input);
                }
                else{
                const select = document.createElement('select');
                select.id = 'constituencyName';
                select.name = 'constituencyName';
                select.className = 'w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500';
                var td = `<option selected disabled>-- Select Constituency --</option>`;
                for(i=0;i<data.data.length;i++){
                    td = td + `<option value="${data.data[i].Constituency_Name}">${data.data[i].Constituency_Name}</option>`;
                }
                select.innerHTML = td;
                constituencyDiv.appendChild(select);
                }
            })
            .catch((er)=>{
                console.log(er);
            })

            });

        
        // Custom modal replacement for alert() and confirm()
        function showMessage(title, text) {
            document.getElementById('message-title').textContent = title;
            document.getElementById('message-text').textContent = text;
            document.getElementById('message-box').classList.remove('hidden');
            document.getElementById('message-box').classList.add('flex');
        }

        function hideMessage() {
            document.getElementById('message-box').classList.add('hidden');
            document.getElementById('message-box').classList.remove('flex');
        }


        function load_data(){
            fetch("{{ route('getELE') }}",{
                method: "GET",
                headers: {
                    "Content-Type":"application/json",
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var sel = document.querySelector('#currentElection');
                var td = `<option selected disabled>-- Select Election --</option>`;
                if(data.msg === 'success' && data.data.length >= 1){
                    for(i=0;i<data.data.length;i++){
                        td = td + `<option value="${data.data[i].id}">${data.data[i].Election_Name}</option>`;
                    }
                }
                else{
                    const btn = document.querySelector('#btn');
                    btn.disabled = true;
                }
                sel.innerHTML = td;
            })
            .catch((er)=>{
                console.log(er);
            })
        }

        function get_party(){
            fetch("/Admin/Get Party Data",{
                method:"GET",
                headers:{
                    "Content-Type" : "application/json",
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var td = `<option value="">-- Select Party --</option>`;
                var part = document.querySelector('#candidateParty');
                for(i=0;i<data.data.length;i++){
                    td = td + `<option value="${data.data[i].Party_Name}">${data.data[i].Party_Name}</option>`;
                }
                td = td + `<option value="INDEPENDENT">INDEPENDENT</option>`
                part.innerHTML = td;
            })
            .catch((er)=>{
                console.log(er);
            })
        }

        load_data();
        get_party();

        document.querySelector('#candidateForm').addEventListener('submit', (e)=>{
            e.preventDefault();
            var form = new FormData();
            const name = document.querySelector('#currentElection').value;
            const cosname = document.querySelector('#constituencyName').value;
            const cname = document.querySelector('#candidateName').value;
            const part_name = document.querySelector('#candidateParty').value;
            const img = document.getElementById('candidateImage').files[0];

            form.append("_token", document.querySelector('input[name="_token"]').value);
            form.append('id', name);
            form.append('csname', cosname);
            form.append('cname', cname);
            form.append('pname', part_name);
            form.append('img', img);

            fetch("{{ route('sCand') }}",{
                method: "POST",
                body: form,
                headers:{
                    "X-CSRF-TOKEN":document.querySelector('input[name="_token"]').value,
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                if(data.msg === 'error'){
                    var da = Object.values(data.error);
                    showMessage("Validation Error", da[0]);
                }
                else if(data.msg === 'dup'){
                    showMessage("Validation Error", data.error);
                }
                else{
                    showMessage("Success", "Successfully Candidate is Upload");
                    document.querySelector('#btn').disabled = true;
                    setTimeout(()=>{
                        window.location.href = '{{ route("sCP") }}';
                    }, 2000);
                }
            })
            .catch((er)=>{
                console.log(er);
            })
        });
    </script>


</body>
</html>
