<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

class User extends Model
{
    protected $guarded = [];

    //setter->mutators
    public function setEmailAttribute($value)
    {
        $this->attributes["email"] = strtolower($value);
    }

    // public function setUserNameAttribute($value)
    // {
    //     $this->attributes["user_name"] = strtolower($value);
    // }

    public function setPasswordAttribute($value)
    {
        $this->attributes["password"] = bcrypt($value);
    }

    // getter->accessors
    public function getDobAttribute($value)
    {
        return date("d M Y", strtotime($value));
    }

    //  public function getUserNameAttribute($value)
    // {
    //     return ucwords($value);
    // }


    // letest version

    protected function UserName(): Attribute{
        return Attribute:: make(

        get: fn($value) => ucwords($value),
        set: fn($value) => strtolower($value),
        );
    }

     public function getSalaryAttribute($value)
    {
        return Number::currency($value, in:'BDT');
        // return Number::spell($value);
    }
}
