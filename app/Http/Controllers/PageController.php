<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Constituency;
use App\Models\Admin;
use App\Models\Voter;
use App\Models\VoteCast;
use App\Models\Election;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Process\Process;
use App\Models\Party;
use App\Models\Candidate;
use Illuminate\Support\Facades\DB; 

class PageController extends Controller
{

    public function home(){
        return view('welcome');
    }

    public function newPage(){
        return view('new');
    }

    public function data_json(){
        $data = Constituency::get();
        return response()->json($data);
    }

    public function search_details(){
        return view('searchid');
    }

    public function compare(Request $req){
        $imageData = $req->input('image');
        $voter = Auth::guard('voter')->user();
        $data = $voter->Photo;
        $img = str_replace('/','\\', $data);
        $public = public_path().'\\storage\\'.$img;
        $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
        $imageData = str_replace(' ','+', $imageData);
        $path = time().rand(100000, 20000000).".jpg";
        $store_path = 'C:/Users/User/Desktop/laravelproject/Voting-app/storage/app/public/images/'.$path;

        file_put_contents($store_path, base64_decode($imageData));
        $base = base_path('app/Python/FaceAuthentication.py');
        $img = "C:\\Users\\User\\Desktop\\laravelproject\\Voting-app\\public\\storage\\images\\".$path;

        $command = "python"." ".$base." ".$public." ".$img;

        exec($command, $res, $result);

        File::delete($store_path);

        if($result === 0){
            if($res[0] === 'match'){
                VoteCast::where('Epic_Id', '=', $voter->Epic_Id)->update([
                    'Authenticate' => 'YES',
                ]);
            }
            else{
                VoteCast::where('Epic_Id', '=', $voter->Epic_Id)->update([
                    'Authenticate' => 'NO',
                ]);
            }
            return response()->json([
                'msg' => 'success',
                'output' => $res,
            ]);
        }
        else{
            return response()->json([
                'msg' => 'error',
            ]);
        }
    }

    public function deleteParty(Request $req){
        $data = Party::where('Party_Name','=',$req->input('party'))->get();
        $path = 'C:/Users/User/Desktop/laravelproject/Voting-app/storage/app/public/'.$data[0]->Symbol;
        File::delete($path);
        DB::delete("DELETE FROM candidates WHERE Party_Name = ?",[$req->input('party')]);
        DB::delete("DELETE FROM Party WHERE Party_Name = ?",[$req->input('party')]);
        return response()->json([
            'msg' => 'success',
        ]);  
        
    }

}
