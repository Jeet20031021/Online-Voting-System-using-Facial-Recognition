<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vote Casting Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Custom Tailwind config for cleaner colors and shadows
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-indigo': '#4F46E5', 
                        'selection-light': '#EEF2FF', // Very light indigo for selection highlight
                    },
                    boxShadow: {
                        '3xl': '0 35px 60px -15px rgba(0, 0, 0, 0.3)',
                    }
                }
            }
        }
    </script>
    <style>
        /* Base styles for the modal, hidden by default */
        .modal-overlay {
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        /* Styles to show the modal */
        .modal-overlay.open {
            visibility: visible;
            opacity: 1;
        }

        /* Animation for the modal content */
        .modal-content {
            transform: scale(0.95);
            transition: transform 0.3s ease-in-out;
        }

        .modal-overlay.open .modal-content {
            transform: scale(1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 to-blue-100 min-h-screen p-4 md:p-10 flex flex-col items-center">

    <div id="timerContainer" class="bg-red-500 text-white px-5 py-2 rounded-full shadow-lg mb-8 transition-all duration-300 ease-in-out transform scale-100">
        <div id="timer" class="text-xl font-extrabold animate-pulse">
            ⏱️ Time Remaining: 20s
        </div>
    </div>

    <div class="bg-white shadow-2xl rounded-2xl p-6 w-full max-w-5xl border border-indigo-200 transition duration-500">
        <h2 class="text-3xl font-extrabold text-primary-indigo mb-6 text-center">Vote Casting Panel ✨</h2>

        <div class="overflow-x-auto">
            <table id="selectionTable" class="w-full text-center border-collapse">
                <thead class="bg-primary-indigo text-white shadow-md sticky top-0">
                    <tr>
                        <th class="py-3 px-4 rounded-tl-xl">S/N. No</th>
                        <th class="py-3 px-4">Image</th>
                        <th class="py-3 px-4 text-left">Candidate Name</th>
                        <th class="py-3 px-4 text-left hidden sm:table-cell">Party Name</th>
                        <th class="py-3 px-4 rounded-tr-xl">Select</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-indigo-100">
                    @foreach ($data as $item)
                        <tr class="data-row hover:bg-selection-light transition duration-150 ease-in-out" data-sr="{{ $item['sr'] }}" data-name="{{ $item['con'] }}" data-party="{{ $item['party'] }}">
                            <td class="py-3 font-semibold text-gray-700">
                                {{ $item['sr'] }}
                            </td>
                            <td class="py-3 font-semibold text-gray-700">
                                <img src="{{ asset($item['img']) }}" alt="{{ $item['party'] }}" class="w-30 
                h-20 
                object-cover 
                object-center 
                transition-transform 
                duration-700 
                ease-in-out
                
                group-hover:scale-105 
                group-hover:brightness-75">
                            </td>
                            <td class="py-3 font-semibold text-gray-700">
                                {{ $item['con'] }}
                            </td>
                            <td class="py-3 font-semibold text-gray-700">
                                {{ $item['party'] }}
                            </td>
                            <td class="py-3">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="candidate" value="{{ $item['party'] }}" class="w-5 h-5 text-primary-indigo border-gray-300 focus:ring-primary-indigo checked:bg-primary-indigo radio-input">
                            </label>
                            </td>
                        </tr>
                    @endforeach
                    <tr class="data-row hover:bg-selection-light transition duration-150 ease-in-out" data-sr="NOTA" data-name="NOTA" data-party="NOTA">
                            <td class="py-3 font-semibold text-gray-700">
                                {{ $item['sr'] + 1 }}
                            </td>
                            <td class="py-3 font-semibold text-gray-700">
                                <img src="{{ asset('images/nota.png') }}" alt="NOTA" class="w-30 
                h-20 
                object-cover 
                object-center 
                transition-transform 
                duration-700 
                ease-in-out
                
                group-hover:scale-105 
                group-hover:brightness-75">
                            </td>
                            <td class="py-3 font-semibold text-gray-700">
                                NOTA
                            </td>
                            <td class="py-3 font-semibold text-gray-700">
                                NOTA
                            </td>
                            <td class="py-3">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="candidate" value="NOTA" class="w-5 h-5 text-primary-indigo border-gray-300 focus:ring-primary-indigo checked:bg-primary-indigo radio-input">
                            </label>
                            </td>
                        </tr>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-8">
            <button id="submitBtn" disabled class="px-8 py-3 bg-gray-400 text-white rounded-full text-lg font-bold shadow-lg transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed transform hover:scale-105">
                Confirm
            </button>
        </div>
    </div>

    <div id="submissionModal" class="modal-overlay fixed inset-0 bg-gray-900 bg-opacity-70 z-50 flex items-center justify-center">
        <div class="modal-content bg-white p-8 rounded-xl shadow-3xl max-w-md w-full border-t-8 border-green-500 text-center">
            
            <svg class="mx-auto h-16 w-16 text-green-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            
            <h3 class="text-3xl font-extrabold text-gray-800 mt-4">Successful!</h3>
            <p class="text-gray-500 mt-2">Your vote casting was successful.</p>

            <div class="mt-6 p-4 bg-green-50 rounded-lg text-left border border-green-200">
                <p class="text-sm text-gray-700 font-semibold mb-2">Details:</p>
                <div class="space-y-1 text-sm">
                    <p>Candidate: <span id="modalCandidateName" class="font-bold text-green-700"></span></p>
                    <p>Serial No: <span id="modalSrNo" class="font-bold text-gray-800"></span></p>
                    <p>Party: <span id="modalParty" class="font-bold text-gray-800"></span></p>
                </div>
            </div>

            <button id="modalCloseBtn" class="mt-6 w-full py-3 bg-green-500 text-white font-bold rounded-lg hover:bg-green-600 transition duration-200 shadow-md">
                Close
            </button>
        </div>
    </div>
    <script>
        const timerDisplay = document.getElementById("timer");
        const timerContainer = document.getElementById("timerContainer");
        const radios = document.querySelectorAll(".radio-input");
        const dataRows = document.querySelectorAll(".data-row");
        const submitBtn = document.getElementById("submitBtn");
        
        // Modal Elements
        const submissionModal = document.getElementById("submissionModal");
        const modalCloseBtn = document.getElementById("modalCloseBtn");
        const modalCandidateName = document.getElementById("modalCandidateName");
        const modalSrNo = document.getElementById("modalSrNo");
        const modalTimeTaken = document.getElementById("modalTimeTaken");
        
        let timeLeft = 20;
        let countdown; 

        /**
         * Function to manage the timer countdown
         */
        function startTimer() {
             countdown = setInterval(() => {
                timeLeft--;
                timerDisplay.textContent = `⏱️ Time Remaining: ${timeLeft}s`;

                // Visual feedback for low time
                if (timeLeft <= 5 && timeLeft > 0) {
                    timerContainer.classList.remove("bg-red-500");
                    timerContainer.classList.add("bg-orange-500", "scale-105");
                }
                
                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    timerDisplay.textContent = "❌ Time's Up! Selection Closed.";
                    timerContainer.classList.remove("bg-orange-500", "animate-pulse", "scale-105");
                    timerContainer.classList.add("bg-gray-500");
                    radios.forEach(radio => radio.disabled = true);
                    submitBtn.disabled = true;
                    submitBtn.textContent = "Submission Closed";
                    submitBtn.classList.remove("bg-indigo-600", "hover:bg-indigo-700");
                    fetch('{{ route("failVote") }}',{
                        method:"GET",
                        headers:{
                            "Content-Type" : "application/json",
                        }
                    })
                    .then((response)=>{
                        return response.json();
                    })
                    .then((data)=>{
                        if(data.msg === 'success'){
                            window.location.href = "{{ route('log_voter') }}";
                        }
                    })
                    .catch((er)=>{
                        console.log(er);
                    })
                }
            }, 1000);
        }
        
        /**
         * Event listener for radio button changes (Row Highlighting & Button Enable)
         */
        radios.forEach(radio => {
            radio.addEventListener("change", (e) => {
                // Highlight the selected row
                dataRows.forEach(row => row.classList.remove("bg-selection-light", "shadow-inner", "border-l-4", "border-primary-indigo"));
                const selectedRow = e.target.closest('.data-row');
                if (selectedRow) {
                    selectedRow.classList.add("bg-selection-light", "shadow-inner", "border-l-4", "border-primary-indigo");
                }
                
                // Enable the button
                if (timeLeft > 0) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove("bg-gray-400");
                    submitBtn.classList.add("bg-primary-indigo", "hover:bg-indigo-700");
                    submitBtn.textContent = "Confirm";
                }
            });
        });

        /**
         * Event listener for the submit button (Stops timer and shows modal)
         */
        submitBtn.addEventListener("click", () => {
            if (submitBtn.disabled) return;
            
            const selectedRadio = document.querySelector('input[name="candidate"]:checked');
            if (!selectedRadio) return; 

            // 1. Stop the timer and update UI
            clearInterval(countdown);
            const timeTaken = 15 - timeLeft;
            timeLeft = 0; // Finalize time for display logic
            timerDisplay.textContent = "✅ Done!";
            timerContainer.classList.remove("bg-red-500", "bg-orange-500", "animate-pulse", "scale-105");
            timerContainer.classList.add("bg-green-600");

            // 2. Lock the button
            submitBtn.disabled = true;
            submitBtn.textContent = "Vote Cast!";
            submitBtn.classList.remove("bg-primary-indigo", "hover:bg-indigo-700");
            submitBtn.classList.add("bg-green-600", "shadow-none");
            
            // 3. Get selection details
            const selectedRow = selectedRadio.closest('.data-row');
            const name = selectedRow.dataset.name;
            const srNo = selectedRow.dataset.sr;
            const party = selectedRow.dataset.party;

            // 4. Populate modal and display it
            modalCandidateName.textContent = name;
            modalSrNo.textContent = srNo;
            modalParty.textContent = party;
            // modalTimeTaken.textContent = `${timeTaken} seconds`;

            submissionModal.classList.add('open');
            
            // Optional: Disable further table interaction
            radios.forEach(radio => radio.disabled = true);

            var form = new FormData();
            form.append('vote', party);
            fetch('{{ route("doneVote") }}',{
                method: "POST",
                body: form,
                headers:{
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                if(data.msg === 'success'){
                    setTimeout(()=>{
                        window.location.href = '{{ route("log_voter") }}';
                    }, 300)
                }
            })
            .catch((er)=>{
                console.log(er);
            })
        });

        /**
         * Event listener for the modal close button
         */
        modalCloseBtn.addEventListener('click', () => {
            submissionModal.classList.remove('open');
        });

        // Start the timer when the page loads
        document.addEventListener('DOMContentLoaded', startTimer);

        window.document.addEventListener('pagehide',(e)=>{
            fetch("{{ route('failVote') }}",{
                method:"GET",
                headers:{
                    "Content-Type" : "application/json",          
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                if(data.msg === 'success'){
                    window.location.href = "{{ route('log_voter') }}";
                }
            })
            .catch((error)=>{
                console.log(error);
            })
        });
    </script>
</body>
</html>

