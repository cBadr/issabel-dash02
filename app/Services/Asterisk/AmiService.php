<?php

namespace App\Services\Asterisk;

use Exception;
use Illuminate\Support\Facades\Log;

/**
 * Class AmiService
 * 
 * خدمة للتعامل مع واجهة مدير أستريسك (AMI).
 * توفر طرقاً للاتصال وإرسال الأوامر واستقبال الاستجابات.
 */
class AmiService
{
    private $socket;
    private $host;
    private $port;
    private $username;
    private $secret;
    private $timeout;

    public function __construct()
    {
        $this->host = config('asterisk.ami_host', '127.0.0.1');
        $this->port = config('asterisk.ami_port', 5038);
        $this->username = config('asterisk.ami_user', 'admin');
        $this->secret = config('asterisk.ami_secret', 'amp111');
        $this->timeout = 10;
    }

    /**
     * فتح الاتصال مع AMI
     * Connect to AMI interface.
     */
    public function connect()
    {
        $this->socket = fsockopen($this->host, $this->port, $errno, $errstr, $this->timeout);

        if (!$this->socket) {
            Log::error("AMI Connection Error: $errstr ($errno)");
            throw new Exception("Could not connect to Asterisk Manager Interface.");
        }

        // قراءة الترحيب الأولي
        // Read initial banner
        fgets($this->socket); 

        // تسجيل الدخول
        $response = $this->sendAction('Login', [
            'Username' => $this->username,
            'Secret' => $this->secret
        ]);

        if (strpos($response, 'Message: Authentication accepted') === false) {
            $this->disconnect();
            throw new Exception("AMI Authentication Failed.");
        }

        return true;
    }

    /**
     * إرسال أمر إلى AMI
     * Send an action to AMI.
     * 
     * @param string $action اسم الأمر (مثلاً: Originate, Ping)
     * @param array $parameters المعاملات الإضافية
     * @return string الاستجابة من الخادم
     */
    public function sendAction($action, array $parameters = [])
    {
        if (!$this->socket) {
            $this->connect();
        }

        $cmd = "Action: $action\r\n";
        foreach ($parameters as $key => $value) {
            $cmd .= "$key: $value\r\n";
        }
        $cmd .= "\r\n";

        fwrite($this->socket, $cmd);

        // قراءة الاستجابة
        // ملاحظة: هذا تطبيق مبسط، في بيئة الإنتاج يفضل استخدام مكتبة PAMI
        $response = "";
        while (!feof($this->socket)) {
            $line = fgets($this->socket);
            $response .= $line;
            if (trim($line) == "") {
                break;
            }
        }
        
        return $response;
    }

    /**
     * إجراء مكالمة (Originate Call)
     * 
     * @param string $channel القناة المصدر (مثلاً: SIP/101)
     * @param string $exten الرقم المراد الاتصال به
     * @param string $context السياق (Context)
     * @param string $callerId هوية المتصل
     */
    public function originateCall($channel, $exten, $context = 'from-internal', $callerId = null)
    {
        $params = [
            'Channel' => $channel,
            'Exten' => $exten,
            'Context' => $context,
            'Priority' => 1,
            'Async' => 'true'
        ];

        if ($callerId) {
            $params['CallerID'] = $callerId;
        }

        return $this->sendAction('Originate', $params);
    }

    /**
     * قطع الاتصال
     * Disconnect from AMI.
     */
    public function disconnect()
    {
        if ($this->socket) {
            $this->sendAction('Logoff');
            fclose($this->socket);
            $this->socket = null;
        }
    }

    public function __destruct()
    {
        $this->disconnect();
    }
}
