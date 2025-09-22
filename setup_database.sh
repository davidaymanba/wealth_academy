#!/bin/bash

# Database Setup Script for Wealth Academy
# تأكد من تغيير المتغيرات حسب إعداداتك

# متغيرات قاعدة البيانات
DB_USER="root"
DB_PASSWORD="your_password_here"
DB_NAME="wealth_academy"

echo "🚀 بدء إعداد قاعدة البيانات..."

# التحقق من وجود MySQL
if ! command -v mysql &> /dev/null; then
    echo "❌ خطأ: MySQL غير مثبت"
    exit 1
fi

# إنشاء قاعدة البيانات
echo "📝 إنشاء قاعدة البيانات..."
mysql -u $DB_USER -p$DB_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if [ $? -eq 0 ]; then
    echo "✅ تم إنشاء قاعدة البيانات بنجاح"
else
    echo "❌ فشل في إنشاء قاعدة البيانات"
    exit 1
fi

# استيراد البيانات
echo "📥 استيراد البيانات..."
mysql -u $DB_USER -p$DB_PASSWORD $DB_NAME < wealth_academy_database.sql

if [ $? -eq 0 ]; then
    echo "✅ تم استيراد البيانات بنجاح"
else
    echo "❌ فشل في استيراد البيانات"
    exit 1
fi

# تشغيل Laravel migrations (اختياري)
if [ -f "artisan" ]; then
    echo "🔧 تشغيل Laravel migrations..."
    php artisan migrate --force
    echo "✅ تم تشغيل migrations بنجاح"
fi

echo "🎉 تم إعداد قاعدة البيانات بنجاح!"
echo "📌 لا تنس تحديث ملف .env بإعدادات قاعدة البيانات الصحيحة"
