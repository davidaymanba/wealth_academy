# 📦 ملفات قاعدة البيانات - Wealth Academy

## 🎯 الملفات الجاهزة للتصدير

### ✅ ملفات قاعدة البيانات
1. **wealth_academy_database.sql** 
   - حجم: ~10KB
   - يحتوي على: جميع الجداول + البيانات الأساسية
   - جاهز للاستيراد مباشرة

### ✅ ملفات الإعداد
2. **DATABASE_SETUP.md** - دليل إعداد قاعدة البيانات
3. **setup_database.sh** - script تلقائي للإعداد  
4. **.env.production** - إعدادات الإنتاج

## 🚀 خطوات سريعة للنشر

### 1. على السيرفر الجديد:
```bash
# إنشاء قاعدة البيانات
mysql -u root -p -e "CREATE DATABASE wealth_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# استيراد البيانات
mysql -u root -p wealth_academy < wealth_academy_database.sql
```

### 2. إعداد Laravel:
```bash
# تثبيت Dependencies
composer install --optimize-autoloader --no-dev

# إعداد .env
cp .env.production .env
php artisan key:generate

# تحسين الأداء
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. الصلاحيات:
```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## 🔧 متطلبات السيرفر

- **PHP:** >= 8.1
- **MySQL:** >= 5.7 أو MariaDB >= 10.3
- **Apache/Nginx** مع mod_rewrite
- **SSL Certificate** (مستحسن)
- **SMTP Server** لإرسال الإيميلات

## 📋 الجداول المشمولة

1. **users** - المستخدمين والإداريين
2. **subscribers** - قائمة البريد الإلكتروني  
3. **sales** - معاملات الشراء
4. **settings** - إعدادات الموقع
5. **migrations** - تتبع إصدارات قاعدة البيانات
6. **failed_jobs** - الوظائف الفاشلة
7. **password_reset_tokens** - إعادة تعيين كلمة المرور
8. **personal_access_tokens** - رموز الوصول

## ⚠️ ملاحظات مهمة

1. **غيّر كلمات المرور** فوراً بعد النشر
2. **اضبط إعدادات البريد الإلكتروني** في .env
3. **اضبط PayPal credentials** للدفع
4. **فعّل SSL** للحماية
5. **اعمل backup دوري** لقاعدة البيانات

## 📞 عند وجود مشاكل

1. تحقق من `storage/logs/laravel.log`
2. تأكد من صلاحيات مجلد storage
3. تحقق من إعدادات قاعدة البيانات في .env
4. تأكد من تشغيل خدمات MySQL و Apache/Nginx

---

**🎉 قاعدة البيانات جاهزة للنشر!**

**الملفات في مجلد المشروع:**
- wealth_academy_database.sql
- DATABASE_SETUP.md  
- setup_database.sh
- .env.production
- DEPLOYMENT.md (دليل شامل)
