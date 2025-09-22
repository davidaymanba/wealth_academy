@echo off
chcp 65001 >nul
echo ========================================
echo    إعداد أكاديمية الثراء للمرة الأولى
echo ========================================
echo.

REM التحقق من PHP
echo [1/8] التحقق من PHP...
php --version >nul 2>&1
if errorlevel 1 (
    echo ❌ PHP غير مثبت أو غير متاح في PATH
    echo يرجى تثبيت XAMPP أو إضافة PHP إلى PATH
    pause
    exit /b 1
) else (
    echo ✅ PHP متاح
)

REM التحقق من Composer
echo [2/8] التحقق من Composer...
composer --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Composer غير مثبت
    echo يرجى تحميل وتثبيت Composer من: https://getcomposer.org
    pause
    exit /b 1
) else (
    echo ✅ Composer متاح
)

REM إنشاء ملف .env
echo [3/8] إنشاء ملف الإعدادات...
if not exist .env (
    copy .env.example .env
    echo ✅ تم إنشاء ملف .env
) else (
    echo ✅ ملف .env موجود مسبقاً
)

REM تثبيت الاعتماديات
echo [4/8] تثبيت اعتماديات المشروع...
call composer install
if errorlevel 1 (
    echo ❌ فشل في تثبيت الاعتماديات
    pause
    exit /b 1
) else (
    echo ✅ تم تثبيت الاعتماديات
)

REM توليد مفتاح التطبيق
echo [5/8] توليد مفتاح التطبيق...
call php artisan key:generate
if errorlevel 1 (
    echo ❌ فشل في توليد مفتاح التطبيق
    pause
    exit /b 1
) else (
    echo ✅ تم توليد مفتاح التطبيق
)

REM التحقق من MySQL
echo [6/8] التحقق من MySQL...
netstat -an | find ":3306" >nul
if errorlevel 1 (
    echo ❌ MySQL غير مشغل!
    echo يرجى تشغيل XAMPP وتأكد من تشغيل MySQL
    echo ثم تشغيل هذا السكريپت مرة أخرى
    pause
    exit /b 1
) else (
    echo ✅ MySQL يعمل
)

REM إنشاء قاعدة البيانات
echo [7/8] إنشاء قاعدة البيانات...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS wealth_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
if errorlevel 1 (
    echo ⚠️  تعذر إنشاء قاعدة البيانات تلقائياً
    echo يرجى إنشاء قاعدة بيانات يدوياً:
    echo 1. افتح http://localhost/phpmyadmin
    echo 2. أنشئ قاعدة بيانات جديدة اسمها: wealth_academy
    echo 3. اضغط أي مفتاح للمتابعة بعد إنشاء القاعدة
    pause
) else (
    echo ✅ تم إنشاء قاعدة البيانات
)

REM تشغيل الترحيلات
echo [8/8] إعداد جداول قاعدة البيانات...
call php artisan migrate --seed
if errorlevel 1 (
    echo ❌ فشل في إعداد قاعدة البيانات
    echo تأكد من:
    echo 1. MySQL يعمل بشكل صحيح
    echo 2. قاعدة البيانات wealth_academy موجودة
    echo 3. إعدادات قاعدة البيانات صحيحة في ملف .env
    pause
    exit /b 1
) else (
    echo ✅ تم إعداد قاعدة البيانات
)

echo.
echo ========================================
echo    🎉 تم إعداد المشروع بنجاح!
echo ========================================
echo.
echo الخطوات التالية:
echo 1. تشغيل run.bat لبدء المشروع
echo 2. زيارة: http://localhost:8000
echo 3. دخول لوحة التحكم: http://localhost:8000/admin/login
echo.
echo بيانات الدخول:
echo البريد: admin@wealth-academy.com
echo كلمة المرور: admin123
echo.
echo ========================================
pause
