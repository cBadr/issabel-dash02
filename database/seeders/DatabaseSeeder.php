<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. إنشاء عميل تجريبي (Tenant)
        $tenantId = DB::table('app_tenants')->insertGetId([
            'name' => 'Demo Company',
            'domain' => 'demo',
            'api_key' => 'demo-key-123',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. إنشاء مستخدم تجريبي (Admin)
        DB::table('app_users')->insert([
            'tenant_id' => $tenantId,
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // كلمة المرور الافتراضية
            'role' => 'admin',
            'language' => 'ar',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. إضافة بعض البيانات الوصفية للامتدادات (Extensions Meta)
        // نفترض وجود امتدادات 101 و 102 في Asterisk
        DB::table('app_extension_meta')->insert([
            ['tenant_id' => $tenantId, 'extension' => '101', 'assigned_to_user_id' => null, 'created_at' => now(), 'updated_at' => now()],
            ['tenant_id' => $tenantId, 'extension' => '102', 'assigned_to_user_id' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        $this->command->info('Database seeded successfully!');
        $this->command->info('User: admin@example.com');
        $this->command->info('Password: password');
    }
}
