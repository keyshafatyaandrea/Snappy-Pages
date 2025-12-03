<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use SoftDeletes, Notifiable;

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
    ];

    // Kolom yang disembunyikan saat di-convert ke array/json
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting otomatis
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi ke tabel lain
    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
{
    return $this->belongsToMany(Magazine::class, 'likes')->withTimestamps();

}
}