   // --- Dashboard Sidebar Logic ---
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            
            if (sidebar.classList.contains('sidebar-open')) {
                // Close sidebar
                sidebar.classList.remove('sidebar-open');
                mainContent.classList.remove('main-content-shifted');
            } else {
                // Open sidebar
                sidebar.classList.add('sidebar-open');
                // Only shift main content on larger screens
                if (window.innerWidth >= 768) { 
                    mainContent.classList.add('main-content-shifted');
                }
            }
        }
        
        // Close sidebar on small screens when background is clicked
        window.addEventListener('resize', () => {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            if (window.innerWidth < 768 && sidebar.classList.contains('sidebar-open')) {
                mainContent.classList.remove('main-content-shifted');
            }
        });


        // --- Form Variables and Utility ---
        let currentStep = 1;
        const totalSteps = 4;
        const steps = document.querySelectorAll('.form-step-container');
        const progressBar = document.getElementById('progress-bar-fill');
        const stepTitle = document.getElementById('step-title');
        const prevButton = document.getElementById('prev-button');
        const nextButton = document.getElementById('next-button');
        const submitButton = document.getElementById('submit-button');
        const husbandNameField = document.getElementById('husbandNameField');
        const form = document.getElementById('multi-step-form');
        
        // Utility to show custom message box instead of alert()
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

        // --- Core Form Navigation Logic ---
        function showStep(stepIndex) {
            // Hide all steps
            steps.forEach((step, index) => {
                step.classList.add('hidden');
            });

            // Show current step
            const currentStepElement = document.getElementById(`step-${stepIndex}`);
            currentStepElement.classList.remove('hidden');
            currentStep = stepIndex;

            // Update Header
            const stepName = currentStepElement.getAttribute('data-title');
            stepTitle.textContent = `Step ${stepIndex} of ${totalSteps}: ${stepName}`;
            
            // Update Progress Bar
            progressBar.style.width = `${(stepIndex / totalSteps) * 100}%`;

            // Update Button Visibility
            prevButton.disabled = currentStep === 1;
            nextButton.classList.toggle('hidden', currentStep === totalSteps);
            submitButton.classList.toggle('hidden', currentStep !== totalSteps);
            
            // Special update for the confirmation step
            if (currentStep === totalSteps) {
                updateConfirmationSummary();
            }
            // Scroll to the top of the form card
            document.getElementById('form-card').scrollIntoView({ behavior: 'smooth' });
        }

        function validateStep(stepIndex) {
            const currentStepElement = document.getElementById(`step-${stepIndex}`);
            const requiredInputs = currentStepElement.querySelectorAll('[required]');
            let allValid = true;

            for (let input of requiredInputs) {
                // Ignore conditional field validation if it's hidden
                if (input.closest('.hidden') && input.closest('#husbandNameField')) continue;

                if (input.type === 'radio' && input.name) {
                    // Check if at least one radio button in the group is checked
                    const radioGroup = document.querySelector(`input[name="${input.name}"]:checked`);
                    if (!radioGroup) {
                        allValid = false;
                        break;
                    }
                } else if (!input.value || (input.type === 'file' && input.files.length === 0)) {
                    allValid = false;
                    break;
                }
            }
            
            if (!allValid) {
                showMessage("Validation Error", "Please fill out all required fields marked with * before proceeding.");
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

        // --- Segment 1 Specific Logic: Age Calculation ---
        function calculateAge() {
            const dobInput = document.getElementById('dob');
            const ageInput = document.getElementById('age');
            const dob = new Date(dobInput.value);
            
            if (isNaN(dob)) {
                ageInput.value = '';
                return;
            }

            const today = new Date();
            let age = today.getFullYear() - dob.getFullYear();
            const m = today.getMonth() - dob.getMonth();

            if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                age--;
            }

            ageInput.value = age > 0 ? age : 'N/A';
        }

        // --- Segment 1 Specific Logic: Conditional Husband Name Field ---
        function checkHusbandNameVisibility() {
            // Get selected gender (using radio button group)
            const gender = form.querySelector('input[name="gender"]:checked')?.value;
            // Get selected marital status (using select tag)
            const maritalStatus = document.getElementById('maritalStatus').value;

            // Condition: gender is female AND marital status is married
            const isFemaleAndMarried = (gender === 'Female' && maritalStatus === 'Married');

            if (isFemaleAndMarried) {
                husbandNameField.classList.remove('hidden');
                document.getElementById('husbandName').setAttribute('required', 'required');
            } else {
                husbandNameField.classList.add('hidden');
                document.getElementById('husbandName').removeAttribute('required');
                // Clear the value if hidden
                document.getElementById('husbandName').value = '';
            }
        }

        // --- File Name Display Logic (for file inputs) ---
        function updateFileName(inputId, labelId) {
            const input = document.getElementById(inputId);
            const label = document.getElementById(labelId);
            const defaultText = labelId === 'passportPhotoLabel' ? 'Choose Passport Photo (Max 1MB)' : (labelId === 'aadharPhotoLabel' ? 'Upload Aadhar Photo (Max 1MB)' : 'Upload Identity Proof Image (Max 1MB)');
            
            if (input.files && input.files.length > 0) {
                label.textContent = `Selected: ${input.files[0].name}`;
                label.classList.add('bg-indigo-100', 'border-indigo-400');
                label.classList.remove('border-gray-400', 'text-gray-500');
                label.classList.add('text-indigo-700', 'font-semibold');
            } else {
                label.textContent = defaultText;
                label.classList.remove('bg-indigo-100', 'border-indigo-400', 'text-indigo-700', 'font-semibold');
                label.classList.add('border-gray-400', 'text-gray-500');
            }
        }

        // --- Segment 4 Specific Logic: Summary Population ---
        function getFieldValue(name) {
            const element = form.elements[name];
            if (element) {
                if (element.type === 'select-one' || element.type === 'textarea' || element.type === 'text' || element.type === 'date' || element.type === 'number' || element.type === 'email' || element.type === 'password') {
                    return element.value || 'N/A';
                }
                if (element.length > 0 && element[0].type === 'radio') {
                    const checked = Array.from(element).find(radio => radio.checked);
                    return checked ? checked.value : 'N/A';
                }
            }
            return 'N/A';
        }

        function getFileValue(name) {
             const input = document.getElementById(name);
             return (input && input.files && input.files.length > 0) ? input.files[0].name : 'No file selected';
        }

        function createSummaryRow(label, value, isFile = false) {
            return `
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-2 border-b border-gray-100 last:border-b-0">
                    <span class="text-sm font-medium text-gray-500">${label}</span>
                    <span class="text-sm font-semibold text-gray-800 ${isFile ? 'text-indigo-600' : ''}">${value}</span>
                </div>
            `;
        }

        function updateConfirmationSummary() {
            const summaryContent = document.getElementById('summary-content');
            let html = '';

            // 1. Bio Details
            html += '<h4 class="font-bold text-lg text-indigo-700 mt-2 mb-2">Bio Details</h4>';
            html += createSummaryRow('Epic ID', getFieldValue('epicId'));
            html += createSummaryRow('Full Name', getFieldValue('name'));
            html += createSummaryRow("Father's Name", getFieldValue('fatherName'));
            html += createSummaryRow("Mother's Name", getFieldValue('motherName'));
            html += createSummaryRow('Gender', getFieldValue('gender'));
            html += createSummaryRow('Date of Birth', getFieldValue('dob'));
            html += createSummaryRow('Age', getFieldValue('age'));
            html += createSummaryRow('Marital Status', getFieldValue('maritalStatus'));
            html += createSummaryRow('Passport Photo', getFileValue('passportPhoto'), true);
            
            // Conditional Husband Name
            if (getFieldValue('gender') === 'Female' && getFieldValue('maritalStatus') === 'Married') {
                 html += createSummaryRow("Husband's Name", getFieldValue('husbandName'));
            }

            // 2. Residential Details
            html += '<h4 class="font-bold text-lg text-indigo-700 mt-4 mb-2 border-t pt-4">Residential Details</h4>';
            html += createSummaryRow('State', getFieldValue('state'));
            html += createSummaryRow('District', getFieldValue('district'));
            html += createSummaryRow('Parliamentary Assembly', getFieldValue('parliamentaryAssembly'));
            html += createSummaryRow('Local Assembly', getFieldValue('localAssembly'));
            html += createSummaryRow('Full Address', getFieldValue('address'));

            // 3. Identity Details
            html += '<h4 class="font-bold text-lg text-indigo-700 mt-4 mb-2 border-t pt-4">Identity Details</h4>';
            html += createSummaryRow('Aadhar Card No.', getFieldValue('aadharNo'));
            html += createSummaryRow('Aadhar Photo', getFileValue('aadharPhoto'), true);
            html += createSummaryRow('Identity Proof Type', getFieldValue('identityType'));
            html += createSummaryRow('Identity Proof Card No.', getFieldValue('identityProofNo'));
            html += createSummaryRow('Identity Proof Image', getFileValue('identityProofImage'), true);


            summaryContent.innerHTML = html;
        }

        // --- Final Submission ---
        // function submitForm(event) {
        //     // event.preventDefault();
        //     const confirmCheckbox = document.getElementById('confirmCheckbox');
            
        //     if (!confirmCheckbox.checked) {
        //         showMessage("Confirmation Required", "You must check the confirmation box to submit the form.");
        //         return;
        //     }

        //     // Display success message
        //     showMessage("Submission Successful!", "The new voter registration form has been successfully submitted and saved.");

        //     // Optionally disable the submit button and reset the form/state
        //     submitButton.disabled = true;
        //     setTimeout(() => {
        //         form.reset();
        //         showStep(1);
        //         submitButton.disabled = false;
        //     }, 3000);
        // }

        // --- Initialization ---
        window.onload = function() {
            // Initial form setup
            showStep(1); 
            checkHusbandNameVisibility(); 
            
            // Set up listeners for conditional field visibility
            document.querySelectorAll('input[name="gender"]').forEach(input => {
                input.addEventListener('change', checkHusbandNameVisibility);
            });
            document.getElementById('maritalStatus').addEventListener('change', checkHusbandNameVisibility);
            
            // Initial sidebar check for large screens
            if (window.innerWidth >= 768) {
                toggleSidebar(); // Open sidebar by default on desktop
            }
        };