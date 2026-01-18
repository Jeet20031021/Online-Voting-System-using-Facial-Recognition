<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Mail\ElectionMail;
use Illuminate\Support\Facades\Mail;

class FailedVote implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    private $name;
    private $email;
    private $chance;
    public function __construct($n, $e, $c)
    {
        $this->name = $n;
        $this->email = $e;
        $this->chance = (3-$c);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $msg = "Hello, ".$this->name." you missed your voting chance only ".$this->chance." left";
        Mail::to($this->email)->send(new ElectionMail($msg));
    }
}
