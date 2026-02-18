<?php

namespace App\Repositories\Interfaces;

interface CdrRepositoryInterface
{
    /**
     * الحصول على سجلات المكالمات الخاصة بعميل معين
     * Get CDR records for a specific tenant.
     * 
     * @param int $tenantId معرف العميل
     * @param array $filters فلاتر البحث (تاريخ، مصدر، وجهة)
     * @param int $limit عدد السجلات
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getByTenantId($tenantId, array $filters = [], $limit = 20);

    /**
     * الحصول على إحصائيات سريعة للعميل
     * Get quick stats (total calls, answered, etc.)
     * 
     * @param int $tenantId
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getStats($tenantId, $startDate, $endDate);
}
