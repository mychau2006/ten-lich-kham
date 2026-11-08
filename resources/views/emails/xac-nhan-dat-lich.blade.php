<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận đặt lịch khám</title>
</head>

<body style="margin:0; padding:0; background:#f4f6f8; font-family:Arial, sans-serif; color:#333;">

<div style="max-width:650px; margin:30px auto; background:#ffffff; border-radius:8px; overflow:hidden;">

    <div style="background:#1b5e8a; color:#ffffff; padding:24px;">
        <h2 style="margin:0;">Phòng khám Đa khoa</h2>
        <p style="margin:8px 0 0;">Xác nhận đặt lịch khám</p>
    </div>

    <div style="padding:28px;">

        <p>
            Xin chào <strong>{{ $duLieu['ho_ten'] }}</strong>,
        </p>

        <p>
            Lịch hẹn khám của bạn đã được đặt thành công.
        </p>

        <div style="background:#f5f8fb; border:1px solid #e1e7ed; border-radius:6px; padding:18px;">

            <p style="margin:0 0 10px;">
                <strong>Mã lịch hẹn:</strong>
                {{ $duLieu['ma_lich_hen'] }}
            </p>

            <p style="margin:0 0 10px;">
                <strong>Bác sĩ:</strong>
                {{ $duLieu['ten_bac_si'] }}
            </p>

            <p style="margin:0 0 10px;">
                <strong>Ngày khám:</strong>
                {{ $duLieu['ngay_kham'] }}
            </p>

            <p style="margin:0;">
                <strong>Giờ khám:</strong>
                {{ $duLieu['gio_kham'] }}
            </p>

        </div>

        <p style="margin-top:24px;">
            Vui lòng đến phòng khám đúng thời gian đã đặt.
        </p>

        <p>
            Trân trọng,<br>
            <strong>Phòng khám Đa khoa</strong>
        </p>

    </div>

</div>

</body>
</html>