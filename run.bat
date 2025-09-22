@echo off
echo ========================================
echo    تشغيل أكاديمية الثراء
echo ========================================
echo.

REM التحقق من تشغيل MySQL
echo [1/5] التحقق من قاعدة البيانات...
netstat -an | find ":3306" >nul
if errorlevel 1 (
    echo ❌ MySQL غير مشغل! يرجى تشغيل XAMPP أولاً
    pause
    exit /b 1
) else (
    echo ✅ MySQL يعمل بشكل صحيح
)

REM التحقق من وجود ملف .env
echo [2/5] التحقق من إعدادات المشروع...
if not exist .env (
    echo ❌ ملف .env غير موجود! يرجى نسخه من .env.example
    pause
    exit /b 1
) else (
    echo ✅ ملف الإعدادات موجود
)

REM تثبيت الاعتماديات
echo [3/5] تثبيت الاعتماديات...
call composer install --no-dev --optimize-autoloader
if errorlevel 1 (
    echo ❌ فشل في تثبيت الاعتماديات
    pause
    exit /b 1
) else (
    echo ✅ تم تثبيت الاعتماديات
)

REM تشغيل الترحيلات
echo [4/5] إعداد قاعدة البيانات...
call php artisan migrate --seed --force
if errorlevel 1 (
    echo ❌ فشل في إعداد قاعدة البيانات
    pause
    exit /b 1
) else (
    echo ✅ تم إعداد قاعدة البيانات
)

REM تشغيل الخادم
echo [5/5] تشغيل الخادم...
echo.
echo ========================================
echo    ✅ المشروع جاهز للتشغيل!
echo ========================================
echo.
echo 🌐 الصفحة الرئيسية: http://localhost:8000
echo 🔐 لوحة التحكم: http://localhost:8000/admin/login
echo.
echo بيانات الدخول:
echo البريد: admin@wealth-academy.com
echo كلمة المرور: admin123
echo.
echo اضغط Ctrl+C لإيقاف الخادم
echo ========================================
echo.

call php artisan serve
