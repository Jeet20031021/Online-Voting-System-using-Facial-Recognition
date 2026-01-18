<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voter;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use App\Jobs\VoterEmailJob;
use App\Mail\SendMail;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidate;
use App\Models\Party;
use App\Models\VoteCast;
use App\Models\Election;
use App\Models\Constituency;
use Illuminate\Support\Facades\DB;
use App\Jobs\VoteCastingAfter;
use App\Jobs\FailedVote;

class VoterController extends Controller
{
    public function login_page(){
        return view('Voter.login');
    }

    public function dash(){
        $data = Auth::guard('voter')->user();
        if(empty($data->Voting_Date)){
            return view('Voter.dashboard',['name'=>$data->Name,'photo'=>'storage/'.$data->Photo,
            'email'=>$data->email, 'coun'=>$data->Vote_Count, 'Candidate'=>0, 'status'=>"Deactive"]);
        }
        else{
            $candidate = DB::table('elections as E')
            ->select('E.id', 'E.status', 'C.Constituency_Name', 'C.Election_Id', 'C.Candidate_Name')
            ->join('candidates as C', 'E.id', '=', 'C.Election_Id')
            ->where('E.status', 'Current')
            ->where('C.Constituency_Name', $data->Constituency_Parlament)
            ->get();
            $value = count($candidate);
            return view('Voter.dashboard',['name'=>$data->Name,'photo'=>'storage/'.$data->Photo,
            'email'=>$data->email,'edate'=>$data->Voting_Date, 'coun'=>$data->Vote_Count, 'Candidate'=>$value, 'status'=>"Active"]);
        }
        
    }

    // public function log_cred(Request $req){
    //     $data = Voter::where('Epic_Id','=', $req->epic)->where('DOB','=', $req->dob)->first();
    //     if(empty($data)){
    //         return response()->json([
    //             'status' => 'false',
    //             'msg' => "Voter doesn't found"
    //         ]);
    //     }
    //     else{
    //         $base = base_path('app/Python/OTP.py');
    //         $cmd = "python " . $base;
    //         exec($cmd, $output, $result);
    //         if($result === 0){
    //             $otp = $output[0];
    //         $data->OTP = $otp;
    //         $data->OTP_Expires_at = now()->addMinutes(10);
    //         $data->save();

    //         VoterEmailJob::dispatch($data->email, $otp)->onQueue('voter')->delay(now()->addSeconds(8));
    //         return response()->json([
    //             'status' => 'true',
    //             'msg' => $otp,
    //         ]);
    //         }
    //     }
    // }

    // public function verify_OTP(Request $req){
    //     $data = Voter::where('Epic_Id','=', $req->epic)->where('DOB','=', $req->dob)->first();
    //     if(empty($data)){
    //         return response()->json([
    //             'status' => 'failed',
    //             'msg' => 'Invalid Credentials',
    //         ], 401);
    //     }
    //     else{
    //         if($req->otp != $data->OTP){
    //             return response()->json([
    //                 'status' => 'failed',
    //                 'msg' => 'Invalid OTP',
    //             ]);
    //         }
    //         else{
    //             if(Auth::guard('voter')->loginUsingId($data->id)){
    //                 Voter::where('Epic_Id', '=', $req->epic)->Update([
    //                     'OTP' => null,
    //                     'OTP_Expires_at' => null
    //                 ]);

    //                 return response()->json([
    //                     'status' => 'success',
    //                 ]);
    //             }
    //         }
    //     }
    // }

    public function apiSubmit(Request $req){
        $data = Voter::where('Epic_Id','=', $req->epicid)->first();
        if(empty($data)){
            return response()->json([
                'status' => 'e',
                'msg' => "Voter doesn't found"
            ]);
        }
        else if($req->dob !== $data->DOB){
            return response()->json([
                'status' => 'e',
                'msg' => "Please Check your Date of Birth"
            ]);
        }
        else{
            $base = base_path('app/Python/OTP.py');
            $cmd = "python " . $base;
            exec($cmd, $output, $result);
            if($result === 0){
            $otp = $output[0];
            $data->OTP = $otp;
            $data->OTP_Expires_at = now()->addMinutes(10);
            $data->save();

            VoterEmailJob::dispatch($data->email, $otp)->onQueue('voter')->delay(now()->addSeconds(5));
            return response()->json([
                'status' => 'true',
            ]);
            }
        }
    }

    public function vOTP(Request $req){
        $data = Voter::where('Epic_Id','=', $req->epicid)->where('DOB','=', $req->dob)->first();
        if(empty($data)){
            return response()->json([
                'status' => 'failed',
                'msg' => 'Invalid Credentials',
            ], 401);
        }
        else{
            if($req->otp != $data->OTP){
                return response()->json([
                    'status' => 'failed',
                    'msg' => 'Invalid OTP',
                ]);
            }
            else{
                if(Auth::guard('voter')->loginUsingId($data->id)){
                    Voter::where('Epic_Id', '=', $req->epic)->Update([
                        'OTP' => null,
                        'OTP_Expires_at' => null
                    ]);

                    return response()->json([
                        'status' => 'success',
                    ]);
                }
            }
        }
    }

    public function voter_logout(){
        Auth::guard('voter')->logout();
        return redirect()->route('log_voter');
    }

    public function auth_page(){
        return view('Voter.faceAuth');
    }

    public function votecastingpage(){
        $user = Auth::guard('voter')->user();
        $data = DB::table('candidates as c')
        ->select('c.Candidate_Name', 'c.Party_Name', 'c.Constituency_Name', 'p.Symbol')
        ->join('Party as p', 'c.Party_Name', '=', 'p.Party_Name')
        ->where('c.Constituency_Name', '=', $user->Constituency_Parlament)
        ->get();
        $m = [];
        $f=1;
        foreach($data as $d){
            $k = ['sr' => $f, 'party' => $d->Party_Name, 'img' => "/storage/".$d->Symbol, 'con' => $d->Candidate_Name];
            $f++;
            array_push($m, $k);
        }
        return view('Voter.votecastingpage')->with('data',$m);
    }

    public function doneVote(Request $req){
        $data = Auth::guard('voter')->user();
        date_default_timezone_set('Asia/Kolkata');
        VoteCast::where('Epic_Id','=',$data->Epic_Id)->update([
            "Authenticate" => "NO",
            "Vote_Attempt" => 0,
            "Vote_Cast" => "YES",
            "Vote_Cast_Date" => date("Y-m-d"),
            "Vote_Cast_Time" => date("H:i:s"),
        ]);
        Voter::where('Epic_Id', '=', $data->Epic_Id)->update([
            'Current_Status' => 'No elections scheduled currently',
            "Voting_Date" => null,
            "Vote_Count" => ($data->Vote_Count + 1),
        ]);

        VoteCastingAfter::dispatch($data->Name, $data->email)->onQueue('casting')->delay(now()->addSeconds(6));
        return response()->json([
            'msg' => 'success',
        ]);
    }

    public function failVote(){
        $data = Auth::guard('voter')->user();
        VoteCast::where('Epic_Id','=', $data->Epic_Id)->update([
            "Authenticate" => "NO",
        ]);
        $m = VoteCast::where('Epic_Id','=', $data->Epic_Id)->first();
        FailedVote::dispatch($data->Name, $data->email, $m->Vote_Attempt)->onQueue('failed')->delay(now()->addSeconds(4));
        return response()->json([
            'msg' => 'success',
        ]);
    }
}
