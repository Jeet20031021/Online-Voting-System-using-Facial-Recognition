<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Show Candidate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/two.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom style to ensure main content respects the sidebar and navbar */
        .main-content {
            padding: 1rem;
            /* Adjust this margin to match your sidebar's width when open */
            margin-left: 250px;
            margin-top: 60px; /* To account for the fixed navbar height */
            transition: margin-left 0.3s ease;
        }

        /* You'll need JavaScript in app.js to update margin-left when sidebar toggles */
        /* Example:
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');
            if (sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                mainContent.style.marginLeft = '0'; // or appropriate closed state margin
            } else {
                sidebar.classList.add('open');
                mainContent.style.marginLeft = '250px';
            }
        }
        */
        
        /* Custom Table Styling for interaction */
        .data-table tbody tr:hover {
            background-color: #f3f4f6; /* Tailwind: bg-gray-100 */
        }
    </style>
</head>
<body>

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
    
    <div class="main-content">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Select Credentials</h2>
        
        <div class="flex flex-wrap -mx-3 mb-6">
            
            <div class="w-full md:w-1/3 px-3 mb-4 md:mb-0">
                <label for="election" class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                    Choose Election
                </label>
                <div class="relative">
                    <select id="election" name="election" class="block appearance-none w-full bg-white border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition duration-150 ease-in-out shadow-md hover:shadow-lg">
                        <option selected disabled>Select Election...</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 px-3">
                <label for="conName" class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                    Constituency Name
                </label>
                <div class="relative">
                    <select id="conName" name="conName" class="block appearance-none w-full bg-white border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition duration-150 ease-in-out shadow-md hover:shadow-lg">
                        <option selected disabled>Select Constituency....</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 px-3 mb-4 md:mb-0">
                <label for="party" class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                    Party
                </label>
                <div class="relative">
                    <select id="party" name="party" class="block appearance-none w-full bg-white border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition duration-150 ease-in-out shadow-md hover:shadow-lg">
                        <option disabled selected>Select Party...</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>
        </div>
        
        <h3 class="text-xl font-bold mb-4 mt-6 text-gray-800">Candidate Records</h3>

        <div class="bg-white shadow-xl rounded-lg overflow-x-auto border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200 data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Sr.No
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                           Candidate Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                           Party Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Image
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Constituency Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="t">
                    <tr class="transition duration-150 ease-in-out">
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            Loading candidates data....................
                        </td>
                    </tr>
                </tbody>
            </table>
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
    <script>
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
        // Dynamically Fetching data
        function load_data(){
            fetch("{{ route('info_data') }}",{
                method: "GET",
                headers:{
                    "Content-Type" : "application/json",
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                if(data.msg === 'success' && data.election.length > 0){
                    var se = document.getElementById('election');
                    var party = document.getElementById('party');
                    var td = `<option selected disabled>Select Election</option>`;
                    for(i=0;i<data.election.length;i++){
                        td = td + `
                        <option value="${data.election[i].id}">${data.election[i].Election_Name}</option>
                        `;
                    }
                    se.innerHTML = td;
                }
                else{
                    showMessage("No Resource", "No Current Election is Schedule");
                }
            })
            .catch((er)=>{
                console.log(er);
            })
        }

        document.querySelector('#election').addEventListener('change',()=>{
            var se = document.getElementById('election').value;
            fetch(`/Admin/Show Candidate Constituency Infomation/${se}`,{
                method: "GET",
                headers:{
                    "Content-Type":"application/json",
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var con = document.querySelector('#conName');
                var td = ``;
                if(data.msg === 'success' && data.type === 'bye'){
                    td = td + `<option value="${data.data}">${data.data}</option>`;
                }
                else if(data.msg === 'success' && (data.type === 'assembly' || data.type === 'parla')){
                    td = td + `<option selected disabled value='Select Contituency'>Select Constituency</option>`;
                    for(i=0;i<data.data.length;i++){
                        td += `<option value="${data.data[i].Constituency_Name}">${data.data[i].Constituency_Name}</option>`;
                    }
                }
                con.innerHTML = td;
                td = `<option selected disabled>Select Party</option>`;

                    for(i=0;i<data.party.length;i++){
                        td = td +`<option value="${data.party[i].Party_Name}">${data.party[i].Party_Name}</option>`;
                    }
                    td = td + `<option value="INDEPENDENT">INDEPENDENT</option>`;
                    party.innerHTML = td;
            })
            .catch((er)=>{
                console.log(er);
            })
        });
        load_data();
    </script>
    <script>
        document.querySelector('#election').addEventListener('change', ()=>{
            var se = document.getElementById('election').value;
            fetch(`/Admin/Show Election Candidate/${se}`,{
                method: "GET",
                headers:{
                    "Content-Type":"application/json",
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var table = document.getElementById('t');
                var td = ``;
                if(data.msg === 'success' && data.data.length > 0){
                    for(i=0;i<data.data.length;i++){
                        td = td + `
                        <tr class="transition duration-150 ease-in-out">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${i+1} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${data.data[i].Candidate_Name} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${data.data[i].Party_Name} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <img src="{{ asset('/storage/${data.data[i].Candidate_image}') }}" class="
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
                            </td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${data.data[i].Constituency_Name} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="" role="button" class="bg-yellow-500 inline-flex items-center justify-center text-white font-medium py-2 px-6 rounded-lg shadow-lg shadow-yellow-500/50 cursor-pointer transition-all duration-200 ease-in-out hover:scale-105 hover:shadow-xl hover:shadow-yellow-500/70">Update</a> 
                            </td>

                        </tr>
                        `;
                    }
                }
                else{
                    td = td + `
                        <tr class="transition duration-150 ease-in-out">
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            No Candidate Found....................
                        </td>
                    </tr>
                    `;
                }
                table.innerHTML = td;
            })
            .catch((er)=>{
                console.log(er);
            })
        });

        document.querySelector('#conName').addEventListener('change',()=>{
            var se = document.getElementById('election').value;
            var con = document.getElementById('conName').value;
            fetch("{{ route('Ccan') }}",{
                method:"POST",
                body: JSON.stringify({'eye': se, 'con':con}),
                headers:{
                    "X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var table = document.getElementById('t');
                var td = ``;
                if(data.msg === 'success' && data.data.length > 0){
                    for(i=0;i<data.data.length;i++){
                        td = td + `
                        <tr class="transition duration-150 ease-in-out">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${i+1} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${data.data[i].Candidate_Name} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${data.data[i].Party_Name} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <img src="{{ asset('/storage/${data.data[i].Candidate_image}') }}" class="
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
                            </td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${data.data[i].Constituency_Name} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="" role="button" class="bg-yellow-500 inline-flex items-center justify-center text-white font-medium py-2 px-6 rounded-lg shadow-lg shadow-yellow-500/50 cursor-pointer transition-all duration-200 ease-in-out hover:scale-105 hover:shadow-xl hover:shadow-yellow-500/70">Update</a> 
                            </td>

                        </tr>
                        `;
                    }
                }
                else{
                    td = td + `
                        <tr class="transition duration-150 ease-in-out">
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            No Candidate Found....................
                        </td>
                    </tr>
                    `;
                }
                table.innerHTML = td;
            })
            .catch((er)=>{
                console.log(er);
            })
        });


        document.querySelector('#party').addEventListener('change',()=>{
            var id = document.getElementById('election').value;
            var con = document.getElementById('conName').value; 
            var par = document.getElementById('party').value;
            var form = new FormData();
            if(con === 'Select Constituency'){
                form.append('id', id);
                form.append('con', 'NO');
                form.append('par', par);
            }
            else {
                form.append('id', id);
                form.append('con', con);
                form.append('par', par);
            }
            fetch("{{ route('partyCON') }}",{
                method:"POST",
                body: form,
                headers:{
                    "X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var table = document.getElementById('t');
                var td = ``;
                if(data.msg === 'success' && data.data.length > 0){
                    for(i=0;i<data.data.length;i++){
                        td = td + `
                        <tr class="transition duration-150 ease-in-out">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${i+1} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${data.data[i].Candidate_Name} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${data.data[i].Party_Name} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <img src="{{ asset('/storage/${data.data[i].Candidate_image}') }}" class="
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
                            </td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                ${data.data[i].Constituency_Name} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="" role="button" class="bg-yellow-500 inline-flex items-center justify-center text-white font-medium py-2 px-6 rounded-lg shadow-lg shadow-yellow-500/50 cursor-pointer transition-all duration-200 ease-in-out hover:scale-105 hover:shadow-xl hover:shadow-yellow-500/70">Update</a> 
                            </td>

                        </tr>
                        `;
                    }
                }
                else{
                    td = td + `
                        <tr class="transition duration-150 ease-in-out">
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            No Candidate Found....................
                        </td>
                    </tr>
                    `;
                }
                table.innerHTML = td;
            })
            .catch((er)=>{
                console.log(er);
            })
        });
    </script>

</body>
</html>