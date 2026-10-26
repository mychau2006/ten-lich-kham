@extends('layouts.app')

@section('tieu-de', 'Thông báo')
@section('active', 'thong-bao')

@section('noi-dung')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Thông báo</h2>
            <p class="text-secondary mb-0">
                Theo dõi các thông tin liên quan đến lịch khám của bạn.
            </p>
        </div>
    </div>

    @if (session('thanh_cong'))
        <div class="alert alert-success">
            {{ session('thanh_cong') }}
        </div>
    @endif

    @if ($ds->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-bell text-secondary"
                   style="font-size: 42px;"></i>
                <h5 class="mt-3">Chưa có thông báo</h5>
                <p class="text-secondary mb-0">
                    Khi có thay đổi liên quan đến lịch khám,
                    thông báo sẽ hiển thị tại đây.
                </p>
            </div>
        </div>
    @else
        @foreach ($ds as $tb)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="text-primary">
                            <i class="bi bi-bell-fill"
                               style="font-size: 24px;"></i>
                        </div>

                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between
                                        align-items-start gap-2 flex-wrap">
                                <h5 class="fw-bold mb-1">
                                    {{ $tb->tieu_de }}
                                </h5>

                                @if (!(bool) $tb->da_doc)
                                    <span class="badge text-bg-primary">
                                        Mới
                                    </span>
                                @endif
                            </div>

                            <p class="mb-2" style="white-space: pre-line;">
                                {{ $tb->noi_dung }}
                            </p>

                            <small class="text-secondary">
                                <i class="bi bi-clock me-1"></i>
                                {{ \Carbon\Carbon::parse($tb->thoi_diem)->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    <a href="{{ route('lich-hen') }}"
       class="btn btn-outline-primary mt-2">
        <i class="bi bi-calendar-check me-1"></i>
        Xem lịch khám của tôi
    </a>
</div>
@endsection
