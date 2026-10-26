@extends('layouts.app')

@section('tieu-de', 'Quản trị – Xử lý lịch hẹn của ca')
@section('active', 'qt-ca')

@section('noi-dung')
<div class="khung">
    <a href="{{ route('qt.ca') }}" class="small">← Quay lại danh sách ca</a>
    <h2 class="mt-2">Ca {{ $ca->ten_ca }} ngày {{ \Carbon\Carbon::parse($ca->ngay_lam)->format('d/m/Y') }}</h2>
    <p class="text-secondary">Bác sĩ {{ $ca->ten_bs }} – {{ $ca->ten_phong }}</p>

    @if (session('thanh_cong'))
        <div class="alert alert-success py-2">{{ session('thanh_cong') }}</div>
    @endif
    @if (session('loi'))
        <div class="alert alert-danger py-2">{{ session('loi') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger py-2">@foreach ($errors->all() as $loi)<div>{{ $loi }}</div>@endforeach</div>
    @endif

    @forelse ($lichHen as $lh)
        <div class="border rounded p-3 mb-3 bg-white">
            <div class="fw-semibold">{{ $lh->ho_ten }} – {{ substr($lh->gio_bat_dau, 0, 5) }} đến {{ substr($lh->gio_ket_thuc, 0, 5) }}</div>
            <div class="small text-secondary mb-2">
                Mã lịch hẹn: {{ $lh->ma_lich_hen }}
                @if ($lh->so_dien_thoai) · SĐT: {{ $lh->so_dien_thoai }}@endif
                @if (!$lh->ma_tk) · <span class="text-danger">Hồ sơ chưa có tài khoản, không gửi được thông báo trên website</span>@endif
            </div>

            <div class="row g-2">
                <div class="col-lg-6">
                    <form method="POST" action="{{ route('qt.lich-hen.doi', $lh->ma_lich_hen) }}" class="d-flex gap-2">
                        @csrf
                        <select name="ma_khung_gio_moi" class="form-select form-select-sm" required>
                            <option value="">Đổi sang khung giờ khác của bác sĩ</option>
                            @foreach ($khungMoi as $km)
                                <option value="{{ $km->ma_khung_gio }}">
                                    {{ \Carbon\Carbon::parse($km->ngay_lam)->format('d/m/Y') }} {{ substr($km->gio_bat_dau, 0, 5) }}–{{ substr($km->gio_ket_thuc, 0, 5) }} (còn {{ $km->so_luot_toi_da - $km->da_dat }})
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-chinh btn-sm text-nowrap">Đổi lịch</button>
                    </form>
                </div>
                <div class="col-lg-6">
                    <form method="POST" action="{{ route('qt.lich-hen.huy', $lh->ma_lich_hen) }}" class="d-flex gap-2"
                          onsubmit="return confirm('Bạn chắc chắn muốn hủy lịch hẹn này?');">
                        @csrf
                        <input type="text" name="ly_do" class="form-control form-control-sm" placeholder="Lý do hủy (không bắt buộc)">
                        <button type="submit" class="btn btn-outline-danger btn-sm text-nowrap">Hủy lịch</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-secondary mb-0">Ca này không còn lịch hẹn ở trạng thái Đã đặt.</p>
    @endforelse
</div>
@endsection