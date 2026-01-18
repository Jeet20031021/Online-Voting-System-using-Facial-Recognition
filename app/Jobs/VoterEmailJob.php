<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;

class VoterEmailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */

    private $email;
    private $otp;
    public function __construct($email, $otp)
    {
        $this->email = $email;
        $this->otp = $otp;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $msg = $this->otp . " is your OTP for ECI Voter Login. Please enter the OTP to proceed and do not share it with anyone, ECI.";
        Mail::to($this->email)->send(new SendMail($msg));
    }
}
