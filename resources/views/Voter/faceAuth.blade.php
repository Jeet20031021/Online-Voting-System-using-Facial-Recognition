<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facial Authentication</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/cam.css') }}">
</head>
<body>

    <div class="container">
        <h1>Facial Authentication Portal ✨</h1>
        <p class="text-gray-500 mb-4">Please position your face within the guide below for authentication.</p>

        <div class="video-wrapper">
            <div id="loadingSpinner" class="loading-spinner"></div>
            <div id="faceGuide" class="face-guide"></div>

            <video id="webcamVideo" autoplay playsinline></video>
            <canvas id="canvas" style="display: none;"></canvas>
        </div>

        <p class="text-sm font-semibold text-gray-700">Authentication is mandatory before going to cast your vote</p>
    </div>

    <div id="customAlert" class="custom-alert-overlay">
        <div class="custom-alert-box bg-white p-8 rounded-xl shadow-2xl max-w-sm w-11/12 text-center border-t-4 border-blue-500">
            <svg xmlns="http://www.w3.org/2000/svg" id="successIcon" class="h-12 w-12 text-blue-500 mx-auto mb-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>

            <svg style="display: none;" class="mx-auto h-12 w-12 text-red-500" id="errorIcon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-2" id="cusEr">Hello! 👋</h2>
            <p class="text-gray-600 mb-6" id="showCustom">
                Please wait while our system attempts to **authenticate** your facial identity.
            </p>
            <button id="cusBtn" onclick="closeCustomAlert()" class="py-2 px-6 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75 transition duration-150 ease-in-out">
                Start Authentication Process
            </button>
        </div>
    </div>


    <script>
        // JavaScript for Webcam Access and Timed Alert (KEPT AS IS)

        const videoElement = document.getElementById('webcamVideo');
        const spinnerElement = document.getElementById('loadingSpinner');
        const faceGuideElement = document.getElementById('faceGuide');


        // Function to start the webcam
        async function startWebcam() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                videoElement.srcObject = stream;
                
                videoElement.onloadedmetadata = function() {
                    videoElement.play();
                    
                    if (spinnerElement) spinnerElement.style.display = 'none';
                    videoElement.style.opacity = '1';
                    if (faceGuideElement) faceGuideElement.style.opacity = '1'; 
                };

            } catch (err) {
                console.error("Error accessing the webcam:", err);
                if (spinnerElement) spinnerElement.style.display = 'none';
                alert("Could not access the webcam. Please ensure you have a camera and permissions are granted.");
            }
        }

        // Existing functions for alert box (KEPT AS IS)
        function showCustomAlert() {
            const alertOverlay = document.getElementById('customAlert');
            const alertBox = alertOverlay.querySelector('.custom-alert-box');

            alertOverlay.style.opacity = '1';
            alertOverlay.style.pointerEvents = 'auto';
            alertBox.classList.add('active');
        }

        function closeCustomAlert() {
            const alertOverlay = document.getElementById('customAlert');
            const alertBox = alertOverlay.querySelector('.custom-alert-box');

            alertOverlay.style.opacity = '0';
            alertOverlay.style.pointerEvents = 'none';
            alertBox.classList.remove('active');

            setTimeout(callMethod, 1200);
        }

        // Run functions when the page finishes loading
        window.onload = function() {
            startWebcam();
            setTimeout(showCustomAlert, 1000); 
        };
    </script>

    <script>
        // var videoElement = document.getElementById('webcamVideo');
        var canvas = document.querySelector('#canvas');
        var ctx = canvas.getContext('2d');

        function showErr(msg, er){
            const alertOverlay = document.getElementById('customAlert');
            const alertBox = alertOverlay.querySelector('.custom-alert-box');
            let erMsg = document.getElementById("cusEr");
            let message = document.getElementById('showCustom');
            let btn = document.getElementById('cusBtn');
            let sucIcon = document.getElementById('successIcon');
            let errIcon = document.getElementById('errorIcon');

            erMsg.innerHTML = er;
            message.innerHTML = msg;
            btn.innerHTML = "Dismiss";
            sucIcon.style.display = 'none';
            errIcon.style.display = 'block';

            alertOverlay.style.opacity = '1';
            alertOverlay.style.pointerEvents = 'auto';
            alertBox.classList.add('active');
        }

        function callMethod(){
            canvas.width = videoElement.videoWidth;
            canvas.height = videoElement.videoHeight;
            ctx.drawImage(videoElement, 0, 0);
            const base64img = canvas.toDataURL('image/jpeg');

            fetch("{{ route('compareFace') }}",{
                method: "POST",
                headers: {
                    "Content-Type" : "application/json",
                    "X-CSRF-TOKEN" : document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({'image': base64img}),
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                if(data.msg === 'success' && data.output[0] === 'match'){
                    console.log(data.output);
                    window.location.href = "{{ route('vCast') }}";
                    // showErr(data.output[0], "Authentication Success");
                }
                else{
                    showErr(data.output[0], "Authentication Failed");
                }
            })
            .catch((er)=>{
                console.log(er);
            });
        }

    </script>
</body>
</html>