@extends('admin.layout')

@section('title', 'المبيعات')
@section('page-title', 'إدارة المبيعات')
@section('page-description', 'عرض وإدارة جميع عمليات بيع الكتاب')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>
                    قائمة المبيعات ({{ $sales->total() }})
                </h5>
                <div class="d-flex gap-2">
                    <button class="btn btn-success" onclick="exportSales()">
                        <i class="fas fa-download me-2"></i>
                        تصدير CSV
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Search Form -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form method="GET" action="{{ route('admin.sales') }}">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="البحث برقم الطلب، الاسم، أو البريد الإلكتروني..." value="{{ request('search') }}">
                                <button class="btn btn-outline-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('admin.sales') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                @if($sales->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>رقم الطلب</th>
                                    <th>اسم العميل</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>المبلغ</th>
                                    <th>تاريخ الشراء</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sales as $index => $sale)
                                    <tr>
                                        <td>{{ ($sales->currentPage() - 1) * $sales->perPage() + $index + 1 }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $sale->order_id }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                                {{ $sale->customer_name }}
                                            </div>
                                        </td>
                                        <td>{{ $sale->customer_email }}</td>
                                        <td>
                                            <span class="fw-bold text-success">${{ number_format($sale->amount, 2) }}</span>
                                        </td>
                                        <td>
                                            <div>{{ $sale->purchased_at->format('Y-m-d H:i:s') }}</div>
                                            <small class="text-muted">{{ $sale->purchased_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-info" onclick="viewSaleDetails({{ $sale->id }})">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSale({{ $sale->id }}, '{{ $sale->order_id }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $sales->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">لا توجد مبيعات</h5>
                        @if(request('search'))
                            <p class="text-muted">لم يتم العثور على نتائج للبحث "{{ request('search') }}"</p>
                            <a href="{{ route('admin.sales') }}" class="btn btn-primary">عرض جميع المبيعات</a>
                        @else
                            <p class="text-muted">لم يتم بيع أي كتاب بعد</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Sale Details Modal -->
<div class="modal fade" id="saleDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تفاصيل عملية البيع</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="saleDetailsContent">
                <!-- Sale details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف عملية البيع <strong id="saleOrderId"></strong>؟</p>
                <p class="text-muted">لا يمكن التراجع عن هذا الإجراء.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function viewSaleDetails(saleId) {
        // In a real application, you would fetch sale details via AJAX
        const saleDetailsContent = `
            <div class="row">
                <div class="col-md-6">
                    <h6>معلومات الطلب</h6>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>رقم الطلب:</strong></td>
                            <td>ORD-${saleId}</td>
                        </tr>
                        <tr>
                            <td><strong>حالة الطلب:</strong></td>
                            <td><span class="badge bg-success">مكتمل</span></td>
                        </tr>
                        <tr>
                            <td><strong>طريقة الدفع:</strong></td>
                            <td>بطاقة ائتمان</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6>معلومات العميل</h6>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>الاسم:</strong></td>
                            <td>عميل رقم ${saleId}</td>
                        </tr>
                        <tr>
                            <td><strong>البريد الإلكتروني:</strong></td>
                            <td>customer${saleId}@example.com</td>
                        </tr>
                        <tr>
                            <td><strong>الهاتف:</strong></td>
                            <td>+966 50 123 4567</td>
                        </tr>
                    </table>
                </div>
            </div>
            <hr>
            <h6>تفاصيل المنتج</h6>
            <table class="table">
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>الكمية</th>
                        <th>السعر</th>
                        <th>المجموع</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>اصنع ثروتك الرقمية من الإنستجرام</td>
                        <td>1</td>
                        <td>$9.90</td>
                        <td>$9.90</td>
                    </tr>
                </tbody>
            </table>
        `;
        
        document.getElementById('saleDetailsContent').innerHTML = saleDetailsContent;
        
        const modal = new bootstrap.Modal(document.getElementById('saleDetailsModal'));
        modal.show();
    }
    
    function deleteSale(id, orderId) {
        document.getElementById('saleOrderId').textContent = orderId;
        document.getElementById('deleteForm').action = `/admin/sales/${id}`;
        
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
    
    function exportSales() {
        // In a real application, you would implement CSV export for sales
        alert('سيتم تنفيذ تصدير المبيعات قريباً');
    }
</script>
@endpush

