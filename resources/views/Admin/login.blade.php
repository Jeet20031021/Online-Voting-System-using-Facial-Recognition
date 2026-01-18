<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Custom CSS for a gradient background effect */
        /* NOTE: You should ensure '{{ asset("images/adminPage.png") }}' is a valid path in your final environment */
        .background-gradient {
            background-image: url('{{ asset("images/adminPage.png") }}');
            background-size: cover;
            background-position: center;
        }

        /* Custom CSS for the card's subtle shadow and transition */
        .login-card {
            transition: all 0.3s ease-in-out;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.08);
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
<body class="background-gradient flex items-center justify-center min-h-screen p-4">

    <div id="dynamic-alert" class="alert-box fixed top-6 right-6 w-full max-w-sm p-4 rounded-lg shadow-xl text-white z-50" role="alert">
        <div class="flex items-center space-x-3">
            <svg id="alert-icon" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                </svg>
            <span id="alert-message" class="font-medium text-sm">Alert message goes here.</span>
        </div>
    </div>
    <div id="login-card" class="login-card w-full max-w-md bg-white rounded-xl shadow-2xl p-8 space-y-6">
        <h2 class="text-3xl font-extrabold text-center text-gray-900">
            Admin Login
        </h2>

        <form class="space-y-4" onsubmit="verifyOTP(event)" method="POST">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" id="email" name="email" required
                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
                        placeholder="you@example.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required
                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
                        placeholder="••••••••">
            </div>

            <button id="login-button" type="button" onclick="handleLoginAttempt()"
                    class="w-full py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                Login
            </button>

            <div id="otp-section" class="space-y-4 mt-6 hidden pt-4 border-t border-gray-200">
                <button class="text-lg font-semibold text-gray-800" type="button">
                    Verify OTP
                </button>

                <div>
                    <label for="otp" class="block text-sm font-medium text-gray-700">One-Time Password (OTP)</label>
                    <input type="text" id="otp" name="otp" required maxlength="6"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-center text-xl tracking-widest focus:ring-green-500 focus:border-green-500 transition duration-150 ease-in-out"
                            placeholder="_ _ _ _ _ _">
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out">
                    Verify OTP
                </button>

                <div class="flex justify-between items-center text-sm">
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
        let countdown; 
        const initialTime = 120; // 2 minutes in seconds

        // 💡 NEW ALERT BOX ELEMENTS
        const dynamicAlert = document.getElementById('dynamic-alert');
        const alertMessage = document.getElementById('alert-message');
        const alertIcon = document.getElementById('alert-icon');
        // ---------------------------------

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
        // ---------------------------------

        /**
         * Step 1: Handle initial login click to show OTP field and start the timer.
         */
        function handleLoginAttempt() {
            // In a real application, you would send email/password to the server here.
            // Assuming success for the demo:
            
            // 1. Show the OTP Section
            // otpSection.classList.remove('hidden');

            // // 2. Hide the initial Login button (optional, but good UX)
            // loginButton.classList.add('hidden');

            // // 3. Start the OTP countdown timer
            // startTimer(initialTime);

            // // 4. 💡 NEW: Show a success alert
            // showAlert('Login successful! Please verify the OTP sent to your email.', 'success');

            var email = document.getElementById('email').value;
            var pass = document.getElementById('password').value;

            if(email == ''){
                showAlert('Please Fill the Email field', 'error');
            }
            else if(pass == ''){
                showAlert('Please Fill the Password', 'error');
            }
            else{
                var form = new FormData();
                const token = document.querySelector('meta[name="csrf-token"]').content;
                form.append('email', email);
                form.append('pass', pass);
                form.append('_token', token);

                fetch("{{ route('asub') }}",{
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
                        showAlert(data.msg, 'error');
                    }
                    else if(data.status === 'p'){
                        showAlert(data.msg, 'error');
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

        function verifyOTP(e){
            e.preventDefault();
            var email = document.getElementById('email').value;
            var pass = document.getElementById('password').value;
            var otp = document.getElementById('otp').value;

            if(otp === ''){
                showAlert('Please fill OTP field', 'error');
            }
            else{
                var form = new FormData();
                const token = document.querySelector('meta[name="csrf-token"]').content;
                form.append('email', email);
                form.append('pass', pass);
                form.append('_token', token);
                form.append('otp', otp);

                fetch("{{ route('yesOTP') }}",{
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
                    if(data.status === 'fail'){
                        showAlert(data.msg, 'error');
                    }
                    else if(data.status === 'success'){
                        window.location.href = "{{ route('dashboard') }}"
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

            // Disable the resend link and set its style to disabled look
            resendLink.classList.add('text-gray-400', 'cursor-not-allowed');
            resendLink.classList.remove('text-indigo-600', 'hover:text-indigo-800', 'hover:underline');
            resendLink.removeAttribute('active'); 

            countdown = setInterval(() => {
                const minutes = Math.floor(timer / 60);
                const seconds = timer % 60;

                // Format the time as 00:00
                const formattedTime = `(${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')})`;
                timerDisplay.textContent = formattedTime;

                if (--timer < 0) {
                    clearInterval(countdown);
                    timerDisplay.textContent = '(Expired)';

                    // Activate the resend link
                    resendLink.classList.remove('text-gray-400', 'cursor-not-allowed');
                    resendLink.classList.add('text-indigo-600', 'hover:text-indigo-800', 'hover:underline');
                    resendLink.setAttribute('active', 'true');

                    // 💡 NEW: Show an info alert when the timer expires
                    showAlert('OTP expired.', 'info');
                }
            }, 1000); 
        }

        /**
         * Step 3: Handles the resend OTP action.
         * @param {Event} e - The click event.
         */
        function resendOtp(e) {
            e.preventDefault(); 

            // Only proceed if the link is marked as 'active' (timer expired)
            if (resendLink.getAttribute('active') === 'true') {
                // In a real application, call the server to resend the OTP.
                
                // 💡 NEW: Use the dynamic alert instead of a static alert()
                // showAlert('OTP has been resent! New timer starting.', 'success', 4000); 
                
                // Restart the timer
                // startTimer(initialTime);

            var email = document.getElementById('email').value;
            var pass = document.getElementById('password').value;

            if(email == ''){
                showAlert('Please Fill the Email field', 'error');
            }
            else if(pass == ''){
                showAlert('Please Fill the Password', 'error');
            }
            else{
                var form = new FormData();
                const token = document.querySelector('meta[name="csrf-token"]').content;
                form.append('email', email);
                form.append('pass', pass);
                form.append('_token', token);

                fetch("{{ route('asub') }}",{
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
                        showAlert(data.msg, 'error');
                    }
                    else if(data.status === 'p'){
                        showAlert(data.msg, 'error');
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

            } else {
                 // 💡 NEW: Show an error/info alert if the user clicks while the timer is running
                showAlert('Please wait for the timer to expire before resending the OTP.', 'error', 2500);
            }
        }
    </script>
</body>
</html>