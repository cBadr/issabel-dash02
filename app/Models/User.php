<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'app_users'; // استخدام الجدول المخصص

    protected $fillable = [
        'name',
        'email',
        'password',
        'tenant_id',
        'role',
        'language',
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
     * العلاقة مع العميل (Tenant)
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
