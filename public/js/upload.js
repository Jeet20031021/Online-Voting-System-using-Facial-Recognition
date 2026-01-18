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
       
// --- Final Submission ---
      function finalFormSub(e){
            const confirmCheckbox = document.getElementById('confirmCheckbox');
            
            if (!confirmCheckbox.checked) {
                showMessage("Confirmation Required", "You must check the confirmation box to submit the form.");
                return;
            }

            // --- Get All the Form Data ---

            // Bio Details
            var epicId = document.querySelector('#epicId').value;
            var name = document.querySelector('#name').value;
            var fname = document.querySelector('#fatherName').value;
            var mname = document.querySelector('#motherName').value;
            var email = document.querySelector('#email').value;
            var phoneNo = document.querySelector('#tel').value;
            var gen = document.getElementsByName('gender');
            for(const g of gen){
                if(g.checked){
                    var gender = g.value;
                    break;
                }
            }
            var dob = document.querySelector('#dob').value;
            var age = document.querySelector('#age').value;
            var mstatus = document.querySelector('#maritalStatus').value;
            var photo = document.getElementById('passportPhoto');
            var photoPic = photo.files[0];
            var hname = document.querySelector('#husbandName').value;
            if(!hname){
                var hname = "NO";
            }

            // Residential Details
            var state = document.querySelector('#state').value;
            var district = document.querySelector('#district').value;
            var parlament = document.querySelector('#parliamentaryAssembly').value;
            var assembly = document.querySelector('#localAssembly').value;
            var address = document.querySelector('#address').value;

            // Identity Details
            var aadharNo = document.querySelector('#aadharNo').value;
            var aadharPhoto = document.getElementById('aadharPhoto').files[0];
            var identityType = document.querySelector('#identityType').value;
            var identityProofNo = document.querySelector('#identityProofNo').value;
            var identityProofImage = document.getElementById('identityProofImage').files[0];

            var form = new FormData();
            form.append('epicid', epicId);
            form.append('name', name);
            form.append('fname', fname);
            form.append('mname', mname);
            form.append('email', email);
            form.append('phone', phoneNo);
            form.append('gender', gender);
            form.append('dob', dob);
            form.append('age', age);
            form.append('mstatus', mstatus);
            form.append('hname', hname);
            form.append('photoPic', photoPic);

            form.append('state', state);
            form.append('dist', district);
            form.append('parlament', parlament);
            form.append('assembly', assembly);
            form.append('address', address);

            form.append('aadharNo', aadharNo);
            form.append('aadharImg', aadharPhoto);
            form.append('identityType', identityType);
            form.append('identityProofNo', identityProofNo);
            form.append('identityProofImage', identityProofImage);

            var token = document.querySelector('input[name="_token"]').value;
            form.append('_token', token);


            fetch("/api/Admin/Registration Submit",{
                method: "POST",
                body: form,
                headers:{
                    "X-CSRF-TOKEN": token,
                }
            })
            .then((res)=>{
                return res.json();
            })
            .then((data)=>{
                console.log(data);
                if(data.msg === 'success'){
            // Display success message
            showMessage("Submission Successful!", "The new voter registration form has been successfully submitted and saved.");

            // Optionally disable the submit button and reset the form/state
            submitButton.disabled = true;
            setTimeout(() => {
                submitButton.disabled = false;
                window.location.href = '/Admin/New Register';
            }, 5000);
                }
                else if(data.msg === 'error'){
                    var da = Object.values(data.error);
                    showMessage("Validation Error", da[0]);
                }
            })
            .catch((er)=>{
                console.log(er);
            })
      }