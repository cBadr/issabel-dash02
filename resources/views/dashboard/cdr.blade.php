@extends('layouts.app')

@section('title', 'سجل المكالمات (CDR)')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('cdr.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="start_date" class="form-label">من تاريخ</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">إلى تاريخ</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3">
                <label for="disposition" class="form-label">الحالة</label>
                <select class="form-select" id="disposition" name="disposition">
                    <option value="">الكل</option>
                    <option value="ANSWERED" {{ request('disposition') == 'ANSWERED' ? 'selected' : '' }}>مكالمة مجابة</option>
                    <option value="NO ANSWER" {{ request('disposition') == 'NO ANSWER' ? 'selected' : '' }}>لم يتم الرد</option>
                    <option value="BUSY" {{ request('disposition') == 'BUSY' ? 'selected' : '' }}>مشغول</option>
                    <option value="FAILED" {{ request('disposition') == 'FAILED' ? 'selected' : '' }}>فشل الاتصال</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>التاريخ والوقت</th>
                        <th>المصدر (Source)</th>
                        <th>الوجهة (Destination)</th>
                        <th>الحالة</th>
                        <th>المدة (ثانية)</th>
                        <th>التسجيل</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cdrs as $cdr)
                    <tr>
                        <td>{{ $cdr->calldate }}</td>
                        <td>{{ $cdr->src }}</td>
                        <td>{{ $cdr->dst }}</td>
                        <td>
                            @if($cdr->disposition == 'ANSWERED')
                                <span class="badge bg-success">مجابة</span>
                            @elseif($cdr->disposition == 'NO ANSWER')
                                <span class="badge bg-warning text-dark">لم يتم الرد</span>
                            @elseif($cdr->disposition == 'BUSY')
                                <span class="badge bg-danger">مشغول</span>
                            @else
                                <span class="badge bg-secondary">{{ $cdr->disposition }}</span>
                            @endif
                        </td>
                        <td>{{ $cdr->billsec }}</td>
                        <td>
                            @if(!empty($cdr->recordingfile))
                                <audio controls preload="none" style="height: 30px; width: 200px;">
                                    <source src="/monitor/{{ date('Y/m/d/', strtotime($cdr->calldate)) . $cdr->recordingfile }}" type="audio/wav">
                                    Your browser does not support the audio element.
                                </audio>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">لا توجد سجلات مكالمات تطابق بحثك.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $cdrs->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
