<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Interfaces\CdrRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Models\ExtensionMeta; // نفترض وجود هذا الموديل

class CdrRepository implements CdrRepositoryInterface
{
    protected $connection = 'asterisk_cdr'; // اتصال قاعدة بيانات منفصل لـ CDR

    /**
     * استرجاع سجلات CDR الخاصة بعميل معين
     * Fetch CDRs filtering by tenant's extensions.
     */
    public function getByTenantId($tenantId, array $filters = [], $limit = 20)
    {
        // 1. الحصول على جميع الامتدادات التابعة لهذا العميل
        // Get all extensions belonging to this tenant from our meta table
        $extensions = DB::table('app_extension_meta')
                        ->where('tenant_id', $tenantId)
                        ->pluck('extension')
                        ->toArray();

        if (empty($extensions)) {
            return []; // لا توجد امتدادات لهذا العميل
        }

        // 2. بناء الاستعلام على جدول CDR الأصلي
        // Build query on original CDR table
        $query = DB::connection($this->connection)
                   ->table('cdr');

        // 3. تصفية النتائج: المصدر أو الوجهة يجب أن تكون ضمن امتدادات العميل
        // Filter: Source OR Destination must be in tenant's extensions
        $query->where(function($q) use ($extensions) {
            $q->whereIn('src', $extensions)
              ->orWhereIn('dst', $extensions);
        });

        // 4. تطبيق الفلاتر الإضافية
        if (isset($filters['start_date'])) {
            $query->where('calldate', '>=', $filters['start_date']);
        }
        
        if (isset($filters['end_date'])) {
            $query->where('calldate', '<=', $filters['end_date']);
        }

        if (isset($filters['disposition'])) {
            $query->where('disposition', $filters['disposition']); // ANSWERED, NO ANSWER, BUSY
        }

        // ترتيب حسب الأحدث
        $query->orderBy('calldate', 'desc');

        return $query->paginate($limit);
    }

    /**
     * حساب الإحصائيات
     * Calculate stats efficiently.
     */
    public function getStats($tenantId, $startDate, $endDate)
    {
        $extensions = DB::table('app_extension_meta')
                        ->where('tenant_id', $tenantId)
                        ->pluck('extension')
                        ->toArray();

        if (empty($extensions)) {
            return [
                'total' => 0,
                'answered' => 0,
                'missed' => 0,
                'duration' => 0
            ];
        }

        $query = DB::connection($this->connection)
                   ->table('cdr')
                   ->whereBetween('calldate', [$startDate, $endDate])
                   ->where(function($q) use ($extensions) {
                       $q->whereIn('src', $extensions)
                         ->orWhereIn('dst', $extensions);
                   });

        return [
            'total' => $query->count(),
            'answered' => $query->where('disposition', 'ANSWERED')->count(),
            'missed' => $query->where('disposition', '!=', 'ANSWERED')->count(),
            'duration' => $query->sum('billsec')
        ];
    }
}
