<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tbl_users';
    protected $primaryKey = 'id';
   public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'no_telepon',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'role' => 'string',
        'status' => 'string',
    ];

    // Hash password otomatis saat disimpan
    public function setPasswordAttribute($value)
    {
        if ($value && $value !== $this->password) {
            $this->attributes['password'] = bcrypt($value);
        }
    }
}
