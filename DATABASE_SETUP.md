# إعداد قاعدة البيانات - Wealth Academy

## 📋 ملفات قاعدة البيانات

### 1. ملف التصدير الكامل
- **الملف:** `wealth_academy_database.sql`
- **الوصف:** يحتوي على قاعدة البيانات كاملة مع البيانات الأساسية
- **الحجم:** ~10KB

## 🔧 خطوات الاستيراد

### الطريقة الأولى: استخدام MySQL Command Line
```bash
# إنشاء قاعدة البيانات
mysql -u root -p -e "CREATE DATABASE wealth_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# استيراد البيانات
mysql -u root -p wealth_academy < wealth_academy_database.sql
```

### الطريقة الثانية: استخدام phpMyAdmin
1. افتح phpMyAdmin
2. أنشئ قاعدة بيانات جديدة باسم `wealth_academy`
3. اختر UTF8_unicode_ci كـ Collation
4. اذهب إلى تبويب "Import"
5. اختر ملف `wealth_academy_database.sql`
6. اضغط "Go"

### الطريقة الثالثة: استخدام Laravel Migrations (مستحسن للتطوير)
```bash
# تشغيل migrations
php artisan migrate

# إضافة البيانات الأساسية
php artisan db:seed
```

## ⚙️ إعدادات ملف .env

تأكد من إعداد المتغيرات التالية في ملف `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wealth_academy
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## 📊 هيكل قاعدة البيانات

### الجداول الرئيسية:

1. **users** - المستخدمين والإداريين
2. **subscribers** - المشتركين في القائمة البريدية
3. **sales** - معاملات البيع
4. **settings** - إعدادات الموقع
5. **migrations** - تتبع التحديثات
6. **failed_jobs** - الوظائف الفاشلة
7. **password_reset_tokens** - رموز إعادة تعيين كلمة المرور
8. **personal_access_tokens** - رموز الوصول الشخصية

## 🎯 البيانات الأساسية المدرجة

- إعدادات الموقع الافتراضية
- مستخدم إداري افتراضي (إن وجد)
- إعدادات النظام الأساسية

## ❗ ملاحظات مهمة

1. **الأمان:** غيّر كلمات المرور الافتراضية فوراً
2. **الصلاحيات:** تأكد من صلاحيات قاعدة البيانات
3. **النسخ الاحتياطي:** اعمل backup دوري لقاعدة البيانات
4. **الحجم:** ملف SQL صغير الحجم وآمن للنقل

## 🔄 تحديث قاعدة البيانات

عند إضافة تحديثات جديدة:
```bash
php artisan migrate
```

## 📞 الدعم

في حالة وجود مشاكل في الاستيراد، تحقق من:
- إصدار MySQL/MariaDB
- صلاحيات المستخدم
- مساحة القرص الصلب
- إعدادات UTF8
