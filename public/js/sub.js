
function load_state(){
                fetch("/api/Admin/State",{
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

function load_const(){
    if(document.querySelector('#electionType').value === 'bye'){
        let st = document.querySelector('#state').value;
        fetch("/api/Admin/Parlament",{
            method: "POST",
            body: JSON.stringify({'state':st}),
            headers:{
                "Content-Type" : "application/json",
            }
        })
        .then((res)=>{
            return res.json();
        })
        .then((data)=>{
                var parla = document.querySelector('#constituency');
                var op = `<option selected disabled>Select Constituency</option>`;
                for(i=0;i<data.data.length;i++){
                    op = op + `<option value="${data.data[i].Constituency_Name}">${data.data[i].Constituency_Name}</option>`;
                }
                parla.innerHTML = op;
        })
        .catch((er)=>{
            console.log(er);
        })
    }
}
load_state();

function submitForm(form){
    form.append('_token', document.querySelector('input[name="_token"]').value);
    fetch('/api/Admin/Submit Election Form', {
        method: "POST",
        body: form,
        headers:{
            "X-CSRF-TOKEN":document.querySelector('input[name="_token"]').value,
        }
    })
    .then((res)=>{
        return res.json();
    })
    .then((data)=>{
        if(data.msg === 'success'){
            showMessage('Success', "Successful Schedule the Election");
            setTimeout(()=>{
                window.location.href = '/Admin/New Election';
            }, 2000)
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

document.querySelector('#electionForm').addEventListener('submit', (e)=>{
    e.preventDefault();

    var form = new FormData();
    var eType = document.querySelector('#electionType').value;
    if(eType === 'parliamentary'){
        var name = document.querySelector('#electionName').value;
        var type = eType;
        var ye = document.querySelector('#electionYear').value;
        var eDate = document.querySelector('#electionDate').value;

        if(name === '' || type === '' || ye === '' || eDate === ''){
            showMessage("Form Submission Error", "Please Fill out the Election Form Properly");
        }
        else{
            form.append('name', name);
            form.append('type', type);
            form.append('ye', ye);
            form.append('eDate', eDate);
            submitForm(form);
        }
    }
    else if(eType === 'assembly'){
        var name = document.querySelector('#electionName').value;
        var type = eType;
        var ye = document.querySelector('#electionYear').value;
        var eDate = document.querySelector('#electionDate').value;
        var state = document.querySelector('#state').value;

        if(name === '' || type === '' || ye === '' || eDate === '' || state === ''){
            showMessage("Form Submission Error", "Please Fill out the Election Form Properly");
        }
        else{
            form.append('name', name);
            form.append('type', type);
            form.append('ye', ye);
            form.append('eDate', eDate);
            form.append('state', state);
            submitForm(form);
        }
    }
    else if(eType === 'bye'){
        var name = document.querySelector('#electionName').value;
        var type = eType;
        var ye = document.querySelector('#electionYear').value;
        var eDate = document.querySelector('#electionDate').value;
        var state = document.querySelector('#state').value;
        var cons = document.querySelector('#constituency').value;

        if(name === '' || type === '' || ye === '' || eDate === '' || state === '' || cons === ''){
            showMessage("Form Submission Error", "Please Fill out the Election Form Properly");
        }
        else{
            form.append('name', name);
            form.append('type', type);
            form.append('ye', ye);
            form.append('eDate', eDate);
            form.append('state', state);
            form.append('cons', cons);
            submitForm(form);
        }
    }
});

