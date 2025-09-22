@extends('admin.layout')

@section('title', 'المشتركون')
@section('page-title', 'إدارة المشتركين')
@section('page-description', 'عرض وإدارة قائمة المشتركين في النشرة البريدية')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    قائمة المشتركين ({{ $subscribers->total() }})
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.subscribers.export') }}" class="btn btn-success">
                        <i class="fas fa-download me-2"></i>
                        تصدير CSV
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Search Form -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form method="GET" action="{{ route('admin.subscribers') }}">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="البحث بالبريد الإلكتروني..." value="{{ request('search') }}">
                                <button class="btn btn-outline-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('admin.subscribers') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                @if($subscribers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>تاريخ الاشتراك</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subscribers as $index => $subscriber)
                                    <tr>
                                        <td>{{ ($subscribers->currentPage() - 1) * $subscribers->perPage() + $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                                {{ $subscriber->email }}
                                            </div>
                                        </td>
                                        <td>
                                            <div>{{ $subscriber->subscribed_at->format('Y-m-d H:i:s') }}</div>
                                            <small class="text-muted">{{ $subscriber->subscribed_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSubscriber({{ $subscriber->id }}, '{{ $subscriber->email }}')">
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
                        {{ $subscribers->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-user-plus fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">لا يوجد مشتركون</h5>
                        @if(request('search'))
                            <p class="text-muted">لم يتم العثور على نتائج للبحث "{{ request('search') }}"</p>
                            <a href="{{ route('admin.subscribers') }}" class="btn btn-primary">عرض جميع المشتركين</a>
                        @else
                            <p class="text-muted">لم يقم أحد بالاشتراك في النشرة البريدية بعد</p>
                        @endif
                    </div>
                @endif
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
                <p>هل أنت متأكد من حذف المشترك <strong id="subscriberEmail"></strong>؟</p>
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
    function deleteSubscriber(id, email) {
        document.getElementById('subscriberEmail').textContent = email;
        document.getElementById('deleteForm').action = `/admin/subscribers/${id}`;
        
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>
@endpush

