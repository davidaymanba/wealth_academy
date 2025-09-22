<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مرحباً بك في أكاديمية الثراء</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            margin: 0;
            padding: 20px;
            direction: rtl;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #1A1A1A 0%, #2C3E50 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #F4D03F;
            margin-bottom: 10px;
        }
        .content {
            padding: 40px 30px;
        }
        .title {
            color: #2C3E50;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }
        .message {
            color: #555;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .download-section {
            background: linear-gradient(45deg, #F4D03F, #F7DC6F);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            margin: 20px 0;
        }
        .download-button {
            display: inline-block;
            background: linear-gradient(45deg, #E67E22, #D35400);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 18px;
            margin-top: 15px;
            transition: transform 0.3s ease;
        }
        .download-button:hover {
            transform: translateY(-2px);
        }
        .benefits {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .benefits ul {
            list-style: none;
            padding: 0;
        }
        .benefits li {
            padding: 8px 0;
            position: relative;
            padding-right: 25px;
        }
        .benefits li::before {
            content: '✓';
            position: absolute;
            right: 0;
            color: #27AE60;
            font-weight: bold;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #777;
            font-size: 14px;
        }
        .social-links {
            margin: 15px 0;
        }
        .social-links a {
            color: #E67E22;
            text-decoration: none;
            margin: 0 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏆 أكاديمية الثراء</div>
            <p>رحلتك نحو الثراء الرقمي تبدأ الآن</p>
        </div>

        <div class="content">
            <h1 class="title">مرحباً بك في عائلة أكاديمية الثراء! 🎉</h1>

            <div class="message">
                <p>شكراً لانضمامك إلى أكثر من <strong>5000</strong> شخص يسعون لتحقيق الثراء الرقمي من انستجرام.</p>

                <p>كما وعدناك، إليك هديتك المجانية الحصرية:</p>
            </div>

            <div class="download-section">
                <h3 style="color: #2C3E50; margin-top: 0;">🎁 خارطة طريق الربح من انستجرام</h3>
                <p style="color: #555; margin-bottom: 15px;">ملف PDF شامل يحتوي على أسرار تحويل حسابك إلى مصدر دخل حقيقي</p>
                <a href="{{ $downloadLink }}" class="download-button">
                    📥 تحميل الهدية الآن
                </a>
            </div>

            <div class="benefits">
                <h4 style="color: #2C3E50;">ما ستتعلمه من هذا الدليل:</h4>
                <ul>
                    <li>كيفية بناء علامة تجارية قوية ومؤثرة</li>
                    <li>استراتيجيات المحتوى التي تجذب العملاء</li>
                    <li>طرق مبتكرة لزيادة المتابعين الحقيقيين</li>
                    <li>أسرار التسويق بالعمولة المربح</li>
                    <li>أدوات مجانية لتحليل الأداء والنمو</li>
                </ul>
            </div>

            <div class="message">
                <p><strong>نصيحة مهمة:</strong> لا تكتفي بالقراءة فقط، بل ابدأ بتطبيق ما تتعلمه خطوة بخطوة. النجاح يحتاج إلى عمل وتطبيق!</p>

                <p>ترقب رسائلنا القادمة للحصول على المزيد من النصائح والاستراتيجيات المتقدمة.</p>
            </div>
        </div>

        <div class="footer">
            <div class="social-links">
                <a href="https://instagram.com/wealth_academy">📸 انستجرام</a>
                <a href="https://facebook.com/wealth_academy">📘 فيسبوك</a>
                <a href="mailto:info@wealth-academy.com">📧 البريد الإلكتروني</a>
            </div>
            <p>© 2025 أكاديمية الثراء - جميع الحقوق محفوظة</p>
            <p style="font-size: 12px; color: #999;">
                وصلتك هذه الرسالة لأنك اشتركت في قائمتنا البريدية.
                إذا كنت لا ترغب في تلقي رسائلنا، يمكنك إلغاء الاشتراك في أي وقت.
            </p>
        </div>
    </div>
</body>
</html>
