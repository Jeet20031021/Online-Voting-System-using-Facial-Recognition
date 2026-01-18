<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\SendMail;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Process\Process;
use App\Jobs\EmailJob;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Illuminate\Support\Facades\Artisan;

class OTPController extends Controller
{
    // public function otpSend(){
    //     $pro = new Process(['python','C:\\Users\\jahan\\OneDrive\\Desktop\\laravelproject\\Project\\voting-app\\app\\Python\\otp.py']);
    //     $pro->run();
    //     $otp = $pro->getOutput();
    //     $email = 'kctc700@gmail.com';

    //     EmailJob::dispatch($email,$otp)->delay(now()->addSeconds(10));
    //     return "sent";
    // }
}

