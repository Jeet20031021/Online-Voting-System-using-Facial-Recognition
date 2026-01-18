<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\State;
use App\Models\District;
use App\Models\Constituency;
use App\Models\LK;
use App\Models\Voter;
use App\Models\VoteCast;
use Illuminate\Support\Facades\Validator;
use App\Rules\NameRule;
use App\Rules\PhoneRule;
use Illuminate\Support\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
// use SimpleSoftwareIO\QrCode\Facades\QrCode;
// use Barryvdh\DomPDF\Facade\Pdf;
use Closure;

class FetchController extends Controller
{
    public function fetch_state(){
        $state = State::select('State_Name')->get();
        if(!empty($state)){
            return response()->json([
                'msg' => 'fetch',
                'data' => $state,
            ]);
        }
    }

    public function fetch_assembly(Request $req){
        $data = LK::select('Constituency_Name')->where('State_Name','=', $req->state)->get();
        return response()->json([
            'data' => $data,
        ], 200);
    }

    public function fetch_dis(Request $req){
        $data = District::select('Dist_Name')->where('State_Name','=', $req->state)->get();
        return response()->json([
            'msg' => 'data',
            'data' => $data
        ],200);
    }

    public function parlamentFetch(Request $req){
        $data = Constituency::select('Constituency_Name')->where('State_Name','=',$req->state)->get();
        return response()->json([
            'data' => $data,
        ],200);
    }

    public function localAssembly(Request $req){
        $data = LK::select('Constituency_Name')->where('State_Name','=', $req->state)
        ->where('Parlament_Constituency_Name','=', $req->parlament)->get();
        return response()->json([
            'data' => $data,
        ],200);
    }

    public function formSubmit(Request $req){
        $st = $req->input('mstatus');
        $gen = $req->input('gender');

        // Validation Registration Form
        $validate = Validator::make($req->all(),[
            'epicid' => 'required|starts_with:IMW,WB,NKP,BXX',
            'name' => ['required','string','min:5',new NameRule],
            'fname' => ['required', 'string', 'min:5',new NameRule],
            'mname' => ['required', 'string', 'min:5', new NameRule],
            'gender' => ['required', 'string', 'in:Male,Female,Other'],
            'mstatus' => ['required', 'string', 'in:Single,Married'],
            'hname' => [function(String $attribute, mixed $value, Closure $fail) use ($st, $gen){
                if($st === "Married" && $gen === "Female" && $value === "NO"){
                    $fail("The ".$attribute." field is must be filled out");
                }
            }],
            'email' => ['required', 'email'],
            'phone' => ['required', function(String $attribute, mixed $value, Closure $fail){
                if(strlen($value) != 10){
                    $fail("The Phone No must be 10 digits");
                }
            }, new PhoneRule],
            'age' => 'required|integer|gte:18',
            'dob' => 'required|date',
            'photoPic' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
            'state' => ['required', 'exists:states,State_Name'],
            'dist' => ['required', 'exists:districts,Dist_Name'],
            'parlament' => ['required', 'exists:constituencys,Constituency_Name'],
            'assembly' => ['required', 'exists:legislative_constituencys,Constituency_Name'],
            'address' => ['required', 'string', function(String $attribute, mixed $value, Closure $fail){
                if(!preg_match('/^[a-zA-z0-9, ]+$/', $value)){
                    $fail('The Address Contains Invalid Character');
                }
            }],
            'aadharNo' => ['required', /*'unique:voters,Aadhar_No',*/ function(String $attribute, mixed $value, Closure $fail){
                if(strlen($value) != 12){
                    $fail('The Aadhar No must be 12 digits');
                }
                else if(!preg_match('/^[0-9]+$/', $value)){
                    $fail('The Aadhar No must be digits(0-9)');
                }
            }],
            'aadharImg' => ['required', 'image', 'max:1024'],
            'identityType' => ['required', 'in:Passport,Ration Card,Admit Card,PAN Card,Eletric Bill,Bank Account,Driving Licence'],
            'identityProofNo' => ['required', 'string'],
            'identityProofImage' => ['required', 'image', 'max:1024']
           
        ]); 

        // Validation Fails
        if($validate->stopOnFirstFailure()->fails()){
            return response()->json([
                'msg' => 'error',
                'error' => $validate->errors(),
            ], 422);
        }
        else{

            // Image Upload
            $photoPath = $req->file('photoPic')->storeAs('images/Photo', $req->input('epicid')."_".$req->input('age')."_".$req->input('gender')."_".time().".".$req->file('photoPic')->getClientOriginalExtension(),'public');
            $aadharPath = $req->file('aadharImg')->storeAs('images/Aadhar', $req->input('aadharNo')."_".time().".".$req->file('aadharImg')->getClientOriginalExtension(), 'public');
            $identityPath = $req->file('identityProofImage')->store('images/IdentityProof', 'public');

            
            // Database Insertion
            $data = Voter::Create([
                'Name' => $req->input('name'),
                'Epic_Id' => $req->input('epicid'),
                'Gender' => $req->input('gender'),
                'Father_Name' => $req->input('fname'),
                'Mother_Name' => $req->input('mname'),
                'Husband_Name' => $req->input('hname'),
                'email' => $req->input('email'),
                'Phone_No' => $req->input('phone'),
                'Aadhar_No' => $req->input('aadharNo'),
                'Aadhar_image' => $aadharPath,
                'State' => $req->input('state'),
                'District' => $req->input('dist'),
                'Constituency_Local' => $req->input('assembly'),
                'Constituency_Parlament' => $req->input('parlament'),
                'Photo' => $photoPath,
                'DOB' => $req->input('dob'),
                'Age' => $req->input('age'),
                'Identity_Card' => $req->input('identityType'),
                'Card_No' => $req->input('identityProofNo'),
                'Identity_image' => $identityPath,
                'Martial Status' => $req->input('mstatus'),
                'Current_Status' => 'No elections scheduled currently'
            ]);

            // Vote Cast Table
            VoteCast::Create([
                'Epic_Id' => $req->input('epicid'),
            ]);

            if($data){
                return response()->json([
                'msg' => 'success',
            ]);
            }
            else{
            return response()->json([
                'msg' => 'error_msg',
                'error' => [
                    'data' => 'Database Error',
                ],
            ]);
            }
        }
    }

    public function search(Request $req){
        if($req->input('searchType') === 'type1'){
            $data = Voter::where('Epic_Id', '=', $req->input('epic'))->where('State', '=', $req->input('state'))->first();
            if($data){
                return response()->json([
                    'msg' => 'Success',
                    'id' => $data->id,
                ]);
            }
            else{
                return response()->json([
                    'msg' => 'Error',
                ]);
            }
        }
        else if($req->input('searchType') === 'type2'){
            $data = Voter::where('State','=', $req->input('state'))->where('email','=', $req->input('email'))->first();
            if($data){
                if($data->State === $req->input('state') && $data->Name === Str::upper($req->input('name')) && $data->DOB === $req->input('dob') && $data->Father_Name === Str::upper($req->input('fname'))){
                return response()->json([
                    'msg' => 'Success',
                    'id' => $data->id,
                ]);
                }
                else{
                return response()->json([
                    'msg' => 'Error Type',
                ]);
                }
            }
            else{
                return response()->json([
                    'msg' => 'Error',
                ]);
            }
        }
    }

    public function details(string $id){
        $data = Voter::where('id', '=', $id)->first();
        return view('details',['name'=>$data->Name,'tel'=>$data->Phone_No, 'epic'=>$data->Epic_Id,'fname'=>$data->Father_Name,'gender'=>$data->Gender,'dob'=>$data->DOB,'age'=>$data->Age,'parla'=>$data->Constituency_Parlament,'local'=>$data->Constituency_Local,'state'=>$data->State,'dist'=>$data->District,'current'=>$data->Current_Status]);
    }

    // public function down(){
    //     $data = Voter::where('id','=',1)->first();
    //     $name = preg_replace('/\s+/', '', $data->Name);
    //     $uP = substr($name, 0, 4).substr($data->DOB, 0, 4);
    //     $qr = QrCode::size(200)->generate($data->Name);
    //     $value = ['name' => $data->Name, 'epic' => $data->Epic_Id, 'photo' => 'storage/'.$data->Photo, 'fname' => $data->Father_Name, 'gen' => $data->Gender, 'qr' => $qr];
    //     $pdf = Pdf::loadview('pdf.download', compact('value'));
    //     $pdf->setPaper('A4','portrait');
    //     $pdf->setWarnings(false);
    //     $pdf->setEncryption($uP, '1234', ['copy'=>true, 'modify'=>false, 'print'=>true]);
    //     return $pdf->download();
    // }
}
