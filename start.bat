@echo off
echo ========================================
echo    تشغيل أكاديمية الثراء الرقمي
echo ========================================

:: التحقق من وجود PHP
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo خطأ: PHP غير مثبت أو غير موجود في PATH
    pause
    exit /b 1
)

:: التحقق من وجود Composer
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo خطأ: Composer غير مثبت أو غير موجود في PATH
    pause
    exit /b 1
)

echo [1/5] تثبيت المتطلبات...
composer install --quiet

echo [2/5] إنشاء ملف البيئة...
if not exist .env (
    copy .env.example .env
    php artisan key:generate
)

echo [3/5] تشغيل قاعدة البيانات...
php artisan migrate --force

echo [4/5] إنشاء رابط التخزين...
php artisan storage:link

echo [5/5] تشغيل الخادم...
echo.
echo ========================================
echo   الموقع جاهز للعمل!
echo   الرابط: http://127.0.0.1:8000
echo ========================================
echo.
echo اضغط Ctrl+C لإيقاف الخادم
echo.

start http://127.0.0.1:8000
php artisan serve

pause
