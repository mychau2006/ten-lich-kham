import re
import threading
from concurrent.futures import ThreadPoolExecutor
from getpass import getpass
from urllib.parse import urljoin

import requests

# Website Laravel local
BASE_URL = input("Nhap URL website [http://127.0.0.1:8000]: ").strip()
if not BASE_URL:
    BASE_URL = "http://127.0.0.1:8000"
BASE_URL = BASE_URL.rstrip("/") + "/"

LOGIN_PATH = "dang-nhap"
BOOKING_PATH = "dat-lich"

barrier = threading.Barrier(2)


def extract_csrf(html):
    """Lay CSRF token tu meta tag hoac input hidden trong form Laravel."""
    patterns = [
        r'<meta[^>]+name=["\']csrf-token["\'][^>]+content=["\']([^"\']+)["\']',
        r'<input[^>]+name=["\']_token["\'][^>]+value=["\']([^"\']+)["\']',
    ]
    for pattern in patterns:
        match = re.search(pattern, html, re.I)
        if match:
            return match.group(1)
    return None


def login(phone, password):
    session = requests.Session()
    session.headers.update({
        "User-Agent": "Laravel-Concurrency-Test/1.0",
        "Accept": "text/html,application/xhtml+xml",
    })

    login_url = urljoin(BASE_URL, LOGIN_PATH)
    page = session.get(login_url, timeout=20)
    page.raise_for_status()

    token = extract_csrf(page.text)
    if not token:
        raise RuntimeError(
            "Khong tim thay CSRF token tren trang dang nhap. "
            "Kiem tra form dang nhap co @csrf hay khong."
        )

    response = session.post(
        login_url,
        data={
            "_token": token,
            "so_dien_thoai": phone,
            "mat_khau": password,
        },
        allow_redirects=True,
        timeout=30,
    )

    # Trang đăng nhập trả về chính nó thường là đăng nhập thất bại.
    if response.url.rstrip("/").endswith("/" + LOGIN_PATH):
        raise RuntimeError(
            "Dang nhap that bai. Kiem tra tai khoan, mat khau va vai_tro benh_nhan."
        )

    return session


def form_token(session, path):
    page_url = urljoin(BASE_URL, path.lstrip("/"))
    response = session.get(page_url, allow_redirects=True, timeout=20)
    response.raise_for_status()

    token = extract_csrf(response.text)
    if not token:
        raise RuntimeError(
            f"Khong tim thay CSRF token tai {page_url}. "
            "Kiem tra form co @csrf hoac meta csrf-token."
        )
    return token


def submit_booking(phone, password, ma_bn, ma_khung_gio):
    session = login(phone, password)
    token = form_token(session, BOOKING_PATH)

    barrier.wait()

    response = session.post(
        urljoin(BASE_URL, BOOKING_PATH),
        data={
            "_token": token,
            "ma_bn": ma_bn,
            "ma_khung_gio": ma_khung_gio,
        },
        allow_redirects=True,
        timeout=60,
    )
    return summarize("DAT LICH", response)


def submit_change(phone, password, ma_lich_hen, ma_khung_gio_moi):
    session = login(phone, password)
    path = f"lich-hen/{ma_lich_hen}/doi"
    token = form_token(session, path)

    barrier.wait()

    # Route đổi lịch dùng PUT; Laravel nhận qua _method=PUT trong POST.
    response = session.post(
        urljoin(BASE_URL, path),
        data={
            "_token": token,
            "_method": "PUT",
            "ma_khung_gio": ma_khung_gio_moi,
        },
        allow_redirects=True,
        timeout=60,
    )
    return summarize("DOI LICH", response)


def summarize(label, response):
    html = response.text or ""

    # Lấy thông báo flash phổ biến trong Blade/Bootstrap.
    messages = []
    patterns = [
        r'<div[^>]*class=["\'][^"\']*alert[^"\']*["\'][^>]*>(.*?)</div>',
        r'<div[^>]*class=["\'][^"\']*invalid-feedback[^"\']*["\'][^>]*>(.*?)</div>',
    ]
    for pattern in patterns:
        for item in re.findall(pattern, html, re.I | re.S):
            clean = re.sub(r"<[^>]+>", " ", item)
            clean = re.sub(r"\s+", " ", clean).strip()
            if clean and clean not in messages:
                messages.append(clean)

    return {
        "loai": label,
        "http": response.status_code,
        "url_cuoi": response.url,
        "thong_bao": " | ".join(messages) if messages else
            "Khong trich xuat duoc thong bao tu HTML; can doi chieu DB.",
    }


def run_two(task_a, task_b):
    global barrier
    barrier = threading.Barrier(2)
    with ThreadPoolExecutor(max_workers=2) as executor:
        # task_a/task_b co dang (ham, tuple_tham_so).
        # Phai tach tuple tham so khi goi submit, tranh truyen ca tuple
        # thanh mot tham so duy nhat cho submit_booking().
        future_a = executor.submit(task_a[0], *task_a[1])
        future_b = executor.submit(task_b[0], *task_b[1])
        results = []
        for future in (future_a, future_b):
            try:
                results.append(future.result())
            except Exception as exc:
                results.append({"loi": str(exc)})
    print("\n===== KET QUA GUI YEU CAU =====")
    for result in results:
        for key, value in result.items():
            print(f"{key}: {value}")
        print("------------------------------")
    print("Luu y: HTTP 200 co the la trang sau redirect, khong dong nghia thao tac thanh cong.")


def ask_account(label):
    print(f"\n--- Tai khoan {label} (vai_tro benh_nhan) ---")
    phone = input("So dien thoai: ").strip()
    password = getpass("Mat khau: ")
    ma_bn = input("Ma ho so benh nhan (ma_bn): ").strip()
    return phone, password, ma_bn


def main():
    print("\nCHON KICH BAN:")
    print("1 - K1: Hai tai khoan khac nhau tranh 1 luot")
    print("2 - K2: Mot benh nhan gui 2 yeu cau cung khung gio")
    print("3 - K3: Mot benh nhan gui 2 yeu cau vao 2 khung gio chong lan")
    print("4 - K4: Vua dat lich moi vua doi lich sang khung gio chong lan")
    choice = input("Nhap 1/2/3/4: ").strip()

    if choice == "1":
        a = ask_account("A")
        b = ask_account("B")
        slot = input("Ma khung gio chi con dung 1 luot: ").strip()
        tasks = (
            (submit_booking, (*a[:2], a[2], slot)),
            (submit_booking, (*b[:2], b[2], slot)),
        )

    elif choice == "2":
        a = ask_account("A")
        slot = input("Ma khung gio muon dat: ").strip()
        tasks = (
            (submit_booking, (*a[:2], a[2], slot)),
            (submit_booking, (*a[:2], a[2], slot)),
        )

    elif choice == "3":
        a = ask_account("A")
        slot1 = input("Ma khung gio thu nhat: ").strip()
        slot2 = input("Ma khung gio thu hai (chong lan, khac bac si): ").strip()
        if slot1 == slot2:
            raise SystemExit("Hai ma khung gio phai khac nhau.")
        tasks = (
            (submit_booking, (*a[:2], a[2], slot1)),
            (submit_booking, (*a[:2], a[2], slot2)),
        )

    elif choice == "4":
        a = ask_account("A")
        ma_lich = input("Ma lich hen hien tai can doi: ").strip()
        slot_moi = input("Ma khung gio muon doi sang: ").strip()
        slot_dat = input("Ma khung gio muon dat moi (chong lan voi khung gio doi): ").strip()
        if slot_moi == slot_dat:
            raise SystemExit("Khung gio doi va khung gio dat moi phai la hai ma khac nhau.")
        tasks = (
            (submit_change, (*a[:2], ma_lich, slot_moi)),
            (submit_booking, (*a[:2], a[2], slot_dat)),
        )

    else:
        raise SystemExit("Lua chon khong hop le.")

    print("\nScript se gui 2 yeu cau gan nhu dong thoi.")
    confirm = input("Da sao luu DB va dang dung du lieu kiem thu? (GO de chay): ").strip()
    if confirm != "GO":
        print("Da huy, khong gui yeu cau.")
        return

    run_two(*tasks)


if __name__ == "__main__":
    main()
