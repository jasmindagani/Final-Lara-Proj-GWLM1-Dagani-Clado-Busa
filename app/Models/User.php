<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id';
    protected $fillable = ['role_id', 'name', 'email', 'password', 'is_active'];
    protected $hidden = ['password_hash', 'remember_token'];
    protected $attributes = ['is_active' => true];
    protected $casts = ['is_active' => 'boolean', 'email_verified_at' => 'datetime'];

    protected static function booted(): void
    {
        // New registrations become Staff
        static::creating(function (User $user) {
            $user->role_id ??= Role::firstOrCreate(['name' => 'Staff'])->role_id;
        });
    }

    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    // Lets Breeze keep using "password" while the column is password_hash
    protected function password(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => $attributes['password_hash'] ?? null,
            set: fn (string $value) => ['password_hash' => Hash::isHashed($value) ? $value : Hash::make($value)],
        );
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class, 'user_id', 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role?->name === 'Admin';
    }
}
