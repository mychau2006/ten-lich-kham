@extends('layouts.app')

@section('tieu-de', 'Quản trị – Ca làm việc')
@section('active', 'qt-ca')

@section('noi-dung')
<div class="khung">
    <h2>Ca làm việc sắp tới</h2>
    <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
            <thead class="table-light">
                <tr><th>Ngày</th><th>Ca</th><th>Bác sĩ</th><th>Phòng khám</th><th>Lịch hẹn đã đặt</th><th>Thao tác</th></tr>
            </thead>
            <tbody>
            @forelse ($ds as $r)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($r->ngay_lam)->format('d/m/Y') }}</td>
                    <td>{{ $r->ten_ca }}</td>
                    <td>{{ $r->ho_ten }}</td>
                    <td>{{ $r->ten_phong }}</td>
                    <td>{{ $r->so_lich_hen }}</td>
                    <td><a href="{{ route('qt.ca.chi-tiet', $r->ma_lich) }}" class="btn btn-sm btn-outline-primary">Xử lý lịch hẹn</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-secondary">Chưa có ca làm việc sắp tới.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p class="small text-secondary mb-0">Ca đã có lịch hẹn phải xử lý qua thao tác đổi hoặc hủy lịch hẹn (có thông báo tới bệnh nhân) trước khi thay đổi ca.</p>
</div>
@endsection