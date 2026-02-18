<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtensionMeta extends Model
{
    use HasFactory;

    protected $table = 'app_extension_meta';

    protected $fillable = [
        'tenant_id',
        'extension',
        'assigned_to_user_id',
        'custom_settings',
    ];

    protected $casts = [
        'custom_settings' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
