<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Voter;

class UpdateVoter implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $sta;
    public $name;
    public $date;
    public $type;
    public $state;
    public $cons;
    public function __construct($st, $na, $da, $ty, $state, $cons)
    {
        $this->sta = $st;
        $this->name = $na;
        $this->date = $da;
        $this->type = $ty;
        $this->state = $state;
        $this->cons = $cons;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if($this->sta == 1){
            $voters = Voter::all();
            foreach($voters as $vt){
                $vt->Current_Status = "Upcoming Parlimentary Election";
                $vt->Voting_Date = $this->date;
                $vt->save();
            }
        }
        else if($this->sta == 2){
            Voter::where('State', '=', $this->state)->update([
                'Current_Status' => "Upcoming ".$this->name,
                'Voting_Date' => $this->date,
            ]);
        }
        else if($this->sta == 3){
            Voter::where('State', '=', $this->state)->where('Constituency_Parlament', '=', $this->cons)->update([
                'Current_Status' => "Upcoming ".$this->name,
                'Voting_Date' => $this->date,
            ]);
        }
    }
}
