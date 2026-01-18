<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Mail\ElectionMail;
use Illuminate\Support\Facades\Mail;

class VoteCastingAfter implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    private $name;
    private $email;
    public function __construct($n, $e)
    {
        $this->name = $n;
        $this->email = $e;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $msg = "Hello, ".$this->name." your vote casting was successful, thank you!";
        Mail::to($this->email)->send(new ElectionMail($msg));
    }
}
