@extends('admin.layout')

@section('title', 'الإعدادات')
@section('page-title', 'إعدادات الصفحة')
@section('page-description', 'تحديث روابط الهدايا والكتب والأسعار')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-cog me-2"></i>
                    إعدادات صفحة الهبوط
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    
                    <!-- Free Gift Settings -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-gift me-2"></i>
                            إعدادات الهدية المجانية
                        </h6>
                        
                        <div class="mb-3">
                            <label for="free_gift_link" class="form-label">رابط الهدية المجانية (PDF)</label>
                            <input type="url" class="form-control" id="free_gift_link" name="free_gift_link" 
                                   value="{{ old('free_gift_link', $settings['free_gift_link'] ?? '') }}" 
                                   placeholder="https://drive.google.com/file/d/..." required>
                            <div class="form-text">رابط تحميل ملف PDF للهدية المجانية (Google Drive, Dropbox, إلخ)</div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Book Settings -->
                    <div class="mb-4">
                        <h6 class="text-success mb-3">
                            <i class="fas fa-book me-2"></i>
                            إعدادات الكتاب المدفوع
                        </h6>
                        
                        <div class="mb-3">
                            <label for="book_purchase_link" class="form-label">رابط شراء الكتاب</label>
                            <input type="url" class="form-control" id="book_purchase_link" name="book_purchase_link" 
                                   value="{{ old('book_purchase_link', $settings['book_purchase_link'] ?? '') }}" 
                                   placeholder="https://gumroad.com/l/..." required>
                            <div class="form-text">رابط صفحة الدفع للكتاب (Gumroad, PayHip, Stripe, إلخ)</div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="book_original_price" class="form-label">السعر الأصلي ($)</label>
                                    <input type="number" step="0.01" class="form-control" id="book_original_price" name="book_original_price" 
                                           value="{{ old('book_original_price', $settings['book_original_price'] ?? '19.90') }}" 
                                           placeholder="19.90" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="book_sale_price" class="form-label">سعر الخصم ($)</label>
                                    <input type="number" step="0.01" class="form-control" id="book_sale_price" name="book_sale_price" 
                                           value="{{ old('book_sale_price', $settings['book_sale_price'] ?? '9.90') }}" 
                                           placeholder="9.90" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>ملاحظة:</strong> سيتم عرض السعر الأصلي مشطوباً وسعر الخصم بجانبه في صفحة الهبوط.
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Preview Section -->
                    <div class="mb-4">
                        <h6 class="text-warning mb-3">
                            <i class="fas fa-eye me-2"></i>
                            معاينة الأسعار
                        </h6>
                        
                        <div class="bg-light p-3 rounded">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="text-decoration-line-through text-muted me-3" id="preview_original_price">
                                    ${{ $settings['book_original_price'] ?? '19.90' }}
                                </span>
                                <span class="h4 text-success mb-0" id="preview_sale_price">
                                    ${{ $settings['book_sale_price'] ?? '9.90' }}
                                </span>
                            </div>
                            <div class="text-center mt-2">
                                <small class="text-muted">هكذا ستظهر الأسعار في صفحة الهبوط</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i>
                            حفظ التغييرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Instructions Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-question-circle me-2"></i>
                    تعليمات الاستخدام
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">رابط الهدية المجانية</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>ارفع ملف PDF إلى Google Drive</li>
                            <li><i class="fas fa-check text-success me-2"></i>اجعل الملف قابل للمشاهدة للجميع</li>
                            <li><i class="fas fa-check text-success me-2"></i>انسخ رابط المشاركة</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-success">رابط شراء الكتاب</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>أنشئ منتج في Gumroad أو PayHip</li>
                            <li><i class="fas fa-check text-success me-2"></i>اربط حساب الدفع (PayPal/Stripe)</li>
                            <li><i class="fas fa-check text-success me-2"></i>انسخ رابط صفحة الشراء</li>
                        </ul>
                    </div>
                </div>
                
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>مهم:</strong> تأكد من اختبار الروابط قبل حفظها للتأكد من عملها بشكل صحيح.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Update price preview in real-time
    document.getElementById('book_original_price').addEventListener('input', function() {
        document.getElementById('preview_original_price').textContent = '$' + this.value;
    });
    
    document.getElementById('book_sale_price').addEventListener('input', function() {
        document.getElementById('preview_sale_price').textContent = '$' + this.value;
    });
    
    // Validate URLs
    function validateUrl(input) {
        const url = input.value;
        if (url && !url.match(/^https?:\/\/.+/)) {
            input.setCustomValidity('يرجى إدخال رابط صحيح يبدأ بـ http:// أو https://');
        } else {
            input.setCustomValidity('');
        }
    }
    
    document.getElementById('free_gift_link').addEventListener('input', function() {
        validateUrl(this);
    });
    
    document.getElementById('book_purchase_link').addEventListener('input', function() {
        validateUrl(this);
    });
</script>
@endpush

