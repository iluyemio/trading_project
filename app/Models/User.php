<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
     protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'username',
        'password',
        'country',
        'contact_address',
        'front_image',
        'back_image',
        'otp',
        'email_verified_at',
        'role',
        'isVerified',
        'unique_id',
        'access_pass',
        'isBlocked'
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
     public function trades()
    {
        return $this->hasMany(TradeModel::class, 'user_id');
        // or if your foreign key is different:
        // return $this->hasMany(Trade::class, 'user_id', 'id');
    }
}
