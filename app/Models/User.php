<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'role',
        'department_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Get the department that the user belongs to
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin()
    {
        return $this->role === UserRole::SUPER_ADMIN->value;
    }

    /**
     * Check if user is admin prodi
     */
    public function isAdminProdi()
    {
        return $this->role === UserRole::ADMIN_PRODI->value;
    }

    /**
     * Get the role label
     */
    public function getRoleLabel()
    {
        return UserRole::from($this->role)->label();
    }

    /**
     * Check if this user can be edited
     */
    public function canBeEdited()
    {
        return UserRole::from($this->role)->canBeEdited();
    }

    /**
     * Check if this user can be deleted
     */
    public function canBeDeleted()
    {
        return UserRole::from($this->role)->canBeDeleted();
    }
}
