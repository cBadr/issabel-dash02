<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $table = 'app_tenants';

    protected $fillable = [
        'name',
        'domain',
        'api_key',
        'status',
    ];

    /**
     * المستخدمين التابعين للعميل
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * الامتدادات التابعة للعميل
     */
    public function extensions()
    {
        return $this->hasMany(ExtensionMeta::class);
    }
}
