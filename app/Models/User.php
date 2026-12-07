<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 *
 * @method bool can(string|array $abilities, array|mixed $arguments = [])
 *
 * @mixin Builder
 */
class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if ($user->username) {
                $user->username = str($user->username)
                    ->lower()
                    ->replaceMatches('/[^a-z0-9._-]+/', '.')
                    ->trim('.')
                    ->toString();
            }

            if ($user->username && ! $user->email) {
                $user->email = str($user->username)
                    ->append('@cakrabhuwana.local')
                    ->toString();
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessAdmin(): bool
    {
        return $this->is_active && $this->roles()->exists();
    }
}
