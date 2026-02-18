@extends('layouts.app')

@section('title', 'لوحة التحكم الرئيسية')

@section('content')
<div class="row">
    <!-- Total Calls -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">إجمالي المكالمات</h6>
                        <h2 class="mt-2 mb-0">{{ number_format($stats['total']) }}</h2>
                    </div>
                    <i class="fas fa-phone fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Answered Calls -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">المكالمات المجابة</h6>
                        <h2 class="mt-2 mb-0">{{ number_format($stats['answered']) }}</h2>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Missed Calls -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-danger h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">المكالمات المفقودة</h6>
                        <h2 class="mt-2 mb-0">{{ number_format($stats['missed']) }}</h2>
                    </div>
                    <i class="fas fa-times-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Duration -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">مدة المكالمات (دقيقة)</h6>
                        <h2 class="mt-2 mb-0">{{ number_format($stats['duration'] / 60, 1) }}</h2>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">إجراء مكالمة سريعة</h5>
            </div>
            <div class="card-body">
                <form id="quickCallForm">
                    @csrf
                    <div class="mb-3">
                        <label for="extension" class="form-label">رقم التحويلة (Extension)</label>
                        <input type="text" class="form-control" id="extension" name="extension" placeholder="مثال: 101" required>
                    </div>
                    <div class="mb-3">
                        <label for="destination" class="form-label">الرقم المراد الاتصال به</label>
                        <input type="text" class="form-control" id="destination" name="destination" placeholder="مثال: 0512345678" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-phone me-2"></i> اتصال
                    </button>
                </form>
                <div id="callStatus" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">آخر النشاطات</h5>
            </div>
            <div class="card-body">
                <p class="text-muted text-center py-5">لا توجد نشاطات حديثة لعرضها حالياً.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $('#quickCallForm').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button');
        var status = $('#callStatus');

        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> جاري الاتصال...');
        status.html('');

        $.ajax({
            url: "{{ route('call.make') }}",
            method: "POST",
            data: form.serialize(),
            success: function(response) {
                status.html('<div class="alert alert-success">' + response.message + '</div>');
                btn.prop('disabled', false).html('<i class="fas fa-phone me-2"></i> اتصال');
            },
            error: function(xhr) {
                var msg = xhr.responseJSON ? xhr.responseJSON.message : 'حدث خطأ غير معروف';
                status.html('<div class="alert alert-danger">' + msg + '</div>');
                btn.prop('disabled', false).html('<i class="fas fa-phone me-2"></i> اتصال');
            }
        });
    });
</script>
@endpush
@endsection
