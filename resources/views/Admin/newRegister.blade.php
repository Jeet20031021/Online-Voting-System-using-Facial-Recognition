<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
    <title>Admin Register New Voter</title>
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

    <!-- Main Content Area - Form Integration -->
    <div class="main-content" id="main-content">
        <div id="form-card" class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl p-6 sm:p-10 border border-gray-100">

            <!-- Header and Progress Bar -->
            <header class="mb-8">
                <h1 class="text-3xl font-extrabold text-gray-800 mb-4">New Voter Registration</h1>
                <div class="flex justify-between items-center text-sm mb-3 text-gray-600">
                    <span id="step-title" class="font-semibold text-indigo-600">Step 1 of 4: Bio Details</span>
                   
                </div>
                
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div id="progress-bar-fill" class="bg-indigo-600 h-2.5 rounded-full transition-all duration-500 ease-out" style="width: 25%"></div>
                </div>
            </header>

            <!-- Multi-Step Form Container -->
            <form id="multi-step-form" enctype="multipart/form-data">
                @csrf
                <!-- Segment 1: Bio Details -->
                <div id="step-1" class="form-step-container step-container" data-title="Bio Details">
                    <h2 class="text-2xl font-bold mb-6 text-indigo-700 border-b pb-2">1. Bio Details</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Epic ID -->
                        <div>
                            <label for="epicId" class="block text-sm font-medium text-gray-700 mb-1">Epic ID <span class="text-red-500">*</span></label>
                            <input type="text" id="epicId" name="epicId" required class="custom-input">
                        </div>
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" required class="custom-input">
                        </div>
                        <!-- Father's Name -->
                        <div>
                            <label for="fatherName" class="block text-sm font-medium text-gray-700 mb-1">Father's Name <span class="text-red-500">*</span></label>
                            <input type="text" id="fatherName" name="fatherName" required class="custom-input">
                        </div>
                        <!-- Mother's Name -->
                        <div>
                            <label for="motherName" class="block text-sm font-medium text-gray-700 mb-1">Mother's Name <span class="text-red-500">*</span></label>
                            <input type="text" id="motherName" name="motherName" required class="custom-input">
                        </div>

                        <!-- Email Id -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" required class="custom-input">
                        </div>

                        <!-- Contact No -->
                        <div>
                            <label for="tel" class="block text-sm font-medium text-gray-700 mb-1">Contact No <span class="text-red-500">*</span></label>
                            <input type="tel" id="tel" name="tel" required class="custom-input">
                        </div>
                        
                        <!-- Gender & DOB & Age (Combined Row) -->
                        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <!-- Gender -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gender <span class="text-red-500">*</span></label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="Male" required class="form-radio text-indigo-600 h-4 w-4" onclick="checkHusbandNameVisibility()">
                                        <span class="ml-2 text-gray-700">Male</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="Female" required class="form-radio text-indigo-600 h-4 w-4" onclick="checkHusbandNameVisibility()">
                                        <span class="ml-2 text-gray-700">Female</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="Other" required class="form-radio text-indigo-600 h-4 w-4" onclick="checkHusbandNameVisibility()">
                                        <span class="ml-2 text-gray-700">Other</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Date of Birth -->
                            <div>
                                <label for="dob" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth <span class="text-red-500">*</span></label>
                                <input type="date" id="dob" name="dob" required onchange="calculateAge()" class="custom-input">
                            </div>

                            <!-- Age (Readonly) -->
                            <div>
                                <label for="age" class="block text-sm font-medium text-gray-700 mb-1">Age (Years)</label>
                                <input type="text" id="age" name="age" readonly class="custom-input border-gray-200 bg-gray-50 cursor-not-allowed">
                            </div>
                        </div>

                        <!-- Marital Status -->
                        <div>
                            <label for="maritalStatus" class="block text-sm font-medium text-gray-700 mb-1">Marital Status <span class="text-red-500">*</span></label>
                            <select id="maritalStatus" name="maritalStatus" required onchange="checkHusbandNameVisibility()" class="custom-input">
                                <option value="" disabled selected>Select status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                            </select>
                        </div>
                        
                        <!-- Passport Size Photo Upload -->
                        <div>
                            <label for="passportPhoto" class="block text-sm font-medium text-gray-700 mb-1">Passport Size Photo <span class="text-red-500">*</span></label>
                            <label for="passportPhoto" id="passportPhotoLabel" class="file-upload-label text-sm text-gray-500">Choose Passport Photo (Max 1MB)</label>
                            <input type="file" id="passportPhoto" name="passportPhoto" required class="file-input" accept="image/*" onchange="updateFileName('passportPhoto', 'passportPhotoLabel')">
                        </div>

                        <!-- Husband's Name (Conditional) -->
                        <div id="husbandNameField" class="col-span-1 hidden">
                            <label for="husbandName" class="block text-sm font-medium text-gray-700 mb-1">Husband's Name <span class="text-red-500">*</span></label>
                            <input type="text" id="husbandName" name="husbandName" class="custom-input">
                        </div>
                    </div>
                </div>
                
                <!-- Segment 2: Residential Details -->
                <div id="step-2" class="form-step-container step-container hidden" data-title="Residential Details">
                    <h2 class="text-2xl font-bold mb-6 text-indigo-700 border-b pb-2">2. Residential Details</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- State -->
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State <span class="text-red-500">*</span></label>
                            <select id="state" onchange="fetchDist(this)" name="state" required class="custom-input">
                                <option value="" disabled selected>Select State</option>
                            </select>
                        </div>
                        <!-- District -->
                        <div>
                            <label for="district" class="block text-sm font-medium text-gray-700 mb-1">District <span class="text-red-500">*</span></label>
                            <select id="district" name="district" required class="custom-input">
                                <option value="" disabled selected>Select District</option>
                            </select>
                        </div>
                        <!-- Parliamentary Assembly -->
                        <div>
                            <label for="parliamentaryAssembly" class="block text-sm font-medium text-gray-700 mb-1">Select Parlament<span class="text-red-500">*</span></label>
                            <select id="parliamentaryAssembly" onchange="fetchLocal(this)" name="parliamentaryAssembly" required class="custom-input">
                                <option value="" disabled selected>Select Assembly</option>
                            </select>
                        </div>
                        <!-- Local Assembly -->
                        <div>
                            <label for="localAssembly" class="block text-sm font-medium text-gray-700 mb-1">Local Assembly <span class="text-red-500">*</span></label>
                            <select id="localAssembly" name="localAssembly" required class="custom-input">
                                <option value="" disabled selected>Select Assembly</option>
                            </select>
                        </div>
                        <!-- Address Field -->
                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Full Address <span class="text-red-500">*</span></label>
                            <textarea id="address" name="address" rows="3" required class="custom-input"></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Segment 3: Identity Details -->
                <div id="step-3" class="form-step-container step-container hidden" data-title="Identity Details">
                    <h2 class="text-2xl font-bold mb-6 text-indigo-700 border-b pb-2">3. Identity Details</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Aadhar Card No -->
                        <div>
                            <label for="aadharNo" class="block text-sm font-medium text-gray-700 mb-1">Aadhar Card No. <span class="text-red-500">*</span></label>
                            <input type="text" id="aadharNo" name="aadharNo" required class="custom-input" maxlength="12" pattern="\d{12}" inputmode="numeric">
                        </div>
                        <!-- Aadhar Card Photo Upload -->
                        <div>
                            <label for="aadharPhoto" class="block text-sm font-medium text-gray-700 mb-1">Aadhar Card Photo <span class="text-red-500">*</span></label>
                            <label for="aadharPhoto" id="aadharPhotoLabel" class="file-upload-label text-sm text-gray-500">Upload Aadhar Photo (Max 1MB)</label>
                            <input type="file" id="aadharPhoto" name="aadharPhoto" required class="file-input" accept="image/*" onchange="updateFileName('aadharPhoto', 'aadharPhotoLabel')">
                        </div>
                        <!-- Identity Type Select -->
                        <div>
                            <label for="identityType" class="block text-sm font-medium text-gray-700 mb-1">Identity Proof Type <span class="text-red-500">*</span></label>
                            <select id="identityType" name="identityType" required class="custom-input">
                                <option value="" disabled selected>Select Identity Type</option>
                            </select>
                        </div>
                        <!-- Identity Proof Card No -->
                        <div id="div">
                            <label for="identityProofNo" class="block text-sm font-medium text-gray-700 mb-1">Identity Proof Card No. <span class="text-red-500">*</span></label>
                            <input type="text" id="identityProofNo" name="identityProofNo" required class="custom-input">
                        </div>
                        <!-- Identity Proof Image Upload -->
                        <div class="md:col-span-2">
                            <label for="identityProofImage" class="block text-sm font-medium text-gray-700 mb-1">Identity Proof Image <span class="text-red-500">*</span></label>
                            <label for="identityProofImage" id="identityProofImageLabel" class="file-upload-label text-sm text-gray-500">Upload Identity Proof Image (Max 1MB)</label>
                            <input type="file" id="identityProofImage" name="identityProofImage" required class="file-input" accept="image/*" onchange="updateFileName('identityProofImage', 'identityProofImageLabel')">
                        </div>
                    </div>
                </div>

                <!-- Segment 4: Confirmation and Submit -->
                <div id="step-4" class="form-step-container step-container hidden" data-title="Confirmation">
                    <h2 class="text-2xl font-bold mb-6 text-indigo-700 border-b pb-2">4. Review and Confirm</h2>

                    <p class="text-lg mb-6 font-medium text-gray-800">Please review all the details before final submission.</p>

                    <!-- Summary Table -->
                    <div class="bg-gray-50 p-4 sm:p-6 rounded-xl border border-gray-200 mb-8">
                        <h3 class="text-xl font-semibold mb-4 text-gray-700">Summary of Details</h3>
                        <div id="summary-content" class="space-y-3">
                            <p class="text-gray-500 italic">No data to display. Please click 'Previous' to fill out the form.</p>
                        </div>
                    </div>

                    <!-- Confirmation Checkbox -->
                    <div class="flex items-start mb-6">
                        <input id="confirmCheckbox" type="checkbox" required class="h-4 w-4 text-indigo-600 border-gray-300 rounded mt-1">
                        <label for="confirmCheckbox" class="ml-3 text-sm font-medium text-gray-700">
                            I confirm that all the provided details are true and correct to the best of my knowledge.
                            <span class="text-red-500">*</span>
                        </label>
                    </div>
                </div>

            </form>

            <!-- Navigation Buttons -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex justify-between">
                <button id="prev-button" onclick="prevStep()" class="flex items-center space-x-2 px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-full hover:bg-gray-300 transition duration-150 ease-in-out disabled:opacity-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Previous</span>
                </button>

                <button id="next-button" onclick="nextStep()" class="flex items-center space-x-2 px-8 py-3 bg-indigo-600 text-white font-semibold rounded-full shadow-lg hover:bg-indigo-700 transition duration-150 ease-in-out">
                    <span>Next</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </button>
                <button id="submit-button" onclick="finalFormSub(this)" class="hidden px-8 py-3 bg-green-600 text-white font-semibold rounded-full shadow-lg hover:bg-green-700 transition duration-150 ease-in-out disabled:opacity-50">
                    Submit Form
                </button>
            </div>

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


    <script src="{{ asset('js/re.js') }}">
     
    </script>

    <script>
        function load_state(){
            fetch("{{ route('fetchState') }}",{
                method: "GET",
                headers:{
                    "Content-Type" : "application/json"
                },
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var st = document.querySelector('#state');
                let len = data.data.length;
                var op = `<option selected disabled>Select State</option>`;
                for(i=0;i<len;i++){
                    op = op + `<option value="${data.data[i].State_Name}">${data.data[i].State_Name}</option>`;
                }
                st.innerHTML = op;
            })
            .catch((ero)=>{
                console.log(ero);
            })
        }
        
        function fetchDist(e){
            var val = e.value;
            var obj = JSON.stringify({'state':val});
            fetch("{{ route('fetchDist') }}",{
                method: "POST",
                body: obj,
                headers: {
                    "Content-Type" : "application/json",                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var dis = document.querySelector('#district');
                var op = `<option selected disabled>Select District</option>`;
                for(i=0;i<data.data.length;i++){
                    op = op + `<option value="${data.data[i].Dist_Name}">${data.data[i].Dist_Name}</option>`;
                }
                dis.innerHTML = op;
            })
            .catch((er)=>{
                console.log(er);
            })

            //Parlament Constituency fetch
            fetch("{{ route('parlamentFetch') }}",{
                method: "POST",
                body: obj,
                headers:{
                    "Content-Type" : "application/json"
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var parla = document.querySelector('#parliamentaryAssembly');
                var op = `<option selected disabled>Select Parlament</option>`;
                for(i=0;i<data.data.length;i++){
                    op = op + `<option value="${data.data[i].Constituency_Name}">${data.data[i].Constituency_Name}</option>`;
                }
                parla.innerHTML = op;
            })
            .catch((er)=>{
                console.log(er);
            })
        }

        //Local Assembly
        function fetchLocal(e){
            var val = e.value;
            var state = document.querySelector('#state').value;
            var obj = JSON.stringify({'state':state, 'parlament':val});

            fetch("{{ route('localAssembly') }}",{
                method: "POST",
                body: obj,
                headers:{
                    "Content-Type" : "application/json"
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                var local = document.querySelector('#localAssembly');
                var op = `<option selected disabled>Select Assembly</option>`;
                for(i=0;i<data.data.length;i++){
                    op = op + `<option value="${data.data[i].Constituency_Name}">${data.data[i].Constituency_Name}</option>`;
                }
                local.innerHTML = op;
            })
            .catch((er)=>{
                console.log(er);
            })
        }

        function identity_proof(){
            var arr = ["Ration Card", "Passport", "Admit Card", "Driving Licence", "PAN Card", "Electric Bill", "Bank Account"];
            var op = `<option selected disabled>Select Identity Type</option>`;
            var id = document.querySelector('#identityType');
            for(i=0;i<arr.length;i++){
                op = op + `<option value="${arr[i]}">${arr[i]}</option>`;
            }
            id.innerHTML = op;
        }
        identity_proof()
        load_state();
    </script>

<script src="{{ asset('js/upload.js') }}"></script>
</body>
</html>