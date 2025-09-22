<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

class DownloadController extends Controller
{
    public function downloadRoadmap($token)
    {
        // البحث عن المشترك باستخدام الـ token
        $subscriber = Subscriber::where('download_token', $token)->first();

        if (!$subscriber) {
            abort(404, 'رابط التحميل غير صحيح أو منتهي الصلاحية');
        }

        // التحقق من انتهاء صلاحية الرابط (30 يوم)
        if ($subscriber->created_at->addDays(30)->isPast()) {
            abort(410, 'انتهت صلاحية رابط التحميل');
        }

        // مسار ملف خارطة الطريق
        $filePath = storage_path('app/downloads/roadmap.pdf');

        if (!file_exists($filePath)) {
            abort(404, 'الملف غير موجود');
        }

        // تسجيل عملية التحميل
        $subscriber->increment('download_count');
        $subscriber->update(['last_download' => now()]);

        // إرجاع الملف للتحميل
        return Response::download($filePath, 'خارطة-الطريق-للربح-من-انستجرام.pdf');
    }

    public function downloadBook($token)
    {
        // البحث عن البيع باستخدام الـ token
        $sale = Sale::where('download_token', $token)->first();

        if (!$sale) {
            abort(404, 'رابط التحميل غير صحيح أو منتهي الصلاحية');
        }

        // التحقق من انتهاء صلاحية الرابط (30 يوم)
        if ($sale->created_at->addDays(30)->isPast()) {
            abort(410, 'انتهت صلاحية رابط التحميل');
        }

        // مسار ملف الكتاب
        $filePath = storage_path('app/downloads/wealth-book.pdf');

        if (!file_exists($filePath)) {
            abort(404, 'الملف غير موجود');
        }

        // تسجيل عملية التحميل
        $sale->increment('download_count');
        $sale->update(['last_download' => now()]);

        // إرجاع الملف للتحميل
        return Response::download($filePath, 'اصنع-ثروتك-الرقمية-من-الانستجرام.pdf');
    }
}
