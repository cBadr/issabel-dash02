# دليل التشغيل والبدء (Start Guide)

يوفر هذا الدليل تعليمات مفصلة لتشغيل نظام **ICCM (Issabel Call Center Manager)** على خادم محلي أو خادم إنتاج.

## المتطلبات المسبقة (Prerequisites)

قبل البدء، تأكد من تثبيت البرامج التالية على جهازك:

1.  **PHP**: الإصدار 7.4 أو أحدث (تم تعديل المشروع ليدعم PHP 7.4 المتوافق مع Issabel).
2.  **Composer**: مدير حزم PHP.
3.  **MySQL/MariaDB**: قاعدة بيانات (موجودة افتراضياً في Issabel).
4.  **Asterisk**: نظام الاتصالات (موجود افتراضياً في Issabel).

## خطوات التثبيت والتشغيل

### 1. تثبيت الاعتماديات (Install Dependencies)

افتح الطرفية (Terminal) في مجلد المشروع وقم بتشغيل الأمر التالي لتثبيت مكتبات Laravel:

```bash
composer update
```

*ملاحظة: إذا ظهرت رسالة تحذير بخصوص التشغيل كـ root، يمكنك الموافقة (yes) إذا كنت تثق بالمصدر، أو استخدام مستخدم آخر.*

### 2. إعداد ملف البيئة (.env)

لقد تم إنشاء ملف `.env` بالفعل، ولكن يجب التأكد من صحة البيانات بداخله:

1.  تأكد من إعدادات قاعدة البيانات (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
2.  تأكد من إعدادات قاعدة بيانات Asterisk (`DB_ASTERISK_...`).
3.  تأكد من إعدادات AMI (`AMI_USER`, `AMI_SECRET`).

إذا لم يكن لديك مفتاح تطبيق (App Key)، قم بتوليده:

```bash
php artisan key:generate
```

### 3. إنشاء الجداول والبيانات الأولية (Database Setup)

قم بتشغيل الأوامر التالية لإنشاء الجداول وإضافة مستخدم تجريبي:

```bash
# إنشاء الجداول
php artisan migrate

# إضافة البيانات الأولية (مستخدم Admin)
php artisan db:seed
```

### 4. بيانات الدخول الافتراضية

بعد تشغيل `db:seed`، يمكنك استخدام البيانات التالية للدخول:

*   **البريد الإلكتروني**: `admin@example.com`
*   **كلمة المرور**: `password`

### 5. تشغيل الخادم (Run Server)

لتشغيل خادم التطوير المحلي، استخدم الأمر التالي لجعل الموقع متاحاً على الشبكة:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

*   **--host=0.0.0.0**: يسمح بالوصول إلى الخادم من أي عنوان IP (ليس فقط localhost).
*   **--port=8000**: يحدد المنفذ (يمكنك تغييره إذا كان مشغولاً).

الآن يمكنك الدخول عبر الرابط: `http://SERVER_IP:8000` (استبدل `SERVER_IP` بعنوان IP الخاص بالخادم، مثلاً `65.75.201.81`).

**تنبيه هام حول الجدار الناري (Firewall):**
إذا لم يفتح الموقع، تأكد من فتح المنفذ 8000 في الجدار الناري الخاص بـ Issabel/Linux:

```bash
# إذا كنت تستخدم firewalld (CentOS 7+)
firewall-cmd --zone=public --add-port=8000/tcp --permanent
firewall-cmd --reload

# إذا كنت تستخدم iptables (Issabel Default)
iptables -I INPUT -p tcp --dport 8000 -j ACCEPT
service iptables save
```

## استكشاف الأخطاء وإصلاحها (Troubleshooting)

### خطأ: Class "App\Http\Controllers\..." not found
تأكد من تشغيل الأمر:
```bash
composer dump-autoload
```

### خطأ في الاتصال بـ AMI
تأكد من أن `manager.conf` في Asterisk يسمح بالاتصال من `127.0.0.1` (أو عنوان IP الخاص بك) وأن المستخدم وكلمة المرور صحيحة.

```ini
; /etc/asterisk/manager.conf
[admin]
secret = amp111
deny=0.0.0.0/0.0.0.0
permit=127.0.0.1/255.255.255.0
read = system,call,log,verbose,command,agent,user,config,command,dtmf,reporting,cdr,dialplan,originate
write = system,call,log,verbose,command,agent,user,config,command,dtmf,reporting,cdr,dialplan,originate
```
بعد التعديل، نفذ `asterisk -rx "manager reload"`.

### خطأ 500 أو شاشة بيضاء
تأكد من أن المجلد `storage` لديه صلاحيات الكتابة:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### ملاحظات التحديث الأخير
- تم إنشاء ملفات التكوين (`config/*.php`) المفقودة.
- تم إنشاء `AuthServiceProvider` و `EventServiceProvider`.
- تم إنشاء `App\Http\Controllers\Controller`.
- تم تصحيح توافق PHP 7.4 في `RouteServiceProvider`.

---
تم التطوير بواسطة: [Your Name/AI Assistant]
