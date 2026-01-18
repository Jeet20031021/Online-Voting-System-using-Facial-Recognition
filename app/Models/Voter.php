<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Support\Str;

class Voter extends Model implements AuthenticatableContract
{
   use Authenticatable;
   protected $guarded = [];
   protected $table = 'voters';

   protected function Name(): Attribute{
    return Attribute::make(
        set: fn(string $value) => Str::upper($value),
        get: fn(string $value) => Str::title($value),
    );
   }

   protected function FatherName(): Attribute{
      return Attribute::make(
        set: fn(string $value) => Str::upper($value),
        get: fn(string $value) => Str::title($value),
    );
   }

   protected function MotherName(): Attribute{
      return Attribute::make(
        set: fn(string $value) => Str::upper($value),
    );
   }

   protected function HusbandName(): Attribute{
      return Attribute::make(
        set: fn(string $value) => Str::upper($value),
    );
   }

    protected function AadharNo(): Attribute{
        return Attribute::make(
            set: fn(string $value) => Crypt::encryptString($value),
            get: fn(string $value) => Crypt::decryptString($value),
        );
    } 

    protected function CardNo(): Attribute{
        return Attribute::make(
            set: fn(string $value) => Crypt::encryptString($value),
            get: fn(string $value) => Crypt::decryptString($value),
        );
    }

    protected function PhoneNo(): Attribute{
        return Attribute::make(
            set: fn(string $value) => Crypt::encryptString($value),
            get: fn(string $value) => Crypt::decryptString($value),
        );
    }

    // protected function Email(): Attribute{
    //      return Attribute::make(
    //         set: fn(string $value) => Crypt::encryptString($value),
    //         get: fn(string $value) => Crypt::decryptString($value),
    //     );
    // }


    public function getAuthPassword(){
        return null;
    }
}
