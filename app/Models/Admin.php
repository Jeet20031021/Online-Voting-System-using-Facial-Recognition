<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;


class Admin extends Model implements AuthenticatableContract
{
    use Authenticatable;
    protected $guarded = [];
    public $timestamps = false;
    protected $table = 'admin';

    protected function Password(): Attribute{
        return Attribute::make(
            set: fn(string $value) => Hash::make($value, ['algorithm' => 'argon2i']),
        );
    }

    // protected function Email(): Attribute{
    //     return Attribute::make(
    //         set: fn(string $value) => Crypt::encryptString($value),
    //         get: fn(string $value) => Crypt::decryptString($value)
    //     );
    // }
}
