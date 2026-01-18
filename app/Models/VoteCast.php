<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoteCast extends Model
{
    protected $table = 'votecasts';
    public $timestamps = false;

    protected $primaryKey = 'Epic_Id';
    protected $keyType = 'string';

    protected $guarded = [];
}
