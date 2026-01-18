<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Constituency extends Model
{
    public $timestamps = false;
    protected $keyType = 'string';

    protected $table = 'constituencys';
}
