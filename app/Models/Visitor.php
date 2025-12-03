<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visitor extends Model
{
    use SoftDeletes;

    protected $fillable = ['email', 'phone'];

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
