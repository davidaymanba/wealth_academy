<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function processPayment(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|string',
                'payer_email' => 'required|email',
                'payer_name' => 'required|string',
                'amount' => 'required|numeric'
            ]);

            // حفظ بيانات البيع في قاعدة البيانات
            $sale = Sale::create([
                'email' => $request->payer_email,
                'amount' => $request->amount,
                'payment_id' => $request->order_id,
                'status' => 'completed',
                'product' => 'كتاب اصنع ثروتك الرقمية من الإنستجرام'
            ]);

            // إنشاء token للتحميل
            $downloadToken = Str::random(32);
            $sale->update(['download_token' => $downloadToken]);

            // إرسال ايميل التأكيد مع رابط التحميل
            $this->sendBookDownloadEmail($request->payer_email, $request->payer_name, $downloadToken);

            return response()->json([
                'success' => true,
                'message' => 'تم الدفع بنجاح',
                'download_url' => route('download.book', ['token' => $downloadToken])
            ]);

        } catch (\Exception $e) {
            Log::error('Payment processing error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء معالجة الدفع'
            ], 500);
        }
    }

    private function sendBookDownloadEmail($email, $name, $downloadToken)
    {
        $downloadUrl = route('download.book', ['token' => $downloadToken]);

        $subject = 'مبروك! 🎉 كتابك جاهز للتحميل - أكاديمية الثراء';

        $htmlBody = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f8f9fa;'>
            <div style='background: linear-gradient(135deg, #FFD700, #F4D03F); padding: 30px; border-radius: 15px; text-align: center; color: #000;'>
                <h1 style='margin: 0; font-size: 28px; font-weight: bold;'>🎉 مبروك {$name}!</h1>
                <p style='font-size: 18px; margin: 10px 0;'>تم تأكيد دفعتك بنجاح</p>
            </div>

            <div style='background: white; padding: 30px; border-radius: 15px; margin: 20px 0; box-shadow: 0 5px 15px rgba(0,0,0,0.1);'>
                <h2 style='color: #2C3E50; text-align: center;'>كتاب \"اصنع ثروتك الرقمية من الإنستجرام\"</h2>

                <div style='text-align: center; margin: 30px 0;'>
                    <a href='{$downloadUrl}' style='background: linear-gradient(45deg, #27AE60, #2ECC71); color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-size: 18px; font-weight: bold; display: inline-block;'>
                        📚 تحميل الكتاب الآن
                    </a>
                </div>

                <div style='background: #E8F5E8; padding: 20px; border-radius: 10px; margin: 20px 0;'>
                    <h3 style='color: #27AE60; margin-top: 0;'>ما ستحصل عليه:</h3>
                    <ul style='color: #2C3E50; line-height: 1.8;'>
                        <li>📖 كتاب رقمي من 250+ صفحة</li>
                        <li>🎥 12 فيديو تدريبي حصري</li>
                        <li>🛠️ 50+ أداة وتطبيق مجاني</li>
                        <li>👥 دخول مجتمع VIP على تيليجرام</li>
                        <li>📞 جلسة استشارة مجانية (30 دقيقة)</li>
                    </ul>
                </div>

                <div style='background: #FFF3CD; padding: 15px; border-radius: 10px; border-left: 4px solid #FFD700;'>
                    <strong>💡 نصيحة مهمة:</strong> احفظ رابط التحميل في مكان آمن. يمكنك تحميل الكتاب لمدة 30 يوم من تاريخ الشراء.
                </div>
            </div>

            <div style='text-align: center; color: #7F8C8D; font-size: 14px; margin-top: 30px;'>
                <p>شكراً لانضمامك لعائلة أكاديمية الثراء</p>
                <p>© 2025 أكاديمية الثراء - جميع الحقوق محفوظة</p>
            </div>
        </div>";

        try {
            // إرسال الايميل باستخدام mail() function بسيط
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= 'From: أكاديمية الثراء <noreply@wealth-academy.com>' . "\r\n";

            mail($email, $subject, $htmlBody, $headers);

            Log::info("Book download email sent to: {$email}");
        } catch (\Exception $e) {
            Log::error("Failed to send book download email: " . $e->getMessage());
        }
    }
}
