<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    public function index()
    {
        try {
            // Get settings for the landing page
            $settings = Setting::pluck('value', 'key')->toArray();
        } catch (\Exception $e) {
            // If database connection fails, use default settings
            $settings = [];
        }

        return view('landing', compact('settings'));
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        try {
            // Generate unique download token
            $downloadToken = Str::random(32);

            try {
                // Try to save subscriber to database
                $subscriber = Subscriber::create([
                    'email' => $request->email,
                    'subscribed_at' => now(),
                    'download_token' => $downloadToken
                ]);

                // Send welcome email with free gift
                $this->sendWelcomeEmail($subscriber->email, $downloadToken);

                // Send sales email after a delay (you can use queues for this)
                $this->sendSalesEmail($subscriber->email);

            } catch (\Exception $dbError) {
                // If database is not available, just log the email
                \Log::info("New subscription (DB unavailable): {$request->email}");
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم الاشتراك بنجاح! تفقد بريدك الإلكتروني.'
                ]);
            }

            return back()->with('success', 'تم الاشتراك بنجاح! تفقد بريدك الإلكتروني.');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ، يرجى المحاولة مرة أخرى'
                ], 500);
            }

            return back()->with('error', 'حدث خطأ، يرجى المحاولة مرة أخرى');
        }
    }

    private function sendWelcomeEmail($email, $downloadToken)
    {
        // Create download link
        $downloadLink = route('download.roadmap', ['token' => $downloadToken]);

        try {
            // Send welcome email with free gift
            Mail::send('emails.welcome', ['downloadLink' => $downloadLink], function($message) use ($email) {
                $message->to($email)
                        ->subject('🎁 هديتك المجانية: خارطة طريق الربح من الإنستجرام');
            });

            \Log::info("Welcome Email sent successfully to: {$email}");
        } catch (\Exception $e) {
            \Log::error("Failed to send welcome email to {$email}: " . $e->getMessage());
        }
    }

    private function sendSalesEmail($email)
    {
        try {
            // Get book purchase link from settings
            $bookPurchaseLink = Setting::where('key', 'book_purchase_link')->value('value') ?? '#';
        } catch (\Exception $e) {
            // Default link if database is unavailable
            $bookPurchaseLink = '#';
        }

        try {
            // Send sales email with delay (using queues in production)
            Mail::later(now()->addMinutes(5), 'emails.sales', ['bookPurchaseLink' => $bookPurchaseLink], function($message) use ($email) {
                $message->to($email)
                        ->subject('🚀 خطوتك التالية نحو الثراء الرقمي');
            });

            \Log::info("Sales Email scheduled successfully for: {$email}");
        } catch (\Exception $e) {
            \Log::error("Failed to schedule sales email for {$email}: " . $e->getMessage());
        }
    }
}
