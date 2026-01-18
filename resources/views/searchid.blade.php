<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search in Electoral Roll - ECI</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Base Styling and Colors */
        :root {
            --primary-blue: #003366;
            --active-epic: #4a5c9f; /* A darker blue/purple for the active tab */
            --details-green: #37b75f;
            --bg-light: #f4f6f9;
            --border-color: #ddd;
            --form-bg: #fff;
            --alert-error: #dc3545; /* New error color for alert */
            --alert-bg: #f8d7da; /* New background for alert */
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-light);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
            min-height: 100vh;
        }

        /* Main Container */
        .container {
            width: 100%;
            max-width: 900px;
            background-color: var(--form-bg);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Header & Logo */
        .header {
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
        }
        
        .header-left {
            display: flex;
            align-items: center;
        }

        .logo-img {
            height: 40px;
            margin-right: 15px;
            /* Placeholder for the logo image */
            content: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"%3E%3Crect width="100" height="100" fill="%23f0f8ff"%3E%3C/rect%3E%3Ccircle cx="50" cy="50" r="40" fill="%234a5c9f"%3E%3C/circle%3E%3Ctext x="50" y="55" font-size="30" fill="%23fff" text-anchor="middle"%3EE%3C/text%3E%3C/svg%3E');
        }

        .header-title {
            color: var(--primary-blue);
            font-size: 18px;
            font-weight: 700;
        }

        .home-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
        }

        /* Search Section Title */
        .search-title {
            text-align: center;
            padding: 20px;
            font-size: 22px;
            color: var(--primary-blue);
            font-weight: 400;
        }
        
        /* Search Tabs/Pills */
        .search-tabs {
            display: flex;
            justify-content: center;
            padding: 0 20px;
            margin-bottom: 20px;
        }

        .tab-button {
            flex-grow: 1;
            padding: 15px 0;
            text-align: center;
            cursor: pointer;
            color: #fff;
            font-weight: 700;
            transition: background-color 0.3s;
            border: 1px solid transparent;
        }

        .tab-epic {
            background-color: var(--active-epic);
            border-radius: 4px 0 0 4px;
        }

        .tab-details {
            background-color: var(--details-green);
            border-radius: 0 4px 4px 0;
        }
        
        .tab-button.active {
            box-shadow: 0 0 0 3px rgba(0, 51, 102, 0.3); /* Subtle highlight */
            transform: translateY(-2px);
            z-index: 1; /* Bring active tab slightly forward */
        }
        
        .tab-button:not(:last-child) {
            margin-right: 2px; /* Small gap between pills */
        }

        /* Form Area */
        .form-area {
            padding: 0 20px 30px;
        }
        
        .form-content {
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 25px;
            background-color: var(--bg-light);
        }

        /* Language and Input Styling */
        .language-select, .form-row {
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap; /* Allows wrapping on small screens */
            gap: 20px;
        }
        
        .form-row {
            justify-content: space-between;
        }

        .form-group {
            flex: 1 1 45%; /* Flex-basis for two-column layout */
            min-width: 250px; /* Minimum width before wrapping */
        }

        label {
            display: block;
            font-size: 14px;
            color: #555;
            margin-bottom: 5px;
        }
        
        /* Mandatory Star */
        label span {
            color: red;
            font-weight: 700;
            margin-left: 2px;
        }

        input[type="text"], input[type="email"], input[type="date"], select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 16px;
            color: #333;
            appearance: none; /* Removes default OS styling for select */
        }

        /* Captcha Styling */
        .captcha-section {
            display: flex;
            align-items: flex-end; /* Align inputs to the bottom */
            gap: 20px;
            margin-top: 25px;
        }
        
        .captcha-box {
            background-color: #e0e0e0;
            padding: 8px;
            border-radius: 4px;
            font-style: italic;
            font-size: 24px;
            letter-spacing: 2px;
            user-select: none;
            flex-shrink: 0;
            color: #000;
            width: 150px; /* Fixed width for captcha image */
            text-align: center;
        }
        
        .captcha-group {
            flex-grow: 1;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .action-buttons button {
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .search-btn {
            background-color: var(--primary-blue);
            color: #fff;
        }

        .clear-btn {
            background-color: #a0a0a0;
            color: #fff;
        }

        @keyframes fade-in {
          from {
            transform: translateY(-20px);
            opacity: 0;
          }
          to {
            transform: translateY(0);
            opacity: 1;
          }
        }
        .animate-fade-in {
          animation: fade-in 0.3s ease-out;
        }
        
        /* --- Alert Box Styling (New Addition) --- */
        .alert-box {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            max-width: 90%;
            min-width: 300px;
            padding: 15px 20px;
            border: 1px solid var(--alert-error);
            border-radius: 6px;
            background-color: var(--alert-bg);
            color: var(--alert-error);
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .alert-box.show {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }

        .alert-close-btn {
            background: none;
            border: none;
            color: var(--alert-error);
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
            padding: 0 5px;
            line-height: 1;
            margin-left: 15px;
            opacity: 0.8;
            transition: opacity 0.2s;
        }

        .alert-close-btn:hover {
            opacity: 1;
        }
        /* --- End Alert Box Styling (New Addition) --- */
        
        /* Media Query for Mobile Layout */
        @media (max-width: 600px) {
            .form-group {
                flex: 1 1 100%; /* Single column on mobile */
            }
            
            .search-tabs {
                flex-direction: column;
            }
            
            .tab-button {
                border-radius: 4px !important; /* Fix rounding on mobile */
                margin-bottom: 5px;
            }
            
            .tab-button:not(:last-child) {
                margin-right: 0;
            }

            .captcha-section {
                flex-direction: column;
                align-items: stretch;
            }
            
            .alert-box {
                top: 10px;
                min-width: 90%;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="logo-img" alt="ECI Logo"></div>
                <div class="header-title">VOTERS SERVICE PORTAL</div>
            </div>
            <a href="{{ route('home') }}" class="home-link">Home ⇱</a>
        </div>

        <div class="search-title">Search in Electoral Roll</div>

        <div class="search-tabs">
            <div class="tab-button tab-epic active" id="tab-epic" data-form="epic-search-form">
                ईपीआईसी द्वारा खोजें / Search by EPIC
            </div>
            <div class="tab-button tab-details" id="tab-details" data-form="details-search-form">
                विवरण द्वारा खोजें / Search by Details
            </div>
        </div>
        
        <div class="form-area">
            <div class="form-content">
                
                {{-- <div class="language-select">
                    <div class="form-group">
                        <label for="language">भाषा का चयन करें/Select Language</label>
                        <select id="language">
                            <option value="en">English</option>
                            <option value="hi">Hindi</option>
                        </select>
                    </div>
                </div> --}}

                <div id="epic-search-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="epic-number">ईपीआईसी संख्या / EPIC Number <span>*</span></label>
                            <input type="text" id="epic-number" placeholder="Your EPIC Number" required>
                        </div>
                        <div class="form-group">
                            <label for="epic-state">राज्य / State <span>*</span></label>
                            <select id="epic-state" required>
                            </select>
                        </div>
                    </div>
                    
                    <div class="captcha-section">
                        <div class="captcha-group">
                            <label for="captcha-code">Captcha Code <span>*</span></label>
                            <input class="captcha-box" onclick="captcha_gen()" id="captcha" readonly>
                        </div>
                        <div class="captcha-group">
                            <label for="enter-captcha">Enter Captcha <span>*</span></label>
                            <input type="text" id="enter-captcha" required>
                        </div>
                    </div>
                </div>

                <div id="details-search-form" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="details-state">राज्य / State <span>*</span></label>
                            <select id="details-state" required>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="name">नाम / Name <span>*</span></label>
                            <input type="text" id="name" placeholder="Enter Full Name" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="father-name">पिता/पति का नाम / Father's <span>*</span></label>
                            <input type="text" id="father-name" placeholder="Enter Father's Name" required>
                        </div>
                        <div class="form-group">
                            <label for="dob">जन्मतिथि / Date of Birth <span>*</span></label>
                            <input type="date" id="dob" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">ईमेल आईडी / Email ID</label>
                            <input type="email" id="email" placeholder="Enter Email ID">
                        </div>
                        <div class="form-group"></div>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button  class="search-btn">SEARCH</button>
                    <button type="reset" class="clear-btn">CLEAR</button>
                </div>
            </div>
        </div>
    </div>

    <div id="custom-alert" class="alert-box" role="alert">
        <span id="alert-message"></span>
        <button type="button" class="alert-close-btn" aria-label="Close" onclick="document.getElementById('custom-alert').classList.remove('show');">&times;</button>
    </div>
    <script>
        function load(){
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
                var st = document.querySelector('#epic-state');
                var mk = document.querySelector('#details-state');
                let len = data.data.length;
                var op = `<option selected disabled>Select State</option>`;
                for(i=0;i<len;i++){
                    op = op + `<option value="${data.data[i].State_Name}">${data.data[i].State_Name}</option>`;
                }
                st.innerHTML = op;
                mk.innerHTML = op;
            })
            .catch((ero)=>{
                console.log(ero);
            })
        }
        load();
    </script>
    <script>
        const epicTab = document.getElementById('tab-epic');
        const detailsTab = document.getElementById('tab-details');
        const epicForm = document.getElementById('epic-search-form');
        const detailsForm = document.getElementById('details-search-form');
        var mmm = true;

        /**
         * Shows a custom, dismissible alert box.
         * @param {string} message - The message to display.
         */
        function showAlert(message) {
            const alertBox = document.getElementById('custom-alert');
            const alertMessage = document.getElementById('alert-message');
            
            // Set message
            alertMessage.textContent = message;

            // Show alert
            alertBox.classList.add('show');

            // Automatically hide after 4 seconds
            setTimeout(() => {
                alertBox.classList.remove('show');
            }, 4000);
        }
        
        /**
         * Toggles the visibility of the search forms and the active state of the tabs.
         * @param {string} mode - The mode to switch to ('epic' or 'details').
         */
        function toggleSearchMode(mode) {
            if (mode === 'epic') {
                // Activate EPIC tab and show its form
                epicTab.classList.add('active');
                detailsTab.classList.remove('active');
                epicForm.style.display = 'block';
                detailsForm.style.display = 'none';
                mmm = true;
            }else if (mode === 'details') {
                // Activate Details tab and show its form
                epicTab.classList.remove('active');
                detailsTab.classList.add('active');
                epicForm.style.display = 'none';
                detailsForm.style.display = 'block';
                mmm = false;
            }
        }

        // Event listeners for tab switching
        epicTab.addEventListener('click', () => toggleSearchMode('epic'));
        detailsTab.addEventListener('click', () => toggleSearchMode('details'));
        
        // Initial setup to ensure the correct form is displayed on load
        document.addEventListener('DOMContentLoaded', () => {
            // Check which form is initially set to active in HTML (epic is in this case)
            if (epicTab.classList.contains('active')) {
                toggleSearchMode('epic');
            } else if (detailsTab.classList.contains('active')) {
                toggleSearchMode('details');
            }
            captcha_gen(); // Ensure captcha is generated on load
        });

        // Reset Button
        document.querySelector('.clear-btn').addEventListener('click',(e)=>{
            e.preventDefault();
            window.location.reload();
        });

        // Captcha Generate
        function captcha_gen(){
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let result = '';
    const charactersLength = characters.length;
    for (let i = 0; i < 6; i++) {
        // Pick a random character from the set
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
    } 
            document.querySelector('.captcha-box').removeAttribute('readonly');
        document.querySelector('.captcha-box').setAttribute('value', result);
        document.querySelector('.captcha-box').setAttribute('readonly', '');
        }

        var form = document.querySelector('.search-btn').addEventListener('click', (e)=>{
            e.preventDefault();
            var form = new FormData();
            if(mmm === true){
                var epic = document.querySelector('#epic-number').value;
                var state = document.querySelector('#epic-state').value;
                var cap = document.querySelector('#enter-captcha').value;
                var ocap = document.querySelector('.captcha-box').value;
                var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                

                if(epic === ''){
                    showAlert('Please Filled epic number'); // Use showAlert
                }
                else if(state === 'Select State'){ // Assuming 'Select State' is the disabled option value
                    showAlert('Please select your state'); // Use showAlert
                }
                else if(cap !== ocap){
                    showAlert('Incorrect Captcha'); // Use showAlert
                }
                else{
                    form.append('epic', epic);
                    form.append('state', state);
                    form.append('searchType', 'type1');
                    form.append('_token', token);

                    fetch("{{ route('ss') }}",{
                        method: "POST",
                        body: form,
                        headers:{
                            "X-CSRF-TOKEN" : token,
                        }
                    })
                    .then((res)=>{
                        return res.json();
                    })
                    .then((data)=>{
                        if(data.msg === 'Success'){
                            window.location.href = `/Voter Details/${data.id}`;
                        }
                        else{
                            showAlert("Invalid Credentails!"); // Use showAlert
                        }
                    })
                    .catch((er)=>{
                        console.log(er);
                        showAlert("An error occurred during search."); // Use showAlert for fetch errors
                    })
                }
            }
            else{
                var name = document.querySelector('#name').value;
                var state = document.querySelector('#details-state').value;
                var fname = document.querySelector('#father-name').value;
                var dob = document.querySelector('#dob').value;
                var email = document.querySelector('#email').value;
                var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // Re-validate details search required fields
                if(state === 'Select State'){
                    showAlert('Please select your state');
                } else if(name === ''){
                    showAlert('Please enter your Name');
                } else if(fname === ''){
                    showAlert("Please enter Father's/Husband's Name");
                } else if(dob === ''){
                    showAlert('Please enter your Date of Birth');
                } else {
                    // Note: The original code only checked if email was not empty, but it's optional in the form.
                    // The original check was: if(name !== '' && fname !== '' && dob !== '' && email !== '' && state !== '')
                    // The updated check for required fields is above. Now we proceed with the fetch.

                    form.append('name', name);
                    form.append('fname', fname);
                    form.append('dob', dob);
                    form.append('email', email); // Appending even if empty
                    form.append('_token', token);
                    form.append('state', state);
                    form.append('searchType', 'type2');

                    fetch("{{ route('ss') }}",{
                        method: "POST",
                        body: form,
                        headers:{
                            "X-CSRF-TOKEN" : token,
                        }
                    })
                    .then((res)=>{
                        return res.json();
                    })
                    .then((data)=>{
                        if(data.msg === 'Success'){
                            window.location.href = `/Voter Details/${data.id}`;
                        }
                        else{
                            showAlert( "Invalid Credentails!"); // Use showAlert
                        }
                    })
                    .catch((er)=>{
                        console.log(er);
                        showAlert("An error occurred during search."); // Use showAlert for fetch errors
                    })
                }
            }
        });
        // Removed the extra captcha_gen() call from the end, as it's now in DOMContentLoaded
    </script>
</body>
</html>