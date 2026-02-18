<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تشغيل التهجيرات لإنشاء جداول النظام.
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. جدول العملاء (Tenants)
        // هذا الجدول أساسي لعزل البيانات بين المشتركين المختلفين
        Schema::create('app_tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الشركة أو العميل
            $table->string('domain')->unique(); // النطاق الفرعي أو المعرف
            $table->string('api_key')->nullable(); // مفتاح API للتكامل الخارجي
            $table->string('status')->default('active'); // حالة الحساب
            $table->timestamps();
        });

        // 2. جدول المستخدمين (Users)
        // المستخدمين الذين لديهم صلاحية الوصول للنظام
        Schema::create('app_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id'); // الربط مع العميل
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('agent'); // admin, supervisor, agent
            $table->string('language')->default('ar'); // اللغة المفضلة
            $table->timestamps();

            // مفتاح خارجي
            $table->foreign('tenant_id')->references('id')->on('app_tenants')->onDelete('cascade');
        });

        // 3. جدول البيانات الوصفية للامتدادات (Extensions Metadata)
        // يربط امتدادات Asterisk بالعملاء في نظامنا دون تعديل جداول Asterisk
        Schema::create('app_extension_meta', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->string('extension'); // رقم التحويلة في Asterisk
            $table->string('assigned_to_user_id')->nullable(); // المستخدم المعين لهذه التحويلة
            $table->json('custom_settings')->nullable(); // إعدادات إضافية خاصة بالتطبيق
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('app_tenants')->onDelete('cascade');
            // فهرس للبحث السريع
            $table->index(['tenant_id', 'extension']);
        });

        // 4. جدول ملخص التقارير (Reports Summary)
        // لتخفيف الحمل عن جدول CDR الأصلي، نقوم بتجميع البيانات هنا
        Schema::create('app_daily_stats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->date('report_date');
            $table->integer('total_calls')->default(0);
            $table->integer('answered_calls')->default(0);
            $table->integer('missed_calls')->default(0);
            $table->integer('total_duration_sec')->default(0);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('app_tenants')->onDelete('cascade');
            $table->unique(['tenant_id', 'report_date']);
        });
    }

    /**
     * التراجع عن التهجيرات.
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_daily_stats');
        Schema::dropIfExists('app_extension_meta');
        Schema::dropIfExists('app_users');
        Schema::dropIfExists('app_tenants');
    }
};
