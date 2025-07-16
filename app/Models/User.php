<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    /**
     * Get the identifier that will be stored in the JWT subject claim.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey(); // Return the primary key of the user (id)
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'agree_to_terms' => 'boolean',
            'is_premium' => 'boolean',
            'id' => 'integer',
        ];
    }

    public function userDetails()
    {
        return $this->hasOne(UserDetails::class, 'user_id');
    }

    public function ugcProfile()
    {
        return $this->hasOne(UGCProfile::class, 'user_id');
    }

    public function companyProfile()
    {
        return $this->hasOne(CompanyProfile::class, 'user_id');
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'participants');
    }

//     public function ugcProducts(){
//         return $this->hasManyThrough(
//             \App\Models\Product::class,    // Final model
//             \App\Models\UgcProfile::class,    // Intermediate model
//             'user_id',                        // Foreign key on UgcProfile
//             'ugc_creator_id',                 // Foreign key on UgcProduct
//             'id',                             // Local key on User
//             'id'                              // Local key on UgcProfile
//         );
// }
}
