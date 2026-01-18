<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Validator;
use Closure;
use App\Models\State;
use App\Models\District;
use App\Models\Constituency;
use App\Models\LK;
use App\Models\Election;
use App\Jobs\ElectionEmail;
use App\Jobs\UpdateVoter;
use App\Models\Party;
use App\Models\Candidate;

class ElectionController extends Controller
{
    public function new_Ele_Page(){
    $info = Auth::guard('admin')->user();
        return view('Admin.scheduleElection', ['email' => $info->email]);
    }

    public function eForm(Request $req){
        $status = -1;
        $state = "NO";
        $cons = "NO";
        $year = $req->ye;
        if($req->type === 'parliamentary'){
                $validate = Validator::make($req->all(), [
                'name' => ['required', 'string', function(string $attribute, mixed $value, Closure $fail){
                    if(!preg_match('/^[a-zA-Z0-9 ]+$/', $value)){
                        $fail("The Election Field Must be contains only alphabets and digits");
                    }
                },function(string $attribute, mixed $value, Closure $fail){
                    $data = Election::where('Election_Type', '=', 'parliamentary')->where('Status', '=', 'Current')->first();
                    if(!empty($data)){
                        $fail("Election Already be Schedule");
                    }
                }],
                'type' => ['required', 'in:parliamentary,assembly,bye'],
                'ye' => ['required', function(string $attribute, mixed $value, Closure $fail){
                    if(intval($value) < intval(date("Y"))){
                        $fail("The Year must be ".date("Y")." or above");
                    }
                }],
                'eDate' => ['required', 'date', function(string $attribute, mixed $value, Closure $fail) use($year){
                $eDatestr = strtotime($value);
                $datestr = strtotime(date("Y-m-d"). "+1 months");
                $dateTime = new \DateTime($value);

                    if($eDatestr < $datestr){
                        $fail("The Election date more than 1 month after from today date");
                    }
                    else if($year !== $dateTime->format('Y')){
                        $fail("Please enter Correct Election Date");
                    }
                }],
            ]);

            $status = 1;
        }
        else if($req->type === 'assembly'){
            $s = $req->input('state');
            $validate = Validator::make($req->all(), [
                'name' => ['required', 'string', function(string $attribute, mixed $value, Closure $fail){
                    if(!preg_match('/^[a-zA-Z0-9 ]+$/', $value)){
                        $fail("The Election Field Must be contains only alphabets and digits");
                    }
                }, function(string $attribute, mixed $value, Closure $fail) use($s){
                    $data = Election::where("Election_Type", '=', 'assembly')->where("State", '=', $s)->where("Status", '=', 'Current')->first();
                    if(!empty($data)){
                        $fail("Election Already be Schedule");
                    }
                }],
                'type' => ['required', 'in:parliamentary,assembly,bye'],
                'ye' => ['required', function(string $attribute, mixed $value, Closure $fail){
                    if(intval($value) < intval(date("Y"))){
                        $fail("The Year must be ".date("Y")." or above");
                    }
                }],
                'eDate' => ['required', 'date', function(string $attribute, mixed $value, Closure $fail) use($year){
                $eDatestr = strtotime($value);
                $datestr = strtotime(date("Y-m-d"). "+1 months");
                $dateTime = new \DateTime($value);

                    if($eDatestr < $datestr){
                        $fail("The Election date more than 1 month after from today date");
                    }
                    else if($year !== $dateTime->format('Y')){
                        $fail("Please enter Correct Election Date");
                    }
                }],
                'state' => ['required', 'exists:states,State_Name']
            ]);
            $status = 2;
            $state = $req->input('state');
        }
        else if($req->type === 'bye'){
            $s = $req->input('state');
            $c = $req->input('cons');
            $validate = Validator::make($req->all(), [
                'name' => ['required', 'string', function(string $attribute, mixed $value, Closure $fail){
                    if(!preg_match('/^[a-zA-Z0-9 ]+$/', $value)){
                        $fail("The Election Field Must be contains only alphabets and digits");
                    }
                }, function(string $attribute, mixed $value, Closure $fail) use($s, $c){
                    $data = Election::where("Election_Type", '=', 'bye')->where("Status", '=', 'Status')->where("State", '=', $s)->where('Constituency_Name', '=', $c)->first();
                    if(!empty($data)){
                        $fail("Election Already be Schedule");
                    }
                }],
                'type' => ['required', 'in:parliamentary,assembly,bye'],
                'ye' => ['required', function(string $attribute, mixed $value, Closure $fail){
                    if(intval($value) < intval(date("Y"))){
                        $fail("The Year must be ".date("Y")." or above");
                    }
                }],
                'eDate' => ['required', 'date', function(string $attribute, mixed $value, Closure $fail) use($year){
                $eDatestr = strtotime($value);
                $datestr = strtotime(date("Y-m-d"). "+1 months");
                $dateTime = new \DateTime($value);

                    if($eDatestr < $datestr){
                        $fail("The Election date more than 1 month after from today date");
                    }
                    else if($year !== $dateTime->format('Y')){
                        $fail("Please enter Correct Election Date");
                    }
                }],
                'state' => ['required', 'exists:states,State_Name']
            ]);

            $status = 3;
            $state = $req->input('state');
            $cons = $req->input('cons');
        }

        if($validate->stopOnFirstFailure()->fails()){
            return response()->json([
                'msg' => 'error',
                'error' => $validate->errors(),
            ], 422);
        }
        else{
            Election::Create([
                'Election_Name' => $req->input('name'),
                'Election_Type' => $req->input('type'),
                'State' => $state,
                'Constituency_Name' => $cons,
                'Election_Year' => $req->input('ye'),
                'Election_Date' => $req->input('eDate'),
                'Status' => "Current",
            ]);
            UpdateVoter::dispatch($status, $req->name, $req->eDate, $req->type, $state, $cons)
            ->onQueue('voterUpdate')->delay(now()->addSeconds(10));
            return response()->json([
                'msg' => 'success'
            ], 200);
        }
    }

    public function showCurrentElectionPage(){
        $info = Auth::guard('admin')->user();
        return view('Admin.currentElection', ['email'=>$info->email]);
    }

    public function getCE(){
        $data = Election::where('Status', '=', 'Current')->get();
        if(empty($data)){
            return response()->json([
                'msg' => 'empty',
            ], 200);
        }
        else{
            return response()->json([
                'msg' => 'success',
                'data' => $data,
            ]);
        }
    }

    public function showCandidatePage(){
        $info = Auth::guard('admin')->user();
        return view('Admin.addCandidate', ['email'=>$info->email]);
    }

    public function getEle(){
        $data = Election::select("Election_Type", "id","Election_Name")->where("Status", "=", "Current")->get();
        return response()->json([
            'msg' => 'success',
            'data' => $data
        ]);
    }

    public function getCONT(string $id){
        $data = Election::where("id", '=', intval($id))->first();
        if($data->Election_Type === 'bye'){
            return response()->json([
                'msg' => 'bye',
                'data' => $data->Constituency_Name,
            ]);
        }
        else if($data->Election_Type === 'assembly'){
            $con = LK::where('State_Name', '=', $data->State)->get();
            return response()->json([
                'msg' => 'success',
                'data' => $con,
            ]);
        }
        else if($data->Election_Type === 'parliamentary'){
            $con = Constituency::get();
            return response()->json([
                'msg' => 'success',
                'data' => $con,
            ]);
        }
    }

    public function getPA(){
        $data = Party::select("Party_Name")->get();
        return response()->json([
            'data' => $data,
        ]);
    }

    public function sCandidate(Request $req){
        $validate = Validator::make($req->all(),[
            'id' => ['required', function(String $attribute, mixed $value, Closure $fail){
                $data = Election::where('id', '=', $value)->first();
                if(empty($data)){
                    $fail("The Election is Not Schedule, Please Check");
                }
            }],
            'cname' => ['required', 'string', function(String $attribute, mixed $value, Closure $fail){
                if(!preg_match('/^[A-Za-z ]+$/',$value)){
                    $fail("The Candidate Name must contain alphabets");
                }
            }],
            'csname' => ['required', 'exists:constituencys,Constituency_Name'],
            'pname' => ['required', 'string', function(String $attribute, mixed $value, Closure $fail){
                $d = Party::where('Party_Name', '=', $value)->first();
                if(empty($d) && $value !== "INDEPENDENT"){
                    $fail('Party does not exists');
                }
            }],
            'img' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
        ]);

        if($validate->stopOnFirstFailure()->fails()){
            return response()->json([
                'msg' => 'error',
                'error' => $validate->errors(),
            ],200);
        }
        else{
            $dd = Candidate::where('Election_Id','=', $req->input('id'))
            ->where('Party_Name', '=', $req->input('pname'))
            ->where('Constituency_Name', '=', $req->input('csname'))->first();
            if(empty($dd) || $req->input('csname') === 'INDEPENDENT'){
                $path = $req->file('img')->store('images/CandidateImage','public');
                Candidate::Create([
                    'Candidate_Name' => $req->input('cname'),
                    'Party_Name' => $req->input('pname'),
                    'Constituency_Name' => $req->input('csname'),
                    'Candidate_image' => $path,
                    'Election_Id' => $req->input('id'),
                ]);

                return response()->json([
                    'msg' => 'success',
                ]);
            }
            else{
                return response()->json([
                    'msg' => 'dup',
                    'error' => 'Candidate already Uploaded',
                ]);
            }
        }
    }

    public function pastBE(){
        $info = Auth::guard('admin')->user();
        return view('Admin.pastByeElection', ['email'=>$info->email]);
    }

    public function showPastBE(){
        $data = Election::where('Status', '=', 'Past')->where('Election_Type', '=', 'bye')->get();
        return response()->json([
            'msg' => 'success',
            'data' => $data,
        ]);
    }

    public function pastAS(){
        $info = Auth::guard('admin')->user();
        return view('Admin.pastAssemblyElection', ['email'=>$info->email]);
    }

    public function showPastDATA(){
        $data = Election::where("Status", '=', 'Past')->where('Election_Type', '=', 'assembly')->get();
        return response()->json([
            'msg' => 'success',
            'data' => $data,
        ]);
    }

    public function pastPAL(){
        $info = Auth::guard('admin')->user();
        return view('Admin.pastParlimentaryElection', ['email'=>$info->email]);
    }

    public function pastPALShow(){
        $data = Election::where("Status", '=', 'Past')->where('Election_Type', '=', 'parliamentary')->get();
        return response()->json([
            'msg' => 'success',
            'data' => $data,
        ]);
    }

    public function showCandidate(){
        $info = Auth::guard('admin')->user();
        return view('Admin.showCandidate', ['email'=>$info->email]);
    }

    public function info_data(){
        $e = Election::where('Status', '=', 'Current')->get();
        return response()->json([
            'msg' => 'success',
            'election' => $e,
        ]);
    }

    public function conss_info(string $id){
        $con = Election::where('id','=', intval($id))->first();
        $party = Party::select('Party_Name')->get();
        if($con->Election_Type === 'bye'){
            return response()->json([
                'msg' => 'success',
                'type' => 'bye',
                'data' => $con->Constituency_Name,
                'party' => $party
            ], 200);
        }
        else if($con->Election_Type === 'assembly'){
            $data = LK::select("Constituency_Name")->orderBy('Constituency_Name')->where('State_Name', '=', $con->State)->get();
            return response()->json([
                'msg' => 'success',
                'type' => 'assembly',
                'data' => $data,
                'party' => $party
            ], 200);
        }
        else{
            $data = Constituency::select("Constituency_Name")->get();
            return response()->json([
                'msg' => 'success',
                'type' => 'parla',
                'data' => $data, 
                'party' => $party
            ], 200);
        }
    }

    public function showElection(string $id){
        $data = Candidate::where('Election_Id','=',intval($id))->get();
        return response()->json([
            'msg' => 'success',
            'data' => $data,
        ]);
    }

    public function showCCon(Request $req){
        $data = Candidate::where('Election_Id','=', $req->eye)->where('Constituency_Name','=', $req->con)->get();
        return response()->json([
            'msg' => 'success',
            'data' => $data,
        ]); 
    }

    public function partyCON(Request $req){
        if($req->con !== "NO"){
           $data = Candidate::where('Election_Id','=', intval($req->id))->where('Constituency_Name','=', $req->con)->where('Party_Name', '=', $req->par)->get(); 
            return response()->json([
                'msg' => 'success',
                'data' => $data,
            ]);
        }
        else{
           $data = Candidate::where('Election_Id','=', $req->id)->where('Party_Name','=', $req->par)->get();
           return response()->json([
                'msg' => 'success',
                'data' => $data,
            ]); 
        }
    }
}
