<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phòng khám đa khoa</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            color: #263238;
            background: #f4f8fb;
        }

        header {
            background: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e1e8ed;
        }

        header h2 {
            color: #087f8c;
        }

        nav a {
            color: #263238;
            text-decoration: none;
            margin-left: 22px;
        }

        .banner {
            padding: 80px 8%;
            background: #e5f6f7;
            text-align: center;
        }

        .banner h1 {
            color: #087f8c;
            font-size: 36px;
            margin-bottom: 18px;
        }

        .banner p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .button {
            display: inline-block;
            background: #087f8c;
            color: white;
            padding: 13px 24px;
            border-radius: 6px;
            text-decoration: none;
        }

        .content {
            padding: 45px 8%;
            text-align: center;
        }

        .content h2 {
            margin-bottom: 25px;
            color: #087f8c;
        }

        .services {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .service {
            background: white;
            padding: 28px;
            border-radius: 10px;
            width: 250px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .service h3 {
            margin-bottom: 12px;
        }

        footer {
            text-align: center;
            padding: 22px;
            background: white;
            color: #607d8b;
        }

        @media (max-width: 650px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 7px;
            }

            .banner h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h2>Phòng khám đa khoa</h2>
        <nav>
            <a href="/">Trang chủ</a>
            <a href="#dich-vu">Dịch vụ</a>
            <a href="#lien-he">Liên hệ</a>
        </nav>
    </header>

    <section class="banner">
        <h1>Chăm sóc sức khỏe của bạn</h1>
        <p>
            Hỗ trợ tra cứu lịch khám và đặt lịch khám trực tuyến
            thuận tiện cho bệnh nhân.
        </p>
        <a class="button" href="#dich-vu">Tìm hiểu dịch vụ</a>
    </section>

    <section class="content" id="dich-vu">
        <h2>Dịch vụ phòng khám</h2>

        <div class="services">
            <div class="service">
                <h3>Nội tổng quát</h3>
                <p>Khám và tư vấn sức khỏe tổng quát.</p>
            </div>

            <div class="service">
                <h3>Nhi khoa</h3>
                <p>Chăm sóc và theo dõi sức khỏe trẻ em.</p>
            </div>

            <div class="service">
                <h3>Đặt lịch khám</h3>
                <p>Hỗ trợ đặt lịch khám theo khung giờ.</p>
            </div>
        </div>
    </section>

    <footer id="lien-he">
        <p>Website đặt lịch khám phòng khám đa khoa</p>
    </footer>
</body>
</html>
