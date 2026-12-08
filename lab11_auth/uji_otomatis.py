#!/usr/bin/env python3
"""
uji_otomatis.py - Pengujian otomatis aplikasi lab11_auth
(Praktikum 11: Autentikasi dan Manajemen Sesi PHP)

Menggunakan Playwright/Chromium headless: membuka halaman, mengisi form,
menekan tombol, mengirim POST, login/logout, memeriksa session & role,
lalu merekam screenshot + hasil check.

Mencakup 12 skenario pengujian modul (bagian 12) + regresi CRUD/OOP
Praktikum 10 (integrasi base project tetap berjalan).

Cara pakai (dengan Apache + MySQL aktif dan proyek ter-deploy di htdocs):
    python uji_otomatis.py
"""
import os
import re
import datetime
import urllib.parse
import subprocess
from playwright.sync_api import sync_playwright

BASE = "http://localhost/lab11_auth"
HERE = os.path.dirname(os.path.abspath(__file__))
SHOTS = os.path.join(HERE, "screenshots")
MYSQL = r"C:\xampp\mysql\bin\mysql.exe"
DB = "latihan_oop"

os.makedirs(SHOTS, exist_ok=True)

RESULTS = []
ERRORS = []                # error console / JS / pesan PHP
EXPECTED_HTTP_ERROR = []   # URL yang sengaja diuji berstatus 404/403

# Akun uji tetap (dibuat skrip migrasi_praktikum11.sql)
ADMIN_EMAIL = "admin@example.com"
ADMIN_PASS = "rahasia123"
USER_EMAIL = "rafif@campus.ac.id"      # akun lama, hash di-backfill migrasi
USER_PASS = "rahasia123"

# Akun uji unik tiap run (dibersihkan pada awal pengujian)
STAMP = datetime.datetime.now().strftime("%Y%m%d%H%M%S")
UJI1 = "uji.%s@campus.ac.id" % STAMP    # registrasi valid
UJI2 = "uji2.%s@campus.ac.id" % STAMP   # registrasi + injeksi role=admin
UJI_PASS = "rahasia123"


def check(nama, kondisi, detail=""):
    ok = bool(kondisi)
    RESULTS.append((nama, ok, detail))
    print(("PASS  " if ok else "FAIL  ") + nama + (("  | " + detail) if detail else ""))


def ada_error_php(html):
    for tanda in ["Fatal error", "Parse error", "Warning:", "Notice:", "Deprecated:"]:
        if tanda in html:
            return tanda
    return None


def shot(page, nama):
    page.screenshot(path=os.path.join(SHOTS, nama), full_page=True)
    print("      screenshot ->", nama)


def db_query(sql):
    """Jalankan SQL lewat mysql CLI; kembalikan baris, atau None bila gagal."""
    try:
        out = subprocess.run(
            [MYSQL, "-u", "root", "-N", "-B", "-D", DB, "-e", sql],
            capture_output=True, text=True, encoding="utf-8",
            errors="replace", timeout=30,
        )
    except Exception:
        return None
    if out.returncode != 0:
        return None
    return [line for line in out.stdout.splitlines() if line != ""]


def bersihkan_akun_uji():
    """Hapus akun uji run sebelumnya agar email unik & tabel tetap rapi."""
    db_query("DELETE FROM users WHERE email LIKE 'uji%'")


def buat_struktur_direktori_html():
    """Membuat tampilan teks struktur direktori proyek (tanpa .git)."""
    baris = ["lab11_auth/"]

    def langkah(path, prefix):
        entri = sorted(
            [e for e in os.listdir(path) if e != ".git"],
            key=lambda s: (os.path.isfile(os.path.join(path, s)), s.lower()),
        )
        for i, nama in enumerate(entri):
            akhir = i == len(entri) - 1
            cabang = "`-- " if akhir else "|-- "
            full = os.path.join(path, nama)
            baris.append(prefix + cabang + nama + ("/" if os.path.isdir(full) else ""))
            if os.path.isdir(full):
                langkah(full, prefix + ("    " if akhir else "|   "))

    langkah(HERE, "")
    html = """<!DOCTYPE html><html><head><meta charset="utf-8">
<style>body{font-family:Consolas,monospace;font-size:13px;background:#fff;color:#222;padding:16px}
h2{font-family:Segoe UI,Arial;font-size:16px;color:#1a3c6e}</style></head><body>
<h2>Struktur Direktori proyek (output tree)</h2><pre>""" + "\n".join(baris) + "</pre></body></html>"
    path = os.path.join(HERE, "_struktur.html")
    with open(path, "w", encoding="utf-8") as f:
        f.write(html)
    return path


def main():
    with sync_playwright() as p:
        browser = p.chromium.launch()
        page = browser.new_page(viewport={"width": 1280, "height": 900})
        page.on("dialog", lambda d: d.accept())

        def on_console(m):
            if m.type != "error":
                return
            loc = (m.location or {}).get("url", "")
            if "favicon" in m.text or "favicon" in loc:
                return
            if any(loc.startswith(u) for u in EXPECTED_HTTP_ERROR):
                return
            ERRORS.append(m.text + (" @ " + loc if loc else ""))

        page.on("console", on_console)
        page.on("pageerror", lambda e: ERRORS.append(str(e)))
        ctx = page.context

        def post(url, data):
            """POST form-url-encoded seperti browser (bukan JSON)."""
            return ctx.request.post(
                url,
                data=urllib.parse.urlencode(data),
                headers={"content-type": "application/x-www-form-urlencoded"},
            )

        def buka(url):
            resp = page.goto(url, wait_until="networkidle")
            html = page.content()
            err = ada_error_php(html)
            if err:
                ERRORS.append(f"{url} -> {err}")
            return resp, html

        def login(email, password):
            buka(f"{BASE}/auth/login")
            page.fill('input[name="email"]', email)
            page.fill('input[name="password"]', password)
            page.click('button:has-text("Login")')
            page.wait_for_load_state("networkidle")

        def logout():
            buka(f"{BASE}/auth/logout")
            page.wait_for_load_state("networkidle")

        bersihkan_akun_uji()

        # =========================================================
        print("=== 1. Status tamu: beranda, form registrasi & login ===")
        resp, html = buka(f"{BASE}/beranda/index")
        check("Route /beranda/index tanpa index.php (URL rewrite) HTTP 200",
              resp.status == 200, str(resp.status))
        check("Template bersama terpakai (header + sidebar + footer)",
              "Aplikasi Modular PHP" in html and 'class="sidebar"' in html
              and "<footer" in html and html.count("<h1>") == 1)
        check("Beranda menampilkan status 'belum login'",
              "Anda belum login" in html)
        check("Sidebar tamu menampilkan menu Login & Registrasi",
              'href="/lab11_auth/auth/login">Login</a>' in html
              and '>Registrasi</a>' in html)
        check("Sidebar tamu TIDAK menampilkan menu terproteksi",
              ">Tambah Artikel</a>" not in html and ">Dashboard</a>" not in html
              and ">Logout</a>" not in html)
        shot(page, "auth-sidebar-tamu.png")

        resp, html = buka(f"{BASE}/auth/register")
        check("Skenario 1: akses /auth/register menampilkan form registrasi",
              resp.status == 200 and 'name="konfirmasi"' in html, str(resp.status))
        check("Form registrasi memuat nama, email, password, konfirmasi",
              all(x in html for x in ['name="nama"', 'name="email"',
                                      'name="password"', 'name="konfirmasi"']))
        check("Form registrasi TIDAK menyediakan pilihan role",
              'name="role"' not in html)
        shot(page, "auth-register-form.png")

        resp, html = buka(f"{BASE}/auth/login")
        check("Form login menampilkan email + password",
              'name="email"' in html and 'type="password"' in html
              and 'name="password"' in html)
        check("Tautan menukar login <-> registrasi tersedia",
              "auth/register" in html)
        shot(page, "auth-login-form.png")

        # =========================================================
        print("=== 2. Validasi registrasi server-side (skenario 2-5) ===")
        resp = post(f"{BASE}/auth/register", {
            "nama": "", "email": "bukan-email",
            "password": "", "konfirmasi": ""})
        check("Skenario 2: data kosong / email tidak valid ditolak server",
              "Nama dan email yang valid wajib diisi." in resp.text())

        resp = post(f"{BASE}/auth/register", {
            "nama": "Uji Pendek", "email": UJI1,
            "password": "pendek", "konfirmasi": "pendek"})
        check("Skenario 3: password kurang dari 8 karakter ditolak",
              "Password minimal 8 karakter." in resp.text())

        resp = post(f"{BASE}/auth/register", {
            "nama": "Uji Konfirmasi", "email": UJI1,
            "password": UJI_PASS, "konfirmasi": "beda-lagi"})
        check("Konfirmasi password tidak sama ditolak",
              "Konfirmasi password tidak sama." in resp.text())

        resp = post(f"{BASE}/auth/register", {
            "nama": "Uji Otomatis 11", "email": UJI1,
            "password": UJI_PASS, "konfirmasi": UJI_PASS})
        check("Skenario 5: registrasi valid diterima server",
              "Registrasi berhasil. Silakan login." in resp.text())

        resp = post(f"{BASE}/auth/register", {
            "nama": "Uji Duplikat", "email": UJI1,
            "password": UJI_PASS, "konfirmasi": UJI_PASS})
        check("Skenario 4: email sudah terdaftar ditolak",
              "Email sudah terdaftar." in resp.text())

        resp = post(f"{BASE}/auth/register", {
            "nama": "Uji Injeksi Role", "email": UJI2,
            "password": UJI_PASS, "konfirmasi": UJI_PASS,
            "role": "admin"})
        check("Registrasi dengan injeksi field role=admin tetap diterima",
              "Registrasi berhasil" in resp.text())

        # --- bukti hash di database (bagian 12.1 modul) ---
        baris = db_query(
            "SELECT password_hash, role FROM users WHERE email = '%s'" % UJI1)
        if baris and "\t" in baris[0]:
            hash_db, role_db = baris[0].split("\t", 1)
            check("Skenario 5: password tersimpan sebagai hash bcrypt ($2y$)",
                  hash_db.startswith("$2y$") and hash_db != UJI_PASS,
                  hash_db[:20] + "...")
            check("Hash di database bukan password teks biasa",
                  UJI_PASS not in hash_db)
            check("Role akun registrasi publik = 'user'",
                  role_db == "user", role_db)
        else:
            check("Skenario 5: password tersimpan sebagai hash bcrypt ($2y$)",
                  False, "akun uji tidak ditemukan di database")
            check("Hash di database bukan password teks biasa", False, "")
            check("Role akun registrasi publik = 'user'", False, "")

        baris = db_query("SELECT role FROM users WHERE email = '%s'" % UJI2)
        check("Injeksi role saat registrasi diabaikan (role tetap 'user')",
              bool(baris) and baris[0] == "user",
              baris[0] if baris else "tidak ada")

        # =========================================================
        print("=== 3. Login gagal & route terproteksi tanpa login (skenario 6, 8) ===")
        resp = post(f"{BASE}/auth/login",
                    {"email": UJI1, "password": "salah-salah"})
        check("Skenario 6: login password salah ditolak",
              "Email atau password tidak sesuai." in resp.text())
        check("Pesan login umum (tidak menyebut status email terdaftar)",
              "Email atau password tidak sesuai." in resp.text()
              and "terdaftar" not in resp.text().lower())

        resp = post(f"{BASE}/auth/login",
                    {"email": "tidak.ada@contoh.id", "password": "apapun123"})
        check("Email tidak terdaftar memakai pesan umum yang sama",
              "Email atau password tidak sesuai." in resp.text())

        resp, html = buka(f"{BASE}/dashboard/index")
        check("Skenario 8: dashboard tanpa login dialihkan ke login",
              "/auth/login" in page.url, page.url)
        shot(page, "auth-dashboard-tanpa-login.png")

        resp, html = buka(f"{BASE}/artikel/tambah")
        check("Route tambah artikel tanpa login dialihkan ke login",
              "/auth/login" in page.url, page.url)

        resp, html = buka(f"{BASE}/latihan/user")
        check("Route Form+Database tanpa login dialihkan ke login",
              "/auth/login" in page.url, page.url)

        # =========================================================
        print("=== 4. Whitelist routing & 404 (skenario 11) ===")
        tujuan_404 = [
            f"{BASE}/admin/rahasia",
            f"{BASE}/tidakada/halaman",
            f"{BASE}/artikel/%2e%2e/%2e%2e/config",
        ]
        EXPECTED_HTTP_ERROR.extend(tujuan_404)
        resp, html = buka(tujuan_404[0])
        check("Skenario 11: route tak terdaftar menampilkan 404",
              resp.status == 404, str(resp.status))
        check("Halaman 404 menampilkan nama route",
              "404 - Modul atau halaman tidak ditemukan" in html
              and "admin/rahasia" in html)
        shot(page, "routing-404.png")
        resp, html = buka(tujuan_404[1])
        check("Modul tak dikenal -> 404", resp.status == 404, str(resp.status))
        resp = ctx.request.get(tujuan_404[2])
        check("Path traversal ditolak whitelist -> 404",
              resp.status == 404, str(resp.status))

        # =========================================================
        print("=== 5. Login benar, session & dashboard (skenario 7, 9) ===")
        login(UJI1, UJI_PASS)
        html = page.content()
        check("Skenario 7: login benar -> session dibuat, dashboard terbuka",
              "/dashboard/index" in page.url, page.url)
        check("Dashboard menyapa dengan nama dari session",
              "Selamat datang," in html and "Uji Otomatis 11" in html)
        check("Dashboard menampilkan email & role dari session",
              UJI1 in html and "Role" in html
              and re.search(r'lencana-role[^>]*>\s*user\s*</span>', html) is not None)
        shot(page, "auth-login-dashboard.png")

        resp, html = buka(f"{BASE}/dashboard/index")
        check("Skenario 9: refresh dashboard, status login tetap aktif",
              resp.status == 200 and "Selamat datang," in html
              and "/auth/login" not in page.url)

        resp, html = buka(f"{BASE}/profil/index")
        check("Halaman profil (tugas 4) menampilkan nama, email, role session",
              resp.status == 200 and "Profil Saya" in html
              and "Uji Otomatis 11" in html and UJI1 in html)
        shot(page, "auth-profil.png")
        check("Sidebar login menampilkan Dashboard, Profil, Tambah Artikel, Logout",
              all(x in html for x in ["dashboard/index", "profil/index",
                                      "artikel/tambah", "auth/logout"]))
        check("Sidebar login TIDAK menampilkan Login/Registrasi",
              ">Login</a>" not in html and ">Registrasi</a>" not in html)
        check("Sidebar user biasa TIDAK menampilkan menu admin",
              "Kelola Pengguna" not in html)

        # =========================================================
        print("=== 6. Regresi CRUD artikel (base Praktikum 10) ===")
        resp, html = buka(f"{BASE}/artikel/index")
        check("Daftar artikel HTTP 200 (route terproteksi terbuka saat login)",
              resp.status == 200, str(resp.status))
        check("Data awal artikel tampil", "Belajar PHP OOP" in html)
        check("Sidebar menandai menu artikel aktif",
              '<a class="aktif" href="/lab11_auth/artikel/index"' in html)
        shot(page, "artikel-list-awal.png")

        resp = post(f"{BASE}/artikel/tambah", {
            "judul": "", "kategori": "", "status": "draft",
            "tag": "", "isi": ""})
        body = resp.text()
        check("Validasi server: judul/kategori/isi kosong ditolak",
              "Judul wajib diisi." in body and "Kategori wajib dipilih." in body
              and "Isi artikel wajib diisi." in body)

        buka(f"{BASE}/artikel/tambah")
        shot(page, "artikel-tambah-form.png")
        page.fill('input[name="judul"]',
                  'Artikel Auth "Khusus" <b>Tebal</b> & Aneh')
        page.select_option('select[name="kategori"]', "Desain")
        page.check('input[name="status"][value="terbit"]')
        page.fill('input[name="tag"]', "auth, uji")
        page.fill('textarea[name="isi"]', "Isi artikel hasil pengujian Praktikum 11.")
        page.click('button:has-text("Simpan Artikel")')
        page.wait_for_load_state("networkidle")
        page.wait_for_selector('tr:has-text("auth, uji")', timeout=10000)
        html = page.content()
        check("Setelah Simpan: redirect ke daftar + pesan sukses",
              "/artikel/index" in page.url and "berhasil disimpan" in html)
        check("Karakter khusus & tag judul di-escape saat ditampilkan",
              'Artikel Auth "Khusus"' in html
              and '&lt;b&gt;Tebal&lt;/b&gt;' in html
              and '<b>Tebal</b>' not in html
              and '&amp; Aneh' in html)
        shot(page, "artikel-setelah-tambah.png")

        # hapus lewat GET tetap ditolak (route tetap terlindungi)
        ctx.request.get(f"{BASE}/artikel/hapus")
        buka(f"{BASE}/artikel/index")
        check("GET route hapus ditolak (artikel tetap ada)",
              page.locator('tr:has-text("auth, uji")').count() >= 1)

        page.click('tr:has-text("auth, uji") a.tombol-kecil')
        page.wait_for_load_state("networkidle")
        html = page.content()
        check("Form ubah terisi data lama", "Ubah Artikel #" in html)
        shot(page, "artikel-ubah-form.png")
        page.fill('input[name="judul"]', "Artikel Hasil Ubah 11")
        page.click('button:has-text("Simpan Perubahan")')
        page.wait_for_load_state("networkidle")
        page.wait_for_selector('tr:has-text("Artikel Hasil Ubah 11")', timeout=10000)
        html = page.content()
        check("Setelah Ubah: judul baru tampil + pesan sukses",
              "Artikel Hasil Ubah 11" in html and "berhasil diubah" in html)
        shot(page, "artikel-setelah-ubah.png")

        page.click('tr:has-text("Artikel Hasil Ubah 11") button.hapus')
        page.wait_for_load_state("networkidle")
        page.wait_for_selector('tr:has-text("Artikel Hasil Ubah 11")',
                               state="detached", timeout=10000)
        html = page.content()
        check("Setelah Hapus: pesan sukses + artikel hilang dari daftar",
              "berhasil dihapus" in html
              and page.locator('tr:has-text("Artikel Hasil Ubah 11")').count() == 0)
        shot(page, "artikel-setelah-hapus.png")

        # =========================================================
        print("=== 7. Regresi CRUD kategori ===")
        buka(f"{BASE}/kategori/tambah")
        page.fill('input[name="nama"]', "Autentikasi")
        page.click('button:has-text("Simpan Kategori")')
        page.wait_for_load_state("networkidle")
        page.wait_for_selector('tr:has-text("Autentikasi")', timeout=10000)
        html = page.content()
        check("Kategori baru tersimpan (route terproteksi saat login)",
              "berhasil disimpan" in html and "Autentikasi" in html)
        shot(page, "kategori-setelah-tambah.png")

        page.click('tr:has-text("Autentikasi") button.hapus')
        page.wait_for_load_state("networkidle")
        page.wait_for_selector('tr:has-text("Autentikasi")',
                               state="detached", timeout=10000)
        check("Kategori berhasil dihapus",
              "berhasil dihapus" in page.content())
        shot(page, "kategori-setelah-hapus.png")

        # =========================================================
        print("=== 8. Regresi OOP, form & integrasi (Praktikum 10) ===")
        resp, html = buka(f"{BASE}/latihan/mobil")
        check("Halaman class Mobil tetap berjalan",
              resp.status == 200 and "Merk: BMW" in html and "Merah" in html)
        resp, html = buka(f"{BASE}/latihan/mahasiswa")
        check("Halaman class Mahasiswa tetap berjalan", html.count("NIM") == 3)
        resp, html = buka(f"{BASE}/latihan/produk")
        check("Halaman class Produk tetap berjalan", "Rp 90.000.000" in html)
        shot(page, "oop-regresi.png")

        resp, html = buka(f"{BASE}/latihan/form")
        check("Form dinamis tetap berjalan (password, checkbox, textarea)",
              'type="password" name="pass"' in html and 'name="hobi[]"' in html
              and '<textarea name="alamat"' in html)
        shot(page, "form-dinamis.png")

        resp = post(f"{BASE}/latihan/form-proses", {
            "nama": "", "email": "bukan-email", "pass": "",
            "tanggal_lahir": "", "jenis_kelamin": ""})
        check("Penerima POST + validasi tetap berjalan",
              "Nama wajib diisi." in resp.text()
              and "Email harus valid." in resp.text())

        resp = post(f"{BASE}/latihan/form-proses", {
            "nama": '<script>alert("xss")</script>',
            "email": "uji@contoh.com", "pass": "123456",
            "tanggal_lahir": "2005-01-01", "jenis_kelamin": "L"})
        check("XSS: input script di-escape saat ditampilkan kembali",
              "&lt;script&gt;" in resp.text()
              and '<script>alert("xss")</script>' not in resp.text())

        resp, html = buka(f"{BASE}/latihan/koneksi")
        check("Uji koneksi class Database tetap berjalan",
              "Koneksi database berhasil." in html)
        shot(page, "db-koneksi.png")

        resp, html = buka(f"{BASE}/latihan/user")
        check("Integrasi Form+Database terbuka saat login",
              resp.status == 200 and "Daftar Users" in html)
        email_user = "uji.user.%s@campus.ac.id" % STAMP
        resp = post(f"{BASE}/latihan/user",
                    {"nama": "Uji Form DB 11", "email": email_user})
        buka(f"{BASE}/latihan/user")
        page.wait_for_selector('tr:has-text("Uji Form DB 11")', timeout=10000)
        check("Tambah user dari Form+Database tetap berjalan",
              page.locator('tr:has-text("Uji Form DB 11")').count() == 1)
        page.click('tr:has-text("Uji Form DB 11") button.hapus')
        page.wait_for_load_state("networkidle")
        page.wait_for_selector('tr:has-text("Uji Form DB 11")',
                               state="detached", timeout=10000)
        check("Hapus user dari Form+Database tetap berjalan",
              page.locator('tr:has-text("Uji Form DB 11")').count() == 0)

        # =========================================================
        print("=== 9. Logout (skenario 10) ===")
        logout()
        check("Logout mengarahkan ke halaman login",
              "/auth/login" in page.url, page.url)
        html = page.content()
        check("Setelah logout sidebar kembali ke menu tamu",
              ">Login</a>" in html and ">Logout</a>" not in html)
        shot(page, "auth-setelah-logout.png")

        resp, html = buka(f"{BASE}/dashboard/index")
        check("Skenario 10: akses dashboard setelah logout ditolak",
              "/auth/login" in page.url, page.url)

        # =========================================================
        print("=== 10. Hak akses role admin (skenario 12, tugas 5) ===")
        login(ADMIN_EMAIL, ADMIN_PASS)
        html = page.content()
        check("Login akun admin berhasil ke dashboard",
              "/dashboard/index" in page.url and "Administrator" in html)
        check("Sidebar admin menampilkan Kelola Pengguna",
              "Kelola Pengguna" in html)

        resp, html = buka(f"{BASE}/admin/kelola")
        check("Route admin/kelola terbuka untuk role admin",
              resp.status == 200 and "Kelola Pengguna (Admin)" in html,
              str(resp.status))
        check("Tabel daftar pengguna + pilihan role tampil",
              "Ubah Role" in html and UJI1 in html)
        shot(page, "admin-kelola.png")

        # ubah role akun uji menjadi admin lewat UI halaman admin
        baris = db_query("SELECT id FROM users WHERE email = '%s'" % UJI1)
        id_uji = baris[0] if baris else "?"
        row = page.locator('tr:has-text("%s")' % UJI1)
        row.locator('select[name="role"]').select_option("admin")
        row.locator('button:has-text("Simpan")').click()
        page.wait_for_load_state("networkidle")
        html = page.content()
        check("Admin mengubah role akun uji -> pesan berhasil",
              "berhasil diubah" in html and ("#%s" % id_uji) in html)
        baris = db_query("SELECT role FROM users WHERE email = '%s'" % UJI1)
        check("Database menyimpan role admin hasil perubahan",
              bool(baris) and baris[0] == "admin",
              baris[0] if baris else "tidak ada")
        shot(page, "admin-role-diubah.png")

        logout()
        login(UJI1, UJI_PASS)
        resp, html = buka(f"{BASE}/admin/kelola")
        check("Akun yang role-nya dinaikkan kini lolos pemeriksaan admin",
              resp.status == 200 and "Kelola Pengguna (Admin)" in html,
              str(resp.status))
        logout()

        # akun user biasa (hash hasil backfill migrasi) -> 403
        login(USER_EMAIL, USER_PASS)
        html = page.content()
        check("Login akun lama hasil migrasi (hash backfill) berhasil",
              "/dashboard/index" in page.url and "Rafif" in html, page.url)
        check("Sidebar user biasa TIDAK menampilkan Kelola Pengguna",
              "Kelola Pengguna" not in html)

        EXPECTED_HTTP_ERROR.append(f"{BASE}/admin/kelola")
        resp = page.goto(f"{BASE}/admin/kelola", wait_until="networkidle")
        body = resp.text() if resp else ""
        check("Skenario 12: role user membuka route admin -> 403",
              resp is not None and resp.status == 403,
              str(resp.status) if resp else "tanpa respons")
        check("Server menampilkan pesan 403 (bukan halaman admin)",
              "403 - Anda tidak memiliki hak akses." in body)
        shot(page, "admin-403-user.png")
        EXPECTED_HTTP_ERROR.remove(f"{BASE}/admin/kelola")

        # =========================================================
        print("=== 11. Tabel users (bukti hash) & struktur direktori ===")
        # Tampilan data users — membuktikan password_hash berisi hash bcrypt
        baris = db_query(
            "SELECT id, nama, email, password_hash, role FROM users "
            "WHERE email IN ('%s', '%s', '%s') ORDER BY id"
            % (USER_EMAIL, ADMIN_EMAIL, UJI1))

        def esc(t):
            return t.replace("&", "&amp;").replace("<", "&lt;").replace('"', "&quot;")

        rows_html = ""
        for b in (baris or []):
            kolom = b.split("\t")
            if len(kolom) == 5:
                uid, nama, email, pw, role = kolom
                tampil_pw = (pw[:44] + "...") if len(pw) > 44 else pw
                rows_html += (
                    "<tr><td>%s</td><td>%s</td><td>%s</td>"
                    "<td><code>%s</code></td><td>%s</td></tr>"
                    % (esc(uid), esc(nama), esc(email),
                       esc(tampil_pw), esc(role)))

        html_db = """<!DOCTYPE html><html><head><meta charset="utf-8">
<style>body{font-family:Segoe UI,Arial;font-size:13px;padding:16px;background:#fff}
table{border-collapse:collapse}th,td{border:1px solid #ccc;padding:6px 10px;text-align:left}
th{background:#f1f3f6}code{font-family:Consolas,monospace;color:#116329}</style></head><body>
<h2>Tabel users (tampilan ala phpMyAdmin) &mdash; password_hash berisi hash bcrypt, bukan teks</h2>
<table><tr><th>id</th><th>nama</th><th>email</th><th>password_hash</th><th>role</th></tr>
%s</table>
<p style="color:#57606a">Password asli tidak pernah tersimpan di database;
login memakai password_verify() terhadap hash ini.</p></body></html>""" % rows_html
        path_db = os.path.join(HERE, "_tabel_users.html")
        with open(path_db, "w", encoding="utf-8") as f:
            f.write(html_db)
        page.goto("file:///" + path_db.replace("\\", "/"))
        shot(page, "db-users-hash.png")
        os.remove(path_db)

        struktur_html = buat_struktur_direktori_html()
        page.goto("file:///" + struktur_html.replace("\\", "/"))
        shot(page, "struktur-direktori.png")
        os.remove(struktur_html)

        print("=== 12. Pemeriksaan global ===")
        check("Tidak ada pesan error PHP/JS selama pengujian",
              len(ERRORS) == 0, "; ".join(ERRORS[:5]) if ERRORS else "")

        browser.close()

    # ---- Rekapan hasil ----
    lulus = sum(1 for _, ok, _ in RESULTS if ok)
    gagal = len(RESULTS) - lulus
    waktu = datetime.datetime.now().strftime("%Y-%m-%d %H:%M:%S")
    baris = [
        "HASIL PENGUJIAN OTOMATIS - lab11_auth (Praktikum 11: Autentikasi dan Manajemen Sesi PHP)",
        "Waktu        : " + waktu,
        "Browser      : Playwright/Chromium headless (interaksi form, klik tombol, POST, login/logout)",
        "Base URL     : " + BASE,
        "Total        : %d pemeriksaan | %d PASS | %d FAIL" % (len(RESULTS), lulus, gagal),
        "=" * 88,
    ]
    for i, (nama, ok, detail) in enumerate(RESULTS, 1):
        baris.append("%2d. [%s] %s%s" % (i, "PASS" if ok else "FAIL", nama,
                                         ("  | " + detail) if detail else ""))
    if ERRORS:
        baris.append("")
        baris.append("Error console/PHP terkumpul:")
        baris.extend("  - " + e for e in ERRORS)
    baris.append("=" * 88)
    baris.append("Kesimpulan: %d/%d pemeriksaan lulus." % (lulus, len(RESULTS)))

    out = os.path.join(HERE, "hasil_pengujian.txt")
    with open(out, "w", encoding="utf-8") as f:
        f.write("\n".join(baris) + "\n")
    print("\n".join(baris))
    return 0 if gagal == 0 else 1


if __name__ == "__main__":
    raise SystemExit(main())
