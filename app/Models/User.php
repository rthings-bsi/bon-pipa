<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_USER_REPRO = 'user repro';
    const ROLE_USER_WH = 'user wh';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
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

    public function isSuperadmin()
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isUserRepro()
    {
        return $this->role === self::ROLE_USER_REPRO;
    }

    public function isUserWh()
    {
        return $this->role === self::ROLE_USER_WH;
    }

    public function bonPipa()
    {
        return $this->hasMany(BonPipa::class, 'user_id');
    }

    /* public function dataKirimSanko()
    {
        return $this->hasMany(DataKirimSanko::class, 'user_id');
    }
 */

}
