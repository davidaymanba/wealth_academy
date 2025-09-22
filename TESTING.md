# 🎯 دليل الاختبار السريع

## ✅ اختبار النظام الكامل

### 1. اختبار صفحة الهبوط

-   [ ] فتح الموقع: http://127.0.0.1:8000
-   [ ] التأكد من ظهور التصميم بشكل صحيح
-   [ ] اختبار النموذج مع بريد إلكتروني صحيح
-   [ ] التحقق من رسالة النجاح

### 2. اختبار نظام الإيميل

-   [ ] التحقق من وصول إيميل الترحيب
-   [ ] اختبار رابط التحميل المجاني
-   [ ] التأكد من صحة محتوى الإيميل

### 3. اختبار نظام PayPal (Sandbox)

-   [ ] الضغط على زر الشراء
-   [ ] إكمال عملية الدفع التجريبية
-   [ ] التحقق من معالجة الطلب
-   [ ] اختبار رابط تحميل الكتاب

### 4. اختبار الجوال (Mobile)

-   [ ] فتح الموقع على الهاتف
-   [ ] اختبار التصميم المتجاوب
-   [ ] اختبار النماذج على الجوال
-   [ ] التأكد من سرعة التحميل

## 🔧 إعدادات سريعة

### تشغيل الموقع:

```bash
# نقر مزدوج على:
start.bat
```

### أو يدوياً:

```bash
cd c:\xampp\htdocs\wealth-academy-website
php artisan serve
```

### إعداد PayPal Sandbox:

1. اذهب إلى: https://developer.paypal.com
2. أنشئ تطبيق جديد
3. انسخ Client ID
4. استبدل في `landing.blade.php` الـ `YOUR_PAYPAL_CLIENT_ID`

### إعداد البريد الإلكتروني (Gmail):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

## 📊 بيانات اختبار

### بيانات PayPal Sandbox:

-   **Email**: sb-buyer@business.example.com
-   **Password**: password123

### رسائل إيميل تجريبية:

-   test@example.com
-   demo@test.com
-   sample@mail.com

## 🚀 نصائح للاختبار

1. **استخدم أدوات المطور:**

    - اضغط F12 لفتح أدوات المطور
    - اختبر على أحجام شاشة مختلفة
    - تحقق من console للأخطاء

2. **اختبر السرعة:**

    - PageSpeed Insights: https://pagespeed.web.dev/
    - GTmetrix: https://gtmetrix.com/

3. **اختبر التوافق:**
    - Chrome, Firefox, Safari
    - أجهزة مختلفة (Desktop, Tablet, Mobile)

## 🎯 معايير النجاح

-   ✅ وقت تحميل الصفحة أقل من 3 ثواني
-   ✅ معدل نجاح الإيميلات 95%+
-   ✅ عمل نظام الدفع بدون أخطاء
-   ✅ تصميم متجاوب على جميع الأجهزة
-   ✅ SEO Score أعلى من 90

## 📞 استكشاف الأخطاء

### مشاكل شائعة:

1. **خطأ 500 - Internal Server Error:**

    ```bash
    php artisan config:clear
    php artisan cache:clear
    ```

2. **مشاكل قاعدة البيانات:**

    ```bash
    php artisan migrate:fresh
    ```

3. **مشاكل الإيميل:**

    - تحقق من إعدادات SMTP
    - تأكد من App Password لـ Gmail
    - تحقق من ملف .env

4. **مشاكل PayPal:**
    - تأكد من Client ID صحيح
    - تحقق من Sandbox mode
    - راجع PayPal Developer Console

---

🎉 **مبروك! نظامك جاهز للعمل ومُحسن للتسويق عبر Instagram!**
