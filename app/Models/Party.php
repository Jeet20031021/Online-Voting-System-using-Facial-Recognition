<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    public $timestamps = false;
    protected $table = 'party';
    public $incrementing = false;
    protected $primaryKey = 'Party_Name';
    protected $keyType = 'string';

    protected $guarded = [];
}
