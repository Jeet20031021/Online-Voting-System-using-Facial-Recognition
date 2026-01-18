<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    public $timestamps = false;
    protected $table= 'states';
    protected $primaryKey = 'State_Name';
    protected $keyType = 'string';
}
