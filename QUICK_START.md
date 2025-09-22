# 🚀 دليل التشغيل السريع - أكاديمية الثراء

## البدء السريع

### 1. إعداد المشروع للمرة الأولى

```bash
# تشغيل سكريپت الإعداد
setup.bat
```

### 2. تشغيل المشروع

```bash
# تشغيل الخادم
run.bat
```

### 3. الوصول للموقع

-   **الصفحة الرئيسية**: http://localhost:8000
-   **لوحة التحكم**: http://localhost:8000/admin/login

### 4. بيانات الدخول

-   **البريد**: admin@wealth-academy.com
-   **كلمة المرور**: admin123

## المتطلبات

### برامج أساسية

-   [XAMPP](https://www.apachefriends.org/) (يشمل PHP + MySQL)
-   [Composer](https://getcomposer.org/) (مدير حزم PHP)

### إعدادات XAMPP

1. تشغيل Apache
2. تشغيل MySQL
3. التأكد من أن البورت 3306 متاح

## الملفات المهمة

### ملفات الإعداد

-   `.env` - إعدادات البيئة والاتصال بقاعدة البيانات
-   `config/app.php` - إعدادات التطبيق الأساسية

### ملفات التصميم

-   `resources/views/landing.blade.php` - صفحة الهبوط الرئيسية
-   `resources/views/admin/` - صفحات لوحة التحكم
-   `public/css/enhancements.css` - تحسينات التصميم
-   `public/js/app-enhanced.js` - تحسينات الجافا سكريپت

### ملفات البيانات

-   `app/Models/` - نماذج قاعدة البيانات
-   `app/Http/Controllers/` - متحكمات التطبيق
-   `database/migrations/` - هيكل قاعدة البيانات

## المميزات الرئيسية

### 1. صفحة الهبوط

-   ✅ تصميم احترافي متجاوب
-   ✅ نموذج جمع البريد الإلكتروني
-   ✅ عرض المنتج مع Upsell
-   ✅ محسن لمحركات البحث (SEO)
-   ✅ تتبع التحويلات

### 2. نظام البريد الإلكتروني

-   ✅ رسالة ترحيب تلقائية
-   ✅ رسالة مبيعات متأخرة
-   ✅ قوالب HTML احترافية
-   ✅ دعم البريد الإلكتروني التسويقي

### 3. لوحة التحكم

-   ✅ إحصائيات شاملة
-   ✅ إدارة المشتركين
-   ✅ تتبع المبيعات
-   ✅ تصدير البيانات
-   ✅ إعدادات مرنة

### 4. ربط المدفوعات

-   ✅ دعم Webhook للمبيعات
-   ✅ تسجيل تلقائي للطلبات
-   ✅ منع التكرار
-   ✅ إشعارات البريد الإلكتروني

## المجلدات المهمة

```
wealth-academy-website/
├── app/                    # منطق التطبيق
│   ├── Http/Controllers/   # المتحكمات
│   └── Models/            # نماذج البيانات
├── resources/
│   ├── views/             # القوالب (Blade)
│   └── css/               # ملفات التنسيق
├── public/                # الملفات العامة
│   ├── css/               # ملفات CSS المخصصة
│   ├── js/                # ملفات JavaScript
│   └── images/            # الصور
├── database/
│   ├── migrations/        # هيكل قاعدة البيانات
│   └── seeders/           # البيانات الافتراضية
└── routes/
    └── web.php             # مسارات الموقع
```

## إعداد البريد الإلكتروني

### Gmail SMTP

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### Mailgun

```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.mailgun.org
MAILGUN_SECRET=your-secret-key
```

## التخصيص السريع

### تغيير الألوان

في ملف `resources/views/landing.blade.php` ابحث عن:

```css
:root {
    --primary-gold: #f4d03f;
    --accent-orange: #e67e22;
    /* غير الألوان هنا */
}
```

### تحديث النصوص

-   العنوان الرئيسي: `hero-title`
-   النص الفرعي: `hero-subtitle`
-   نص الزر: `cta-button`

### إضافة صور جديدة

1. ضع الصور في `public/images/`
2. حدث المسارات في القالب
3. استخدم أحجام محسنة للويب

## حل المشاكل الشائعة

### MySQL لا يعمل

```bash
# تأكد من تشغيل XAMPP
# تحقق من البورت 3306
netstat -an | find ":3306"
```

### خطأ في قاعدة البيانات

```bash
# إعادة إنشاء قاعدة البيانات
php artisan migrate:fresh --seed
```

### مشكلة في الصلاحيات

```bash
# إعطاء صلاحيات للمجلدات
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### خطأ في إرسال البريد

1. تأكد من إعدادات SMTP في `.env`
2. فعل "Less secure app access" في Gmail
3. استخدم App Password بدلاً من كلمة المرور العادية

## التحديثات والصيانة

### تحديث الاعتماديات

```bash
composer update
```

### مسح الكاش

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### النسخ الاحتياطي

```bash
# نسخ قاعدة البيانات
mysqldump -u root wealth_academy > backup.sql

# نسخ الملفات
cp -r public/images/ backup/images/
```

## التحسينات للإنتاج

### الأمان

```env
APP_DEBUG=false
APP_ENV=production
```

### الأداء

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### HTTPS

-   احصل على شهادة SSL
-   حدث APP_URL في .env
-   أضف إعادة توجيه HTTPS

## الدعم

### مصادر مفيدة

-   [Laravel Documentation](https://laravel.com/docs)
-   [Bootstrap RTL](https://getbootstrap.com/docs/5.3/getting-started/rtl/)
-   [Font Awesome Icons](https://fontawesome.com/icons)

### التواصل

-   البريد الإلكتروني: dev@wealth-academy.com
-   التوثيق: README_AR.md

---

**نصائح للنجاح:**

1. اختبر الموقع على أجهزة مختلفة
2. راقب الإحصائيات بانتظام
3. حسن محتوى البريد الإلكتروني
4. اختبر روابط المدفوعات
5. احفظ نسخ احتياطية دورية
