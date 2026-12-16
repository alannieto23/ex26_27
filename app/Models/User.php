<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Laravel\Sanctum\HasApiTokens;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'dni',
        'phone',
        'email_verified_at',
        'role_id',
    ];

    protected $guarded = [
        'id'
    ];

    public function name(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                return ucfirst($value);
            }, // Torna el títol amb la primera en maiúscules
            set: function ($value) {
                return strtoupper($value);
            }  // Guarda el títol en minúscules
        );
    }

    public function lastname(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                return ucfirst($value);
            }, // Torna el títol amb la primera en maiúscules
            set: function ($value) {
                return strtoupper($value);
            }  // Guarda el títol en minúscules
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(set: fn($value) => mb_strtolower($value));
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdmin(): bool
    {
        return $this->role_id == Role::where('name', 'admin')->first()->id;
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)
            ->withPivot('description', 'status', 'priority')
            ->withTimestamps();
    }
}
