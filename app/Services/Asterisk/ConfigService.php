<?php

namespace App\Services\Asterisk;

use Exception;

/**
 * Class ConfigService
 * 
 * خدمة لقراءة وتعديل ملفات تكوين أستريسك (.conf).
 * تتيح قراءة الإعدادات وتعديلها وإعادة كتابة الملفات بأمان.
 */
class ConfigService
{
    private $configPath;

    public function __construct()
    {
        // مسار ملفات التكوين، عادة /etc/asterisk
        $this->configPath = config('asterisk.config_path', '/etc/asterisk');
    }

    /**
     * قراءة ملف تكوين
     * Read a configuration file.
     * 
     * @param string $filename اسم الملف (مثلاً: sip.conf)
     * @return array مصفوفة تحتوي على الأقسام والإعدادات
     */
    public function readConfig($filename)
    {
        $path = $this->configPath . '/' . $filename;
        
        if (!file_exists($path)) {
            throw new Exception("Configuration file not found: $filename");
        }

        // استخدام دالة PHP الأصلية لقراءة ملفات INI
        // ملاحظة: ملفات Asterisk قد تحتوي على templates (!) وهذا يتطلب معالجة خاصة
        // لكن للاستخدام الأساسي، parse_ini_file يفي بالغرض إذا كان التنسيق قياسياً
        $config = parse_ini_file($path, true, INI_SCANNER_RAW);
        
        return $config ?: [];
    }

    /**
     * كتابة ملف تكوين
     * Write configuration back to file.
     * 
     * @param string $filename اسم الملف
     * @param array $data البيانات الجديدة
     */
    public function writeConfig($filename, array $data)
    {
        $content = "";
        
        // إضافة ترويسة تحذيرية
        $content .= ";! This file is managed by ICCM Application.\n";
        $content .= ";! Manual changes might be overwritten.\n";
        $content .= ";! Last update: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($data as $section => $values) {
            // قسم 'general' وأي أقسام أخرى
            $content .= "[$section]\n";
            foreach ($values as $key => $value) {
                if (is_array($value)) {
                    foreach ($value as $v) {
                        $content .= "$key=$v\n";
                    }
                } else {
                    $content .= "$key=$value\n";
                }
            }
            $content .= "\n";
        }

        // كتابة الملف (يتطلب صلاحيات الكتابة)
        // في بيئة الإنتاج، يجب التأكد من صلاحيات المستخدم الذي يشغل الويب (www-data/apache)
        $path = $this->configPath . '/' . $filename;
        
        if (!is_writable(dirname($path))) {
             throw new Exception("Cannot write to directory: " . dirname($path));
        }

        return file_put_contents($path, $content);
    }

    /**
     * إضافة تحويلة SIP جديدة
     * Add a new SIP extension to sip.conf (or sip_custom.conf)
     */
    public function addSipExtension($extension, $password, $context = 'from-internal')
    {
        // نفضل الكتابة في ملفات _custom لتجنب تعارض Issabel
        $filename = 'sip_custom.conf';
        
        try {
            $currentConfig = $this->readConfig($filename);
        } catch (Exception $e) {
            $currentConfig = [];
        }

        $currentConfig[$extension] = [
            'type' => 'friend',
            'secret' => $password,
            'context' => $context,
            'host' => 'dynamic',
            'disallow' => 'all',
            'allow' => 'ulaw,alaw',
            'qualify' => 'yes'
        ];

        return $this->writeConfig($filename, $currentConfig);
    }
}
