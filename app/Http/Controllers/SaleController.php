<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class SaleController extends Controller
{
    /**
     * Handle webhook from payment gateway
     */
    public function webhook(Request $request)
    {
        // Validate the webhook data
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|string',
            'customer_name' => 'required|string',
            'customer_email' => 'required|email',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Invalid data'], 400);
        }

        // Only process successful payments
        if ($request->status !== 'completed' && $request->status !== 'success') {
            return response()->json(['message' => 'Payment not completed'], 200);
        }

        try {
            // Check if sale already exists
            $existingSale = Sale::where('order_id', $request->order_id)->first();

            if (!$existingSale) {
                // Create new sale record
                Sale::create([
                    'order_id' => $request->order_id,
                    'customer_name' => $request->customer_name,
                    'customer_email' => $request->customer_email,
                    'amount' => $request->amount,
                    'purchased_at' => now()
                ]);

                // Send thank you email (optional)
                $this->sendThankYouEmail($request->customer_email, $request->customer_name);

                \Log::info("New sale recorded: Order ID {$request->order_id}, Amount: {$request->amount}");
            }

            return response()->json(['message' => 'Webhook processed successfully'], 200);

        } catch (\Exception $e) {
            \Log::error("Failed to process sale webhook: " . $e->getMessage());
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    /**
     * Manual sale entry (for admin)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|string|unique:sales,order_id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'amount' => 'required|numeric|min:0'
        ], [
            'order_id.required' => 'رقم الطلب مطلوب',
            'order_id.unique' => 'رقم الطلب موجود مسبقاً',
            'customer_name.required' => 'اسم العميل مطلوب',
            'customer_email.required' => 'بريد العميل مطلوب',
            'customer_email.email' => 'بريد العميل غير صحيح',
            'amount.required' => 'المبلغ مطلوب',
            'amount.numeric' => 'المبلغ يجب أن يكون رقم'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            Sale::create([
                'order_id' => $request->order_id,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'amount' => $request->amount,
                'purchased_at' => now()
            ]);

            return back()->with('success', 'تم إضافة المبيعة بنجاح');

        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء إضافة المبيعة');
        }
    }

    /**
     * Delete a sale
     */
    public function destroy($id)
    {
        try {
            $sale = Sale::findOrFail($id);
            $sale->delete();

            return back()->with('success', 'تم حذف المبيعة بنجاح');

        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء حذف المبيعة');
        }
    }

    /**
     * Send thank you email to customer
     */
    private function sendThankYouEmail($email, $name)
    {
        try {
            // You can create a thank you email template
            \Log::info("Thank you email sent to: {$email}");

            // In production, you would send an actual email:
            /*
            Mail::send('emails.thank_you', ['name' => $name], function($message) use ($email) {
                $message->to($email)
                        ->subject('شكراً لك على شرائك من أكاديمية الثراء');
            });
            */

        } catch (\Exception $e) {
            \Log::error("Failed to send thank you email to {$email}: " . $e->getMessage());
        }
    }
}
