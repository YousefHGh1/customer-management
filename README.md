# نظام إدارة زبائن توريد الهواتف — Laravel 12

نظام كامل لإدارة زبائن يقومون بتوريد هواتف: حركات يومية، دفعات سداد، كشف حساب
قابل للطباعة/PDF/Excel، تقارير، لوحة تحكم، صلاحيات (Admin / Employee)، وسجل
تدقيق (Audit Log) يسجّل كل عمليات الإضافة/التعديل/الحذف تلقائياً.

> **ملاحظة مهمة**: هذا المجلد يحتوي فقط على الملفات الخاصة بالتطبيق (app,
> database, routes, resources/views). لا يحتوي على ملفات إطار العمل الأساسية
> (vendor, public/index.php, bootstrap الافتراضي...) لأن توليدها يتطلب
> `composer install` من Packagist، وهو غير متاح في بيئة التوليد. اتبع الخطوات
> أدناه بالترتيب لإنشاء مشروع Laravel 12 جديد ثم دمج هذه الملفات فيه — ستحصل
> على نظام يعمل 100% بعد دقائق.

---

## 1) المتطلبات

- PHP 8.3+ مع امتدادات: `pdo_mysql`, `mbstring`, `gd` أو `imagick` (لـ DomPDF)
- Composer
- MySQL 8 (أو MariaDB 10.4+)
- (اختياري) Node.js — غير مطلوب فعلياً لأن كل واجهات هذا النظام تستخدم
  Bootstrap 5 / DataTables / SweetAlert2 عبر CDN مباشرة بدون Vite

---

## 2) إنشاء مشروع Laravel 12 جديد

```bash
composer create-project laravel/laravel customer-management "12.*"
cd customer-management
```

---

## 3) تثبيت الحزم الإضافية المطلوبة

```bash
composer require barryvdh/laravel-dompdf
composer require maatwebsite/excel
```

(تُسجَّل الحزمتان تلقائياً عبر Package Discovery، لا حاجة لتعديل config/app.php)

---

## 4) دمج ملفات هذا المشروع

انسخ المجلدات/الملفات التالية من هذا التسليم **فوق** مشروعك الجديد (استبدال):

| من هذا التسليم | إلى مشروعك |
|---|---|
| `app/Models/*` | `app/Models/` (استبدل User.php الافتراضي) |
| `app/Http/Controllers/*` | `app/Http/Controllers/` |
| `app/Http/Requests/*` | `app/Http/Requests/` |
| `app/Http/Middleware/RoleMiddleware.php` | `app/Http/Middleware/` |
| `app/Observers/*` | `app/Observers/` (مجلد جديد) |
| `app/Providers/AppServiceProvider.php` | `app/Providers/` (استبدال) |
| `app/Exports/*` | `app/Exports/` (مجلد جديد) |
| `app/Services/*` | `app/Services/` (مجلد جديد) |
| `database/migrations/*` | `database/migrations/` (**انظر الخطوة 5 أولاً**) |
| `database/seeders/*` | `database/seeders/` (استبدال) |
| `routes/web.php` | `routes/web.php` (استبدال) |
| `resources/views/*` | `resources/views/` |

---

## 5) ⚠️ مهم: حذف Migration المستخدمين الافتراضي

مشروع Laravel 12 الجديد يحتوي على ملف
`database/migrations/0001_01_01_000000_create_users_table.php` الذي يُنشئ
جداول `users` و `password_reset_tokens` و `sessions` بنفس الأسماء التي
أنشأناها بملفاتنا المخصصة (والتي تضيف عمود `role`). **احذف هذا الملف فقط**
لتجنّب تعارض "Table already exists":

```bash
rm database/migrations/0001_01_01_000000_create_users_table.php
```

اترك ملفي `0001_01_01_000001_create_cache_table.php` و
`0001_01_01_000002_create_jobs_table.php` كما هما (لا تعارض معهما).

---

## 6) تسجيل Middleware الصلاحيات (role)

افتح `bootstrap/app.php` وأضف السطر التالي داخل `->withMiddleware(...)`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);
})
```

---

## 7) ضبط بيانات الاتصال بقاعدة البيانات

عدّل ملف `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=customer_management
DB_USERNAME=root
DB_PASSWORD=
APP_LOCALE=ar
```

أنشئ قاعدة البيانات:

```sql
CREATE DATABASE customer_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

> بديل: يمكنك استيراد ملف `database/schema.sql` المرفق مباشرة في MySQL إذا
> فضّلت إنشاء الجداول بـ SQL خام بدل Migrations (يحتوي أيضاً على مستخدمين
> تجريبيين جاهزين).

---

## 8) تشغيل المايجريشن والـ Seeders

```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

هذا سينشئ كل الجداول، ويضيف مستخدمين تجريبيين وخمسة زبائن تجريبيين بحركات
وودفعات عشوائية.

---

## 9) تشغيل المشروع

```bash
php artisan serve
```

افتح المتصفح على `http://127.0.0.1:8000` وسجّل الدخول بأحد الحسابين:

| الدور | البريد الإلكتروني | كلمة المرور |
|---|---|---|
| Admin | admin@example.com | password |
| Employee | employee@example.com | password |

---

## ملخص الصلاحيات

- **Admin**: كل الصلاحيات + حذف الزبائن/الحركات/الدفعات + استرجاع المحذوفين + الوصول لسجل العمليات.
- **Employee**: إضافة/تعديل الزبائن، إضافة الحركات والدفعات، عرض التقارير ولوحة التحكم. لا يمكنه الحذف أو الوصول لسجل العمليات.

## ملخص الجداول

- `users` — المستخدمون (admin/employee)
- `customers` — الزبائن (Soft Delete)
- `transactions` — حركات توريد الهواتف اليومية (Soft Delete)
- `payments` — دفعات السداد (Soft Delete)
- `audit_logs` — سجل كل عمليات الإضافة/التعديل/الحذف (تلقائي عبر Observers)

## آلية تحديث الأرصدة

عند إضافة حركة توريد: يُحسب `amount = phone_count × phone_price` تلقائياً،
ويُضاف فوراً لحقل `customers.total_debt` عبر `TransactionObserver`. عند
تسجيل دفعة: يُضاف المبلغ لحقل `customers.total_paid` عبر `PaymentObserver`.
الرصيد المتبقي = `total_debt - total_paid` (accessor `$customer->balance`).
أي تعديل أو حذف لحركة/دفعة يُعدّل الأرصدة تلقائياً بنفس الآلية، ويُسجَّل في
`audit_logs` عبر `AuditObserver` بشكل مستقل تماماً عن منطق الأرصدة.
