<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Election;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Process\Process;
use App\Jobs\EmailJob;
use Symfony\Component\Process\Exception\ProcessFailedException;
use App\Mail\SendMail;
use App\Rules\NameRule;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Closure;
use App\Models\Party;
use App\Models\LK;

class AdminController extends Controller
{
    public function party_reg(){
        $id = Auth::guard('admin')->user();
        return view('Admin.partyReg',['email'=>$id->email]);
    }

    public function login_page(){
        return view('Admin.login');

    }
    public function dashboard(){
        $d = DB::select("SELECT COUNT(*) AS parties FROM party");
        $k = $d[0]->parties;
        $d = DB::select("SELECT COUNT(*) AS co FROM Voters");
        $v = $d[0]->co;
        $d = Election::where('Election_Type', '=', 'bye')->where('Status', '=', 'Current')->get();
        $b = count($d);
        $d = Election::where('Election_Type', '=', 'assembly')->where('Status', '=', 'Current')->get();
        $a = count($d);
        $id = Auth::guard('admin')->user();
        return view('Admin.dashboard',['email'=>$id->email, 'pc'=>$k,'vc'=>$v,'cb'=>$b,'ca'=>$a]);
    }
    
    // public function log_info(Request $req){
    //     $req->validate([
    //         'email' => 'required|email',
    //         'pass' => 'required'
    //     ]);

    //     $admin = Admin::where('email','=', $req->email)->first();
    //     if(empty($admin)){
    //         return response()->json(['msg'=>'Email does not exist'], 200);
    //     }
    //     else{
    //         if(!empty($admin) && Hash::check($req->pass, $admin->password)){
    //         $base = base_path('app/Python/OTP.py');
    //         $cmd = "python"." ".$base;
    //         exec($cmd, $output, $result);
    //         if($result === 0){
    //         $otp = $output[0];
    //         $admin->OTP = $otp;
    //         $admin->OTP_Expires = now()->addMinutes(10);
    //         $admin->save();

    //         EmailJob::dispatch($admin->email,$otp)->onQueue('admin')->delay(now()->addSeconds(5));

    //         return response()->json(['msg'=>'ok'], 200); 
    //         }
            
    //         // $otp = "";
    //         // for($i=1;$i<=6;$i++){
    //         //     $otp = $otp . strval(floor(lcg_value()*10));
    //         // }
    //     }
    //     else{
    //         return response()->json(['msg' => 'Password is Incorrect'], 200);
    //     }
    //     }
    // }

    // public function otp_verify(Request $req){
    //     $data = Admin::where('email', '=', $req->email)->first();
    //     if(empty($data)){
    //         return response()->json(['msg' => 'Email does not exists'], 200);
    //     }
    //     else if($req->otp != $data->OTP){
    //         return response()->json(['msg' => 'Invalid OTP']);
    //     }
    //     else if(now()->gt($data->OTP_Expires)){
    //         return response()->json([
    //             'msg' => 'OTP Expires',
    //         ]);
    //     }
    //     else if($req->otp == $data->OTP && now()->lt($data->OTP_Expires)){
    //         //Set OTP to NULL
    //         $data->OTP = null;
    //         $data->OTP_Expires = null;
    //         $data->save();

    //         //Send Response
    //         return response()->json([
    //             'msg' => 'success',
    //             'token' => $token,
    //             'user' => $user,
    //         ]);
    //   }

    // }

    // public function submit(Request $req){
    //     $admin = Admin::where('email','=', $req->email)->first();
    //     if(!empty($admin)){
    //         $req->validate([
    //         'pass' => 'required',
    //         'otp' => ['required', function(String $attribute, mixed $value, Closure $fail) use ($admin){
    //             if($value != $admin->OTP || now()->gt($admin->OTP_Expires)){
    //                 $fail('OTP Invalid');
    //             }
    //         }]
    //     ]);
    //         if(Auth::guard('admin')->attempt(['email' => $req->email, 'password' => $req->pass])){
    //             $admin->OTP = null;
    //             $admin->OTP_Expires = null;
    //             $admin->save();
    //             return redirect()->route('dashboard');
    //         }
    //         else{
    //             return redirect()->route('login');
    //         }
    //     }
    //     else{
    //         return redirect()->route('login');
    //     }
    // }

    public function newSubmit(Request $req){
        $admin = Admin::where('email','=', $req->email)->first();
        if(empty($admin)){
            return response()->json([
                'status' => 'e',
                'msg' => "Email id doesn't found",
            ], 200);
        }
        else if(!empty($admin) && Hash::check($req->pass, $admin->password)){
            $base = base_path('app/Python/OTP.py');
            $cmd = "python"." ".$base;
            exec($cmd, $output, $result);
            if($result === 0){
                $otp = $output[0];
                $admin->OTP = $otp;
                $admin->OTP_Expires = now()->addMinutes(10);
                $admin->save();

                EmailJob::dispatch($admin->email,$otp)->onQueue('admin')->delay(now()->addSeconds(5));

                return response()->json(['msg'=>'ok'], 200);
            }
        }
        else{
            return response()->json([
                'status' => 'p',
                'msg' => 'Password is Incorrect',
            ], 200);
        }
    }

    public function verfiyOTPNEW(Request $req){
        $admin = Admin::where('email','=', $req->email)->first();
        $value = $req->otp;
        if(!empty($admin)){
            if($value != $admin->OTP){
                return response()->json([
                    'status' => 'fail',
                    'msg' => 'OTP is incorrect',
                ], 200);
            }
            else if(now()->gt($admin->OTP_Expires)){
                return response()->json([
                    'status' => 'fail',
                    'msg' => 'OTP is Expired',
                ], 200);
            }
            else if($value == $admin->OTP && now()->lt($admin->OTP_Expires)){
                Auth::guard('admin')->loginUsingId($admin->id);
                return response()->json([
                    'status' => 'success',
                ], 200);
            }
        }
    }

    public function logout(){
        Auth::guard('admin')->logout();
        return redirect()->route('login');
    }

    public function new_reg(){
        $info = Auth::guard('admin')->user();
        return view('Admin.newRegister',['email'=>$info->email]);
    }

    public function sub_party(Request $req){
        $validate = Validator::make($req->all(),[
            'pname' => ['required', 'unique:party,Party_Name', 'string',function(string $attribute, mixed $value, Closure $fail){
                if(!preg_match('/^[A-Z]+$/', $value)){
                    $fail("Please Enter correct Party Name(Block Letter)");
                }
            }],
            'email' => ['required', 'email'],
            'preName' => ['required', function(string $attribute, mixed $value, Closure $fail){
                if(!preg_match('/^[a-zA-z0-9, ]+$/', $value)){
                    $fail('The Address Contains Invalid Character');
                }
            }],
            'img_symbol' => ['required', 'file', 'mimes:jpeg,jpg,png','max:1025'],
            'address' => ['required', 'string'],
            'des' => ['required', 'string'],
        ]);

        // Validation Fails
        if($validate->stopOnFirstFailure()->fails()){
            return response()->json([
                'msg' => 'error',
                'error' => $validate->errors(),
            ], 422);
        }
        else{

            // Symbol Upload
            $img = $req->file('img_symbol')->store('images/PartySymbol', 'public');

            // Database Insertion
            Party::Create([
                "Party_Name" => $req->input('pname'),
                "Symbol" => $img,
                "Party_Presedent_Name" => $req->input('preName'),
                "Party_email_id" => $req->input('email'),
                "Description" => $req->input('des'),
                "Address" => $req->input('address'),
            ]);

            return response()->json([
                'status' => 'success',
            ]);
        }
    }

    public function sh_par(){
        $info = Auth::guard('admin')->user();
        return view('Admin.showparty', ['email'=>$info->email]);
    }

    public function get_party_data(){
        $party = Party::get();
        return response()->json([
            'msg' => 'success',
            'data' => $party
        ], 200);
    }

}

