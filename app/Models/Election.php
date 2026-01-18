<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $table = 'elections';
}
