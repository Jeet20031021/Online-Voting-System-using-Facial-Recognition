<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom CSS for a thematic, digital voting background */
        .background-voter {
            background-color: #0d1a2b; /* Dark blue/almost black base */
            background-image: 
                radial-gradient(circle at top right, rgba(255, 165, 0, 0.2) 0%, transparent 50%), 
                radial-gradient(circle at bottom left, rgba(0, 128, 0, 0.2) 0%, transparent 50%);
            /* Optional: Add a subtle pattern for a digital/matrix feel */
            background-size: 200% 200%;
            animation: moveGradient 15s ease infinite alternate;
        }

        @keyframes moveGradient {
            0% { background-position: 0% 0%; }
            100% { background-position: 100% 100%; }
        }

        /* Custom CSS for the card's subtle shadow and transition */
        .login-card {
            transition: all 0.3s ease-in-out;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); /* Stronger shadow for a dark background */
        }
        
        /* Custom CSS for the Alert Box Transition */
        .alert-box {
            /* Initial state: hidden off-screen to the right */
            transform: translateX(100%);
            opacity: 0;
            transition: transform 0.5s ease-out, opacity 0.5s ease-out;
        }
        .alert-box.show {
            /* Final state: visible on-screen */
            transform: translateX(0);
            opacity: 1;
        }
    </style>
</head>
<body class="background-voter flex items-center justify-center min-h-screen p-4">

    <div id="dynamic-alert" class="alert-box fixed top-6 right-6 w-full max-w-sm p-4 rounded-lg shadow-xl text-white z-50" role="alert">
        <div class="flex items-center space-x-3">
            <svg id="alert-icon" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                </svg>
            <span id="alert-message" class="font-medium text-sm">Alert message goes here.</span>
        </div>
    </div>
    <div id="login-card" class="login-card w-full max-w-sm bg-white rounded-xl shadow-2xl p-8 space-y-6">
        <h2 class="text-3xl font-extrabold text-center text-gray-900 flex items-center justify-center space-x-2">
            <span>🗳️</span>
            <span>Voter Portal Login</span>
        </h2>
        <p class="text-center text-sm text-gray-500">Secure access to your voter account.</p>

        <form class="space-y-4" onsubmit="sumitFun(event)">
            <div>
                <label for="epic-id" class="block text-sm font-medium text-gray-700">EPIC ID (Voter ID)</label>
                <input type="text" id="epic-id" name="epic-id" required maxlength="10"
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-600 focus:border-blue-600 transition duration-150 ease-in-out"
                       placeholder="ABC1234567">
            </div>

            <div>
                <label for="dob" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                <input type="date" id="dob" name="dob" required
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-600 focus:border-blue-600 transition duration-150 ease-in-out">
            </div>

            <button id="login-button" type="button" onclick="handleLoginAttempt()"
                    class="w-full py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                Login
            </button>

            <div id="otp-section" class="space-y-4 mt-6 hidden pt-4 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">
                    Enter OTP
                </h3>

                <div>
                    <label for="otp" class="block text-sm font-medium text-gray-700">One-Time Password (OTP)</label>
                    <input type="text" id="otp" name="otp" required maxlength="6"
                           class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-center text-xl tracking-widest focus:ring-green-500 focus:border-green-500 transition duration-150 ease-in-out"
                           placeholder="_ _ _ _ _ _">
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out">
                    Verify & Proceed
                </button>

                <div class="flex justify-between items-center text-sm mt-4">
                    <a href="#" id="resend-otp-link" onclick="resendOtp(event)"
                       class="text-gray-400 font-medium cursor-not-allowed hover:underline transition duration-150 ease-in-out">
                        Resend OTP
                    </a>

                    <span id="otp-timer" class="text-red-500 font-semibold">
                        (02:00)
                    </span>
                </div>
            </div>
        </form>
    </div>

    <script>
        const otpSection = document.getElementById('otp-section');
        const loginButton = document.getElementById('login-button');
        const resendLink = document.getElementById('resend-otp-link');
        const timerDisplay = document.getElementById('otp-timer');
        // 💡 NEW ALERT BOX ELEMENTS
        const dynamicAlert = document.getElementById('dynamic-alert');
        const alertMessage = document.getElementById('alert-message');
        const alertIcon = document.getElementById('alert-icon');
        
        let countdown; // Variable to hold the interval timer
        const initialTime = 120; // 2 minutes in seconds

/**
         * 💡 NEW: Displays the dynamic alert box with a message, type, and icon.
         * @param {string} message - The text to display in the alert.
         * @param {'success'|'error'|'info'} type - The type of alert to style the box.
         * @param {number} duration - Time in milliseconds before the alert auto-hides.
         */
        function showAlert(message, type = 'info', duration = 3000) {
            // 1. Reset classes for previous color/icon
            dynamicAlert.className = 'alert-box fixed top-6 right-6 w-full max-w-sm p-4 rounded-lg shadow-xl text-white z-50';
            alertIcon.innerHTML = ''; // Clear existing icon

            // 2. Set message
            alertMessage.textContent = message;

            // 3. Set styles and icon based on type
            let colorClass;
            let iconSvgPath;

            switch (type) {
                case 'success':
                    colorClass = 'bg-green-500';
                    // Checkmark icon
                    iconSvgPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />';
                    break;
                case 'error':
                    colorClass = 'bg-red-600';
                    // X icon
                    iconSvgPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
                    break;
                case 'info':
                default:
                    colorClass = 'bg-blue-500';
                    // Info icon (exclamation mark circle)
                    iconSvgPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';
                    break;
            }

            dynamicAlert.classList.add(colorClass);
            alertIcon.innerHTML = iconSvgPath; // Insert the path into the SVG container

            // 4. Show the alert (triggering the transition)
            // Use setTimeout to ensure the browser has time to apply the initial 'alert-box' classes 
            // before adding 'show' to trigger the animation.
            setTimeout(() => {
                dynamicAlert.classList.add('show');
            }, 10);

            // 5. Auto-hide the alert
            setTimeout(() => {
                dynamicAlert.classList.remove('show');
            }, duration);
        }


        /**
         * Step 1: Handle initial login click to show OTP field and start the timer.
         */
        function handleLoginAttempt() {
            const epicId = document.getElementById('epic-id').value.trim();
            const dob = document.getElementById('dob').value.trim();

            if (epicId === '') {
                showAlert('EPIC ID cannot be empty. Please enter your Voter ID.', 'error');
                return;
            } else if (dob === '') {
                showAlert('Date of Birth cannot be empty. Please select your birth date.','error');
                return;
            }
            else{
                var form = new FormData();
                const token = document.querySelector('meta[name="csrf-token"]').content;
                form.append('epicid', epicId);
                form.append('dob', dob);
                form.append('_token', token);

                fetch("{{ route('apiS') }}", {
                    method: "POST",
                    body: form,
                    headers:{
                        "X-CSRF-TOKEN":token,
                    }
                })
                .then((res)=>{
                    return res.json();
                })
                .then((data)=>{
                    if(data.status === 'e'){
                        showAlert(data.msg,'error');
                    }
                    else{
                        showAlert('Login successful! Please verify the OTP sent to your email.', 'success');
                        otpSection.classList.remove('hidden');
                        loginButton.classList.add('hidden');
                        startTimer(initialTime);
                    }
                })
                .catch((error)=>{
                    console.log(error);
                })
            }
        }

        /**
         * Step 2: Manages the 2-minute countdown.
         * @param {number} durationInSeconds - The time to start the countdown from.
         */
        function startTimer(durationInSeconds) {
            let timer = durationInSeconds;
            clearInterval(countdown); // Clear any existing timer first

            // Initial state: Disable the resend link visually and functionally
            resendLink.classList.add('text-gray-400', 'cursor-not-allowed');
            resendLink.classList.remove('text-blue-600', 'hover:text-blue-800', 'hover:underline');
            resendLink.removeAttribute('active'); // Custom attribute to manage state
            timerDisplay.classList.remove('text-green-500');
            timerDisplay.classList.add('text-red-500');


            countdown = setInterval(() => {
                const minutes = Math.floor(timer / 60);
                const seconds = timer % 60;

                // Format the time as 00:00
                const formattedTime = `(${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')})`;
                timerDisplay.textContent = formattedTime;

                if (--timer < 0) {
                    clearInterval(countdown);
                    timerDisplay.textContent = '(Available)';
                    timerDisplay.classList.remove('text-red-500');
                    timerDisplay.classList.add('text-green-500');

                    // Activate the resend link
                    resendLink.classList.remove('text-gray-400', 'cursor-not-allowed');
                    resendLink.classList.add('text-blue-600', 'hover:text-blue-800', 'hover:underline');
                    resendLink.setAttribute('active', 'true');
                }
            }, 1000); // Update every 1 second
        }

        /**
         * Step 3: Handles the resend OTP action.
         * @param {Event} e - The click event.
         */
        function resendOtp(e) {
            e.preventDefault(); // Prevent default link behavior (page refresh)

            // Only proceed if the link is marked as 'active' (timer expired)
            if (resendLink.getAttribute('active') === 'true') {
                const epicId = document.getElementById('epic-id').value.trim();
                const dob = document.getElementById('dob').value.trim();

                var form = new FormData();
                const token = document.querySelector('meta[name="csrf-token"]').content;
                form.append('epicid', epicId);
                form.append('dob', dob);
                form.append('_token', token);

                fetch("{{ route('apiS') }}", {
                    method: "POST",
                    body: form,
                    headers:{
                        "X-CSRF-TOKEN":token,
                    }
                })
                .then((res)=>{
                    return res.json();
                })
                .then((data)=>{
                    if(data.status === 'e'){
                        showAlert(data.msg,'error');
                    }
                    else{
                        showAlert('OTP has been resent! New timer starting.', 'success', 4000);
                        // otpSection.classList.remove('hidden');
                        // loginButton.classList.add('hidden');
                        startTimer(initialTime);
                    }
                })
                .catch((error)=>{
                    console.log(error);
                })
                
            }
        }

        function sumitFun(event){
            event.preventDefault();
            const epicId = document.getElementById('epic-id').value.trim();
            const dob = document.getElementById('dob').value.trim();
            const otp = document.getElementById('otp').value.trim();

            if(otp === ''){
                showAlert('Please fill the OTP field.', 'error');
            }
            else{
                var form = new FormData();
                const token = document.querySelector('meta[name="csrf-token"]').content;
                form.append('epicid', epicId);
                form.append('dob', dob);
                form.append('otp', otp);
                form.append('_token', token);

                fetch("{{ route('vOTP') }}", {
                   method: "POST",
                    body: form,
                    headers:{
                        "X-CSRF-TOKEN":token,
                    } 
                })
                .then((res)=>{
                    return res.json();
                })
                .then((data)=>{
                    if(data.status === 'failed'){
                        showAlert(data.msg, 'error');
                    }
                    else{
                        window.location.href = "{{ route('Vdash') }}"
                    }
                })
                .catch((error)=>{
                    console.log(error);
                })
            }
        }
    </script>
</body>
</html>