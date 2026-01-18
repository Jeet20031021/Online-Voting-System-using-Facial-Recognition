<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Mail\SendMail;
use Illuminate\Support\Facades\Mail;

class EmailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    private $otp;
    private $mail;
    public function __construct($mail, $otp)
    {
        $this->otp = $otp;
        $this->mail = $mail;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $msg = $this->otp . " is your OTP for ECI Admin Login. Please enter the OTP to proceed and do not share it with anyone, ECI.";
        Mail::to($this->mail)->send(new SendMail($msg));
    }
}
