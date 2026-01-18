        // --- Firebase Imports ---
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, doc, setDoc, getDoc, collection, setLogLevel } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

        // --- Global Variables & Constants ---
        const STEP_COUNT = 4;
        let currentStep = 1;
        let formState = {};

        // Canvas provided globals
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
        const firebaseConfig = JSON.parse(typeof __firebase_config !== 'undefined' ? __firebase_config : '{}');
        const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : undefined;

        let app;
        let db;
        let auth;
        let userId = null;
        let isAuthReady = false;

        
        /**
         * Toggles the sidebar visibility and pushes the main content.
         */
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            sidebar.classList.toggle('open');
            mainContent.classList.toggle('pushed');
        }
        window.toggleSidebar = toggleSidebar; // Make it globally accessible for the onclick event

        // --- DOM Elements ---
        const segments = Array.from({ length: STEP_COUNT }, (_, i) => document.getElementById(`step-${i + 1}`));
        const progressBar = document.getElementById('progress-bar');
        const stepInfo = document.getElementById('step-info');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const submitBtn = document.getElementById('submit-btn');
        const saveBtn = document.getElementById('save-btn');
        const statusMessage = document.getElementById('status-message');
        const successModal = document.getElementById('success-modal');
        const userIdDisplay = document.getElementById('user-id-display');

        // Apply shared Tailwind styles for inputs and buttons
        document.querySelectorAll('.form-input').forEach(el => {
            el.classList.add('p-3', 'border', 'border-gray-300', 'rounded-lg', 'focus:ring-2', 'focus:ring-indigo-500', 'focus:border-indigo-500', 'outline-none', 'w-full', 'transition');
        });
        document.querySelectorAll('.nav-btn').forEach(el => {
            el.classList.add('px-6', 'py-3', 'font-semibold', 'rounded-full', 'shadow-md', 'transition', 'duration-200', 'disabled:opacity-50', 'disabled:cursor-not-allowed');
        });

        // --- Utility Functions ---

        /**
         * Simulates exponential backoff for retrying API calls.
         * @param {function} fn - The function to retry.
         * @param {number} maxRetries - Maximum number of retries.
         */
        const withBackoff = async (fn, maxRetries = 5) => {
            for (let i = 0; i < maxRetries; i++) {
                try {
                    return await fn();
                } catch (error) {
                    if (i === maxRetries - 1) throw error;
                    const delay = Math.pow(2, i) * 1000;
                    await new Promise(resolve => setTimeout(resolve, delay));
                }
            }
        };

        // --- Firebase Logic ---

        const initializeFirebase = async () => {
            try {
                if (Object.keys(firebaseConfig).length === 0) {
                    console.error("Firebase config is empty. Cannot initialize Firestore.");
                    // Still proceed with auth and form visibility even without config
                    userId = crypto.randomUUID(); 
                    userIdDisplay.textContent = `User ID: ${userId} (No DB)`;
                    isAuthReady = true;
                    // We can't load data, but the form is visible thanks to showStep(1) below.
                    showMessage("Fill Out the above form, and Save Progress.", 'warning');
                    return;
                }
                setLogLevel('debug');
                app = initializeApp(firebaseConfig);
                db = getFirestore(app);
                auth = getAuth(app);
                
                // 1. Authenticate
                if (initialAuthToken) {
                    await signInWithCustomToken(auth, initialAuthToken);
                } else {
                    await signInAnonymously(auth);
                }

                // 2. Auth State Change Listener
                onAuthStateChanged(auth, (user) => {
                    if (user) {
                        // userId = user.uid;
                        // userIdDisplay.textContent = `User ID: ${userId}`;
                        isAuthReady = true;
                        loadFormData();
                    } else {
                        // This block should ideally not be reached after signIn.
                        console.log("User signed out or authentication failed.");
                        userId = crypto.randomUUID(); // Fallback to a random ID
                        userIdDisplay.textContent = `User ID: ${userId} (Anon)`;
                        isAuthReady = true;
                        loadFormData();
                    }
                });
            } catch (error) {
                console.error("Firebase initialization failed:", error);
                showMessage(`Error initializing application: ${error.message}`, 'error');
            }
        };

        const getDocRef = (docId = 'progress') => {
            if (!db || !userId) return null;
            // Private data path: /artifacts/{appId}/users/{userId}/form_progress/{docId}
            return doc(db, 'artifacts', appId, 'users', userId, 'form_progress', docId);
        };

        const saveFormData = async (docId = 'progress') => {
            if (!isAuthReady || !db || !userId) {
                console.warn("Auth not ready or DB not initialized. Cannot save.");
                showMessage("Cannot save: Database not connected or user ID missing.", 'error');
                return;
            }
            
            // 1. Collect all current form data
            collectFormData();
            
            const docRef = getDocRef(docId);
            const saveTextSpan = document.getElementById('save-text');
            const originalText = saveTextSpan.textContent;
            
            try {
                saveTextSpan.textContent = 'Saving...';
                
                await withBackoff(() => setDoc(docRef, {
                    data: formState,
                    lastSaved: new Date().toISOString(),
                    currentStep: currentStep
                }, { merge: true }));

                if (docId === 'progress') {
                    showMessage("Progress saved successfully to the cloud!", 'success');
                }
            } catch (error) {
                console.error("Error saving form data to Firestore:", error);
                showMessage(`Error saving: ${error.message}`, 'error');
                throw error; // Rethrow for handleSubmit to catch
            } finally {
                saveTextSpan.textContent = originalText;
            }
        };

        const loadFormData = async (docId = 'progress') => {
            if (!isAuthReady || !db || !userId) {
                console.warn("Auth not ready or DB not initialized. Cannot load.");
                return;
            }
            
            const docRef = getDocRef(docId);
            try {
                const docSnap = await withBackoff(() => getDoc(docRef));

                if (docSnap.exists()) {
                    const loadedData = docSnap.data();
                    formState = loadedData.data || {};
                    currentStep = loadedData.currentStep || 1;
                    
                    applyFormData(formState);
                    showStep(currentStep);
                    showMessage(`Loaded saved progress (Last saved: ${new Date(loadedData.lastSaved).toLocaleTimeString()})`, 'info');
                } else {
                    console.log("No saved data found. Starting new form.");
                    // If no data is found, keep the step at 1 (already set by immediate call)
                }
            } catch (error) {
                console.error("Error loading form data from Firestore:", error);
                showMessage(`Error loading progress: ${error.message}`, 'error');
            }
            // Ensure step is shown even after error, in case loadFormData was called without an initial showStep
            showStep(currentStep); 
        };

        // --- Form Management Functions ---

        const collectFormData = () => {
            document.querySelectorAll('.form-input').forEach(input => {
                const id = input.id;
                if (input.type === 'checkbox') {
                    formState[id] = input.checked;
                } else {
                    formState[id] = input.value;
                }
            });
        };

        const applyFormData = (data) => {
            Object.keys(data).forEach(id => {
                const input = document.getElementById(id);
                if (input) {
                    if (input.type === 'checkbox') {
                        input.checked = data[id];
                    } else {
                        input.value = data[id];
                    }
                }
            });
        };

        // NOTE: Form validation logic has been removed as per user request.
        // The form will now advance regardless of whether fields are filled.

        const updateReviewSummary = () => {
            const reviewSummary = document.getElementById('review-summary');
            collectFormData(); // Ensure state is up to date

            const contactName = formState['s1-input-1'] || 'N/A';
            const projectName = formState['s2-input-1'] || 'N/A';
            const techStack = formState['s3-input-1'] || 'N/A';
            const description = formState['s2-input-3'] ? formState['s2-input-3'].substring(0, 50) + '...' : 'N/A';

            reviewSummary.innerHTML = `
                <ul class="list-disc list-inside space-y-1 text-sm">
                    <li><strong>Contact:</strong> ${contactName}</li>
                    <li><strong>Project:</strong> ${projectName} (${techStack})</li>
                    <li><strong>Scope:</strong> ${description}</li>
                    <li><strong>Confirmation:</strong> ${formState['s4-input-1'] ? 'Yes' : 'No'}</li>
                </ul>
            `;
        };
        
        const showStep = (step) => {
            // Hide all segments
            segments.forEach(segment => segment.style.display = 'none');
            
            // Show the current segment
            const currentSegment = document.getElementById(`step-${step}`);
            if (currentSegment) {
                currentSegment.style.display = 'block';
            }

            // Update UI
            const percentage = (step / STEP_COUNT) * 100;
            progressBar.style.width = `${percentage}%`;
            
            const stepTitles = [
                "Bio Details", 
                "Residential Details", 
                "Identity Details", 
                "View Your Details"
            ];
            stepInfo.textContent = `Step ${step} of ${STEP_COUNT}: ${stepTitles[step - 1]}`;

            // Update Navigation Buttons
            prevBtn.disabled = step === 1;
            nextBtn.classList.toggle('hidden', step === STEP_COUNT);
            submitBtn.classList.toggle('hidden', step !== STEP_COUNT);
            
            // Special handling for Step 4
            if (step === STEP_COUNT) {
                updateReviewSummary();
            }



            // Clear status message on step change
            showMessage('', 'clear');
        };

        const nextStep = () => {
            // Validation removed. Proceed immediately.
            collectFormData();
            currentStep++;
            if (currentStep > STEP_COUNT) {
                currentStep = STEP_COUNT; // Prevent overflow
            }
            showStep(currentStep);
        };

        const prevStep = () => {
            collectFormData(); // Save current step data before moving back
            currentStep--;
            if (currentStep < 1) {
                currentStep = 1; // Prevent underflow
            }
            showStep(currentStep);
        };

        const handleSubmit = async () => {
            // General form validation is removed. We only check the crucial final confirmation box.

            // Ensure the required checkbox is checked for submission
            if (!document.getElementById('s4-input-1').checked) {
                showMessage("You must confirm all details are accurate to submit.", 'warning');
                return;
            }

            showMessage("Submitting form...", 'info');
            
            // 1. Final Data Collection
            collectFormData();

            // 2. Final Save to Firestore (using a different docId for final submission)
            try {
                // Submission document is created
                await saveFormData('submission');
                showMessage("Form submitted and final data saved!", 'success');
                submitBtn.disabled = true; // Prevent multiple submissions
                successModal.classList.remove('hidden');
            } catch (error) {
                // Error handled and messaged inside saveFormData
            }
        };

        /**
         * Displays a temporary message in the status message box.
         * @param {string} message - The message content.
         * @param {'success'|'error'|'warning'|'info'|'clear'} type - The message type.
         */
        const showMessage = (message, type) => {
            statusMessage.textContent = message;
            statusMessage.classList.remove('hidden', 'bg-red-100', 'text-red-800', 'bg-green-100', 'text-green-800', 'bg-yellow-100', 'text-yellow-800', 'bg-blue-100', 'text-blue-800');
            
            switch (type) {
                case 'success':
                    statusMessage.classList.add('bg-green-100', 'text-green-800');
                    break;
                case 'error':
                    statusMessage.classList.add('bg-red-100', 'text-red-800');
                    break;
                case 'warning':
                    statusMessage.classList.add('bg-yellow-100', 'text-yellow-800');
                    break;
                case 'info':
                    statusMessage.classList.add('bg-blue-100', 'text-blue-800');
                    break;
                case 'clear':
                    statusMessage.classList.add('hidden');
                    break;
            }
            
            if (type !== 'clear') {
                statusMessage.classList.remove('hidden');
            }
        };

        // --- Event Listeners ---
        nextBtn.addEventListener('click', nextStep);
        prevBtn.addEventListener('click', prevStep);
        submitBtn.addEventListener('click', handleSubmit);
        saveBtn.addEventListener('click', saveFormData);

        // --- Immediate Initialization for Visibility ---
        // Display the first step immediately to prevent a blank screen while Firebase loads.
        showStep(currentStep); 

        // --- Asynchronous Initialization (Firebase) ---
        window.onload = initializeFirebase;