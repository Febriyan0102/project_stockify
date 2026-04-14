<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['email_verified_at' => 'datetime', 'is_active' => 'boolean'];

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isManager(): bool { return $this->role === 'manager'; }
    public function isStaff(): bool { return $this->role === 'staff'; }
    public function hasRole(string|array $roles): bool {
        return in_array($this->role, (array) $roles);
    }

    public function stockTransactions() { return $this->hasMany(StockTransaction::class); }
    public function stockOpnames() { return $this->hasMany(StockOpname::class); }
    public function activityLogs() { return $this->hasMany(ActivityLog::class); }
}