<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id_user';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'notelp',
        'alamat',
        'password',
        'role',
        'is_demo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'is_demo' => 'boolean',
    ];

    /**
     * Memberitahu Laravel Auth nama kolom primary key untuk session.
     */
    public function getAuthIdentifierName(): string
    {
        return 'id_user';
    }

    /**
     * Memberitahu Laravel Auth nilai primary key user saat ini.
     */
    public function getAuthIdentifier(): mixed
    {
        return $this->id_user;
    }
}
