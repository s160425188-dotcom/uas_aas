<?php
namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    /**
     * [A01/A04 – Mass Assignment]
     * 'role', 'is_active', 'failed_attempts', 'locked_until' SENGAJA tidak masuk $fillable,
     * sehingga penyerang tidak bisa menyisipkan role=admin lewat form/request.
     * Role hanya diset eksplisit di server: $user->role = 'customer';
     */
    protected $fillable = ['name', 'email', 'password', 'phone', 'address', 'avatar'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password'        => 'hashed',   // [A02] otomatis di-hash Bcrypt saat di-set (BCRYPT_ROUNDS di .env)
            'locked_until'    => 'datetime',
            'last_login_at'   => 'datetime',
            'is_active'       => 'boolean',
        ];
    }

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isPegawai(): bool  { return $this->role === 'pegawai'; }
    public function isCustomer(): bool { return $this->role === 'customer'; }
    public function isLocked(): bool   { return $this->locked_until && $this->locked_until->isFuture(); }
}