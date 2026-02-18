<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Asterisk\AmiService;
use App\Services\Asterisk\ConfigService;
use App\Repositories\Interfaces\CdrRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class CallCenterController extends Controller
{
    protected $amiService;
    protected $configService;
    protected $cdrRepository;

    /**
     * حقن الاعتماديات (Dependency Injection)
     * يتم حقن الخدمات والمستودعات المطلوبة تلقائياً بواسطة Laravel Container
     */
    public function __construct(
        AmiService $amiService,
        ConfigService $configService,
        CdrRepositoryInterface $cdrRepository
    ) {
        $this->amiService = $amiService;
        $this->configService = $configService;
        $this->cdrRepository = $cdrRepository;
    }

    /**
     * عرض لوحة التحكم الرئيسية للعميل
     * Display Tenant Dashboard
     */
    public function index()
    {
        // الحصول على معرف العميل من المستخدم الحالي
        // Get current tenant ID
        $tenantId = Auth::user()->tenant_id;

        // الحصول على إحصائيات سريعة
        // Get quick stats
        $stats = $this->cdrRepository->getStats(
            $tenantId, 
            now()->startOfDay(), 
            now()->endOfDay()
        );

        return view('dashboard.index', compact('stats'));
    }

    /**
     * عرض سجل المكالمات
     * Display Call Logs (CDR)
     */
    public function cdr(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        
        $filters = [
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'disposition' => $request->input('disposition'),
        ];

        $cdrs = $this->cdrRepository->getByTenantId($tenantId, $filters);

        return view('dashboard.cdr', compact('cdrs'));
    }

    /**
     * إجراء مكالمة (Click-to-Call)
     * Initiate a call via AMI
     */
    public function makeCall(Request $request)
    {
        // التحقق من المدخلات
        $request->validate([
            'extension' => 'required|string', // الامتداد الداخلي
            'destination' => 'required|string', // الرقم الخارجي
        ]);

        $tenantId = Auth::user()->tenant_id;
        
        // يجب التحقق من أن الامتداد يتبع لهذا العميل
        // (Implementation omitted for brevity - logic via App\Models\ExtensionMeta)
        
        try {
            // استخدام خدمة AMI لإجراء المكالمة
            // Use AMI Service to originate call
            $response = $this->amiService->originateCall(
                "SIP/" . $request->input('extension'),
                $request->input('destination'),
                'from-internal',
                "WebCall <" . $request->input('extension') . ">"
            );

            if (strpos($response, 'Response: Success') !== false || strpos($response, 'Message: Originate successfully queued') !== false) {
                return response()->json(['status' => 'success', 'message' => 'جاري الاتصال...']);
            } else {
                return response()->json(['status' => 'error', 'message' => 'فشل الاتصال: ' . $response], 500);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * تحديث إعدادات التحويلة
     * Update Extension Settings (Example using ConfigService)
     */
    public function updateExtension(Request $request)
    {
        // هذا مجرد مثال، في الواقع يجب التعامل بحذر شديد مع ملفات التكوين
        // This is just an example. Writing configs directly requires caution.
        
        $extension = $request->input('extension');
        $password = $request->input('password');
        
        // تحديث الملف
        try {
            $this->configService->addSipExtension($extension, $password);
            
            // إعادة تحميل تكوين SIP في Asterisk
            $this->amiService->sendAction('Command', ['Command' => 'sip reload']);
            
            return back()->with('success', 'تم تحديث الإعدادات بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }
}
