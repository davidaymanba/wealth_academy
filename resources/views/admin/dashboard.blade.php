@extends('admin.layout')

@section('title', 'الرئيسية')
@section('page-title', 'لوحة التحكم الرئيسية')
@section('page-description', 'نظرة عامة على أداء الموقع والإحصائيات')

@section('content')
<div class="row mb-4">
    <!-- Statistics Cards -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number text-primary">{{ number_format($totalSubscribers) }}</div>
                    <div class="stats-label">إجمالي المشتركين</div>
                </div>
                <div class="stats-icon text-primary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number text-success">{{ number_format($totalSales) }}</div>
                    <div class="stats-label">عدد المبيعات</div>
                </div>
                <div class="stats-icon text-success">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number text-warning">${{ number_format($totalRevenue, 2) }}</div>
                    <div class="stats-label">إجمالي المبيعات</div>
                </div>
                <div class="stats-icon text-warning">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number text-info">{{ $conversionRate }}%</div>
                    <div class="stats-label">معدل التحويل</div>
                </div>
                <div class="stats-icon text-info">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-area me-2"></i>
                    المشتركون والمبيعات (آخر 30 يوم)
                </h5>
            </div>
            <div class="card-body">
                <canvas id="statsChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2"></i>
                    آخر النشاطات
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($recentSubscribers->take(5) as $subscriber)
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="fw-bold">مشترك جديد</div>
                                    <small class="text-muted">{{ $subscriber->email }}</small>
                                    <br>
                                    <small class="text-muted">{{ $subscriber->subscribed_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p>لا توجد نشاطات حديثة</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Subscribers -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    المشتركون الجدد
                </h5>
                <a href="{{ route('admin.subscribers') }}" class="btn btn-outline-primary btn-sm">
                    عرض الكل
                </a>
            </div>
            <div class="card-body">
                @if($recentSubscribers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>البريد الإلكتروني</th>
                                    <th>تاريخ الاشتراك</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentSubscribers->take(5) as $subscriber)
                                    <tr>
                                        <td>{{ $subscriber->email }}</td>
                                        <td>{{ $subscriber->subscribed_at->format('Y-m-d H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-user-plus fa-2x mb-2"></i>
                        <p>لا يوجد مشتركون جدد</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Recent Sales -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>
                    المبيعات الحديثة
                </h5>
                <a href="{{ route('admin.sales') }}" class="btn btn-outline-primary btn-sm">
                    عرض الكل
                </a>
            </div>
            <div class="card-body">
                @if($recentSales->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>العميل</th>
                                    <th>المبلغ</th>
                                    <th>التاريخ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentSales->take(5) as $sale)
                                    <tr>
                                        <td>{{ $sale->customer_name }}</td>
                                        <td>${{ number_format($sale->amount, 2) }}</td>
                                        <td>{{ $sale->purchased_at->format('Y-m-d H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                        <p>لا توجد مبيعات حديثة</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Chart.js configuration
    const ctx = document.getElementById('statsChart').getContext('2d');
    const chartData = @json($dailyStats);
    
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('ar-SA', { month: 'short', day: 'numeric' });
            }),
            datasets: [{
                label: 'المشتركون',
                data: chartData.map(item => item.subscribers),
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'المبيعات',
                data: chartData.map(item => item.sales),
                borderColor: '#e74c3c',
                backgroundColor: 'rgba(231, 76, 60, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            family: 'Cairo'
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            family: 'Cairo'
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            family: 'Cairo'
                        }
                    }
                }
            }
        }
    });
</script>
@endpush

