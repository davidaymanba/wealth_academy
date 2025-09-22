<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }
        
        return back()->withErrors([
            'email' => 'البيانات المدخلة غير صحيحة.'
        ]);
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
    
    public function dashboard()
    {
        // Get statistics
        $totalSubscribers = Subscriber::count();
        $totalSales = Sale::count();
        $totalRevenue = Sale::sum('amount');
        $conversionRate = $totalSubscribers > 0 ? round(($totalSales / $totalSubscribers) * 100, 2) : 0;
        
        // Get recent subscribers (last 30 days)
        $recentSubscribers = Subscriber::where('subscribed_at', '>=', Carbon::now()->subDays(30))
            ->orderBy('subscribed_at', 'desc')
            ->take(10)
            ->get();
        
        // Get recent sales (last 30 days)
        $recentSales = Sale::where('purchased_at', '>=', Carbon::now()->subDays(30))
            ->orderBy('purchased_at', 'desc')
            ->take(10)
            ->get();
        
        // Get daily stats for chart (last 30 days)
        $dailyStats = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyStats[] = [
                'date' => $date->format('Y-m-d'),
                'subscribers' => Subscriber::whereDate('subscribed_at', $date)->count(),
                'sales' => Sale::whereDate('purchased_at', $date)->count()
            ];
        }
        
        return view('admin.dashboard', compact(
            'totalSubscribers',
            'totalSales', 
            'totalRevenue',
            'conversionRate',
            'recentSubscribers',
            'recentSales',
            'dailyStats'
        ));
    }
    
    public function subscribers(Request $request)
    {
        $query = Subscriber::query();
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where('email', 'like', '%' . $request->search . '%');
        }
        
        $subscribers = $query->orderBy('subscribed_at', 'desc')->paginate(20);
        
        return view('admin.subscribers', compact('subscribers'));
    }
    
    public function sales(Request $request)
    {
        $query = Sale::query();
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('customer_email', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('order_id', 'like', '%' . $request->search . '%');
            });
        }
        
        $sales = $query->orderBy('purchased_at', 'desc')->paginate(20);
        
        return view('admin.sales', compact('sales'));
    }
    
    public function settings()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        
        return view('admin.settings', compact('settings'));
    }
    
    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'free_gift_link' => 'required|url',
            'book_purchase_link' => 'required|url',
            'book_original_price' => 'required|numeric|min:0',
            'book_sale_price' => 'required|numeric|min:0'
        ], [
            'free_gift_link.required' => 'رابط الهدية المجانية مطلوب',
            'free_gift_link.url' => 'رابط الهدية المجانية غير صحيح',
            'book_purchase_link.required' => 'رابط شراء الكتاب مطلوب',
            'book_purchase_link.url' => 'رابط شراء الكتاب غير صحيح',
            'book_original_price.required' => 'السعر الأصلي للكتاب مطلوب',
            'book_original_price.numeric' => 'السعر الأصلي يجب أن يكون رقم',
            'book_sale_price.required' => 'سعر الخصم مطلوب',
            'book_sale_price.numeric' => 'سعر الخصم يجب أن يكون رقم'
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            // Update or create settings
            $settings = [
                'free_gift_link' => $request->free_gift_link,
                'book_purchase_link' => $request->book_purchase_link,
                'book_original_price' => $request->book_original_price,
                'book_sale_price' => $request->book_sale_price
            ];
            
            foreach ($settings as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
            
            return back()->with('success', 'تم حفظ الإعدادات بنجاح');
            
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء حفظ الإعدادات');
        }
    }
    
    public function exportSubscribers()
    {
        $subscribers = Subscriber::orderBy('subscribed_at', 'desc')->get();
        
        $filename = 'subscribers_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($subscribers) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Add headers
            fputcsv($file, ['الرقم', 'البريد الإلكتروني', 'تاريخ الاشتراك']);
            
            // Add data
            foreach ($subscribers as $index => $subscriber) {
                fputcsv($file, [
                    $index + 1,
                    $subscriber->email,
                    $subscriber->subscribed_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
