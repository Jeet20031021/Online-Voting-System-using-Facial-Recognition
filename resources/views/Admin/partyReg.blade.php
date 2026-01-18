<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>New Party Register</title>
    <!-- Load Tailwind CSS CDN for modern, responsive styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/two.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fb;
        }
        /* Custom styling for all inputs and textareas
        .custom-input {
            @apply w-full p-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm;
        }
        /* Styling for the hidden file input's visible label */
        /* .file-upload-label {
            @apply block w-full text-center py-3 px-4 border border-dashed border-gray-400 rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out text-gray-500 font-medium;
        }*/
        .file-input {
            display: none;
        }
        /* Smooth transition for form steps */
        .form-step-container {
            transition: opacity 0.3s ease-in-out;
        }
    </style>
</head>

<body class="p-4 sm:p-8 min-h-screen flex items-center justify-center">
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
            <h1 class="text-3xl font-extrabold text-gray-800 mb-4 text-center">New Party Register</h1>
            <div class="flex justify-between items-center text-sm mb-3 text-gray-600">
                <span id="step-title" class="font-semibold text-indigo-600">Step 1 of 3: Party Information</span>
            </div>
            
            <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div id="progress-bar-fill" class="bg-indigo-600 h-2.5 rounded-full transition-all duration-500 ease-out" style="width: 33.33%"></div>
            </div>
        </header>

        <!-- Multi-Step Form Container -->
        <form id="multi-step-form" enctype="multipart/form-data" method="POST">
            @csrf

            <!-- Segment 1: Personal Information -->
            <div id="step-1" class="form-step-container" data-title="Party Information">
                <h2 class="text-2xl font-bold mb-6 text-indigo-700 border-b pb-2">1. Party Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Party Name<span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" required class="custom-input" placeholder="e.g., BJP">
                    </div>
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Party Email Address <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" required class="custom-input" placeholder="e.g., jane@example.com">
                    </div>
                    <!-- Presedent Name Name -->
                    <div class="md:col-span-2">
                        <label for="presedentName" class="block text-sm font-medium text-gray-700 mb-1">Party Presedent Name <span class="text-red-500">*</span></label>
                        <input type="text" id="presedentName" name="presedentName" required class="custom-input" placeholder="e.g., John Doe Sr.">
                    </div>
                    
                    <!-- Image Upload -->
                    <div class="md:col-span-2">
                        <label for="profileImage" class="block text-sm font-medium text-gray-700 mb-1">Upload Party Symbol<span class="text-red-500">*</span></label>
                        <label for="profileImage" id="profileImageLabel" class="file-upload-label text-sm">
                            <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Click to upload image
                        </label>
                        <input type="file" id="profileImage" name="profileImage" required class="file-input" accept="image/*" onchange="updateFileName('profileImage', 'profileImageLabel')">
                    </div>
                </div>
            </div>
            
            <!-- Segment 2: Address and Description -->
            <div id="step-2" class="form-step-container hidden" data-title="Address & Details">
                <h2 class="text-2xl font-bold mb-6 text-indigo-700 border-b pb-2">2. Address and Details</h2>

                <div class="grid grid-cols-1 gap-6">
                    <!-- Address Field -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Full Address <span class="text-red-500">*</span></label>
                        <textarea id="address" name="address" rows="5" required class="custom-input" placeholder="Street, City, State, Zip Code..."></textarea>
                    </div>

                    <!-- Description Field -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description About Party</label>
                        <textarea id="description" name="description" rows="5" class="custom-input" placeholder="Provide a brief description about party (optional)..."></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Segment 3: Review and Submit -->
            <div id="step-3" class="form-step-container hidden" data-title="Review and Submit">
                <h2 class="text-2xl font-bold mb-6 text-indigo-700 border-b pb-2">3. Review and Submit</h2>

                <p class="text-lg mb-6 font-medium text-gray-800">Please review all provided information before finalizing your submission.</p>

                <!-- Summary Table -->
                <div class="bg-gray-50 p-4 sm:p-6 rounded-xl border border-gray-200 mb-8">
                    <h3 class="text-xl font-semibold mb-4 text-gray-700">Summary of Information</h3>
                    <div id="summary-content" class="divide-y divide-gray-200">
                        <!-- Summary items will be inserted here by JavaScript -->
                        <p class="text-gray-500 italic p-3 text-center">Summary loading...</p>
                    </div>
                </div>

                <!-- Confirmation Checkbox -->
                <div class="flex items-start mb-6">
                    <input id="confirmCheckbox" type="checkbox" required class="h-4 w-4 text-indigo-600 border-gray-300 rounded mt-1">
                    <label for="confirmCheckbox" class="ml-3 text-sm font-medium text-gray-700">
                        I confirm that the information provided is accurate and complete.
                        <span class="text-red-500">*</span>
                    </label>
                </div>
            </div>

        </form>

        <!-- Navigation Buttons -->
        <div class="mt-8 pt-6 border-t border-gray-200 flex justify-between">
            <!-- Previous Button -->
            <button id="prev-button" onclick="prevStep()" class="flex items-center space-x-2 px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-full hover:bg-gray-300 transition duration-150 ease-in-out disabled:opacity-50" disabled>
                <i class="fa-solid fa-arrow-left"></i>
                <span>Previous</span>
            </button>

            <!-- Next Button (Hidden on the last step) -->
            <button id="next-button" onclick="nextStep()" class="flex items-center space-x-2 px-8 py-3 bg-indigo-600 text-white font-semibold rounded-full shadow-lg hover:bg-indigo-700 transition duration-150 ease-in-out">
                <span>Next</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>

            <!-- Submit Button (Visible only on the last step) -->
            <button id="submit-button" onclick="submitForm(event)" class="hidden px-8 py-3 bg-green-600 text-white font-semibold rounded-full shadow-lg hover:bg-green-700 transition duration-150 ease-in-out disabled:opacity-50">
                <i class="fa-solid fa-paper-plane mr-2"></i> Submit 
            </button>
        </div>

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


    <script>
        // --- Global Form State and Elements ---
        let currentStep = 1;
        const totalSteps = 3;
        const steps = document.querySelectorAll('.form-step-container');
        const progressBar = document.getElementById('progress-bar-fill');
        const stepTitle = document.getElementById('step-title');
        const prevButton = document.getElementById('prev-button');
        const nextButton = document.getElementById('next-button');
        const submitButton = document.getElementById('submit-button');
        const form = document.getElementById('multi-step-form');
        
        // --- Utilities ---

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

        // Updates the label text when a file is selected
        function updateFileName(inputId, labelId) {
            const input = document.getElementById(inputId);
            const label = document.getElementById(labelId);
            
            if (input.files && input.files.length > 0) {
                label.innerHTML = `<i class="fa-solid fa-file-circle-check mr-2 text-green-600"></i> Selected: ${input.files[0].name}`;
                label.classList.add('bg-green-100', 'border-green-400', 'text-green-700', 'font-semibold');
                label.classList.remove('border-gray-400', 'text-gray-500', 'bg-gray-50');
            } else {
                label.innerHTML = `<i class="fa-solid fa-cloud-arrow-up mr-2"></i> Click to upload profile image`;
                label.classList.remove('bg-green-100', 'border-green-400', 'text-green-700', 'font-semibold');
                label.classList.add('border-gray-400', 'text-gray-500');
            }
        }
        
        // --- Navigation Logic ---

        function showStep(stepIndex) {
            // Hide all steps and show the current one
            steps.forEach(step => {
                step.classList.add('hidden');
            });

            const currentStepElement = document.getElementById(`step-${stepIndex}`);
            currentStepElement.classList.remove('hidden');
            currentStep = stepIndex;

            // Update Header and Progress Bar
            const stepName = currentStepElement.getAttribute('data-title');
            stepTitle.textContent = `Step ${stepIndex} of ${totalSteps}: ${stepName}`;
            progressBar.style.width = `${(stepIndex / totalSteps) * 100}%`;

            // Update Button Visibility
            prevButton.disabled = currentStep === 1;
            nextButton.classList.toggle('hidden', currentStep === totalSteps);
            submitButton.classList.toggle('hidden', currentStep !== totalSteps);
            
            // Generate summary when entering the review step
            if (currentStep === totalSteps) {
                updateConfirmationSummary();
            }
            
            // Scroll to the top of the form card for better UX
            document.getElementById('form-card').scrollIntoView({ behavior: 'smooth' });
        }

        function validateStep(stepIndex) {
            const currentStepElement = document.getElementById(`step-${stepIndex}`);
            const requiredInputs = currentStepElement.querySelectorAll('[required]');
            let allValid = true;

            for (let input of requiredInputs) {
                if (!input.value || (input.type === 'file' && input.files.length === 0)) {
                    allValid = false;
                    // Focus on the first invalid element for better UX
                    if (!input.value && input.type !== 'file') input.focus(); 
                    break;
                }
            }
            
            if (!allValid) {
                showMessage("Validation Error", "Please fill out all required fields marked with * before proceeding to the next step.");
                return false;
            }
            return true;
        }

        function nextStep() {
            if (validateStep(currentStep)) {
                if (currentStep < totalSteps) {
                    showStep(currentStep + 1);
                }
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                showStep(currentStep - 1);
            }
        }
        
        // --- Summary Logic (Step 3) ---
        
        function getFieldValue(name) {
            const element = form.elements[name];
            return element && element.value ? element.value.trim() : 'N/A';
        }

        function getFileValue(name) {
             const input = document.getElementById(name);
             return (input && input.files && input.files.length > 0) ? input.files[0].name : 'No file uploaded';
        }

        // Helper function to create the summary rows
        function createSummaryRow(label, value, isFile = false) {
            const valueClass = isFile ? 'text-indigo-600 font-mono' : 'text-gray-800';
            
            // Textarea fields get a dedicated block for better display
            if (label.includes('Address') || label.includes('Description')) {
                return `
                    <div class="py-3">
                        <span class="block text-sm font-medium text-gray-500 mb-1">${label}</span>
                        <p class="text-sm font-semibold ${valueClass} whitespace-pre-wrap bg-white p-3 rounded-lg border border-gray-200">${value || 'None provided'}</p>
                    </div>
                `;
            }

            // Default side-by-side format
            return `
                <div class="grid grid-cols-2 gap-4 py-3">
                    <span class="text-sm font-medium text-gray-500">${label}</span>
                    <span class="text-sm font-semibold ${valueClass}">${value}</span>
                </div>
            `;
        }

        function updateConfirmationSummary() {
            const summaryContent = document.getElementById('summary-content');
            let html = '';

            // Segment 1 Fields
            html += createSummaryRow('Party Name', getFieldValue('name'));
            html += createSummaryRow('Email Address', getFieldValue('email'));
            html += createSummaryRow("Pary Presedent Name", getFieldValue('presedentName'));
            html += createSummaryRow('Profile Image', getFileValue('profileImage'), true);
            
            // Segment 2 Fields
            html += createSummaryRow('Full Address', getFieldValue('address'));
            html += createSummaryRow('Description', getFieldValue('description'));

            summaryContent.innerHTML = html;
        }

        // --- Initialization ---
        window.onload = function() {
            showStep(1); // Start on the first step
        };
    </script>

    <script>
        // --- Final Submission ---
        function submitForm(event) {
            event.preventDefault();
            const confirmCheckbox = document.getElementById('confirmCheckbox');
            
            if (!confirmCheckbox.checked) {
                showMessage("Confirmation Required", "You must check the confirmation box to submit the form.");
                return;
            }
            // Data Collection

            const pname = document.querySelector('#name').value;
            const email = document.querySelector('#email').value;
            const preName = document.querySelector('#presedentName').value;
            var img_sym = document.querySelector('#profileImage').files[0];
            const address = document.querySelector('#address').value;
            const des = document.querySelector('#description').value;
            const token = document.querySelector('input[name="_token"]').value;

            var form = new FormData();
            form.append('_token', token);
            form.append('pname', pname);
            form.append('email', email);
            form.append('preName', preName);
            form.append('img_symbol', img_sym);
            form.append('address', address);
            form.append('des', des);

            // const token = document.querySelector('meta[name="csrf-token"]').content;

            fetch("{{ route('forms_party') }}",
                {
                    method : "POST",
                    body: form,
                    headers: {
                        "X-CSRF-TOKEN" : token,
                    }
                }
            )
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                if(data.msg === 'error'){
                    var da = Object.values(data.error);
                    showMessage("Validation Error", da[0]);
                }
                else if(data.status === 'success'){
                    const submitButton = document.getElementById('submit-button');
                    // submitButton.disabled = true;
                    // Display success message
                    showMessage("Submission Successful!", "The new Party registration form has been successfully submitted and saved.");
                    setTimeout(()=>{
                        submitButton.disabled = false;
                        window.location.href = "{{ route('party') }}";
                    }, 3500);
                }
            })
            .catch((er)=>{
                console.log(er);
            })
        }
    </script>
</body>
</html>