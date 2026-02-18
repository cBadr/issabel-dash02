# Issabel Call Center Manager (ICCM)

نظام إدارة متكامل لمراكز الاتصال مبني كطبقة عليا فوق نظام Issabel PBX. يهدف هذا النظام إلى تبسيط إدارة الاتصالات وإخفاء تعقيدات Asterisk عن المستخدم النهائي، مع توفير دعم كامل للغة العربية والإنجليزية.

## 🏗️ البنية التقنية (Architecture)

تم بناء النظام باستخدام نمط **MVC (Model-View-Controller)** مع فصل كامل للمنطق عن العرض، واستخدام أنماط تصميم متقدمة:

1.  **Service Layer**: لفصل منطق الأعمال المعقد (مثل الاتصال بـ AMI ومعالجة الملفات).
2.  **Repository Pattern**: لتجريد التعامل مع قاعدة البيانات وتسهيل الاختبار.
3.  **Multi-tenancy**: نظام عزل كامل للبيانات لضمان الخصوصية لكل عميل.

## 📋 المتطلبات (Requirements)

- **PHP**: 8.1 أو أحدث.
- **Composer**: لإدارة الحزم.
- **Database**: MySQL/MariaDB (نفس خادم Issabel).
- **Asterisk Manager Interface (AMI)**: يجب تفعيله في `manager.conf`.
- **Web Server**: Apache أو Nginx.

## 🚀 التثبيت (Installation)

1.  **استنساخ المستودع:**
    ```bash
    git clone https://github.com/your-repo/iccm.git
    cd iccm
    ```

2.  **تثبيت الاعتماديات:**
    ```bash
    composer install
    ```

3.  **إعداد ملف البيئة (.env):**
    قم بنسخ ملف `.env.example` إلى `.env` وتعديل بيانات الاتصال بقاعدة بيانات Asterisk وبيانات AMI.

4.  **تشغيل التهجيرات (Migrations):**
    ```bash
    php artisan migrate
    ```
    *ملاحظة: سيقوم هذا الأمر بإنشاء الجداول التي تبدأ بـ `app_` فقط ولن يؤثر على جداول Asterisk الأصلية.*

## 📂 هيكل المشروع (Project Structure)

- `app/Services`: يحتوي على `AmiService` و `ConfigService`.
- `app/Repositories`: يحتوي على مستودعات البيانات مثل `CdrRepository`.
- `app/Models`: نماذج البيانات (Eloquent Models).
- `database/migrations`: ملفات إنشاء الجداول الجديدة.

## ⚠️ تحذيرات هامة

- **لا تقم بتعديل جداول Asterisk الأصلية يدوياً.**
- تأكد من أخذ نسخة احتياطية من ملفات التكوين (`/etc/asterisk/`) قبل التشغيل لأول مرة.

---
تم التطوير بواسطة: [Your Name/AI Assistant]
جميع الحقوق محفوظة.
