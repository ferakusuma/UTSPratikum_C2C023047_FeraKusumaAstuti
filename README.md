# Web Vulnerability Lab

Aplikasi pembelajaran kerentanan web yang mirip dengan DVWA (Damn Vulnerable Web App), dirancang untuk memahami dan mempraktikkan berbagai jenis kerentanan web beserta teknik mitigasinya.

## 📋 Daftar Isi
- [Fitur Utama](#fitur-utama)
- [Struktur Proyek](#struktur-proyek)
- [Instalasi](#instalasi)
- [Kerentanan yang Tersedia](#kerentanan-yang-tersedia)
- [Perbedaan Versi Vulnerable vs Secure](#perbedaan-versi-vulnerable-vs-secure)
- [Teknik Mitigasi](#teknik-mitigasi)
- [Penggunaan](#penggunaan)
- [Keamanan](#keamanan)

## 🎯 Fitur Utama

- **Dual Version System**: Setiap modul memiliki 2 versi (vulnerable & secure)
- **5 Jenis Kerentanan**: SQL Injection, XSS, CSRF, File Upload, Path Traversal
- **Autentikasi UUID-Based**: Sistem login dengan token session yang aman
- **Dashboard Interaktif**: Menu navigasi yang user-friendly
- **Educational**: Penjelasan lengkap untuk setiap kerentanan

## 📁 Struktur Proyek

```
web-vulnerability-lab/
├── index.php                 # Halaman utama & menu navigasi
├── login.php                 # Sistem autentikasi
├── logout.php                # Logout handler
├── config.php                # Konfigurasi database & konstanta
├── init.sql                  # Database schema & data awal
├── README.md                 # Dokumentasi lengkap
├── screenshots/              # Screenshot hasil uji coba
│   ├── 01-login.png
│   ├── 02-dashboard.png
│   ├── 03-sql-injection-vuln.png
│   ├── 04-sql-injection-secure.png
│   └── ...
├── vulnerable/               # Versi rentan (JANGAN DEPLOY KE PRODUCTION!)
│   ├── sql_injection.php
│   ├── xss.php
│   ├── csrf.php
│   ├── file_upload.php
│   └── path_traversal.php
└── secure/                   # Versi aman dengan mitigasi
    ├── sql_injection.php
    ├── xss.php
    ├── csrf.php
    ├── file_upload.php
    └── path_traversal.php
```

## 🚀 Instalasi

### Requirements
- PHP 7.4 atau lebih tinggi
- MySQL 5.7+ atau MariaDB
- Apache/Nginx Web Server
- Extension PHP: mysqli, session, fileinfo

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/username/web-vulnerability-lab.git
   cd web-vulnerability-lab
   ```

2. **Setup Database**
   ```bash
   mysql -u root -p < init.sql
   ```
   
   Atau import manual via phpMyAdmin.

3. **Konfigurasi Database**
   
   Edit `config.php` sesuai kredensial database Anda:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'web_vuln_lab');
   ```

4. **Set Permissions**
   ```bash
   chmod 755 vulnerable/ secure/
   mkdir uploads
   chmod 777 uploads/
   ```

5. **Akses Aplikasi**
   
   Buka browser: `http://localhost/web-vulnerability-lab/`
   
   **Default Login:**
   - Username: `admin`
   - Password: `admin123`

## 🔓 Kerentanan yang Tersedia

### 1. SQL Injection
- **Vulnerable**: Query tanpa prepared statement
- **Secure**: Menggunakan prepared statement & parameterized query
- **Test**: `' OR '1'='1`

### 2. Cross-Site Scripting (XSS)
- **Vulnerable**: Output langsung tanpa sanitasi
- **Secure**: htmlspecialchars() & Content Security Policy
- **Test**: `<script>alert('XSS')</script>`

### 3. Cross-Site Request Forgery (CSRF)
- **Vulnerable**: Tidak ada validasi token
- **Secure**: CSRF token validation
- **Test**: Submit form dari domain lain

### 4. File Upload Vulnerability
- **Vulnerable**: Tidak ada validasi tipe file
- **Secure**: Whitelist extension, MIME type check, rename file
- **Test**: Upload file `.php` atau `.exe`

### 5. Path Traversal
- **Vulnerable**: Akses file tanpa validasi path
- **Secure**: Whitelist file, realpath validation
- **Test**: `../../../../etc/passwd`

## 🔒 Perbedaan Versi Vulnerable vs Secure

### SQL Injection

**Vulnerable (`vulnerable/sql_injection.php`)**
```php
// ❌ VULNERABLE - Direct query concatenation
$query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn, $query);
```

**Secure (`secure/sql_injection.php`)**
```php
// ✅ SECURE - Prepared statement dengan parameter binding
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $hashed_password);
$stmt->execute();
```

**Dampak:**
- Vulnerable: Attacker bisa bypass login dengan `' OR '1'='1' --`
- Secure: Input diperlakukan sebagai data, bukan code

---

### Cross-Site Scripting (XSS)

**Vulnerable (`vulnerable/xss.php`)**
```php
// ❌ VULNERABLE - Output langsung tanpa encoding
echo "<div>Hello, " . $_POST['name'] . "</div>";
```

**Secure (`secure/xss.php`)**
```php
// ✅ SECURE - Escape output & CSP header
header("Content-Security-Policy: default-src 'self'");
echo "<div>Hello, " . htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') . "</div>";
```

**Dampak:**
- Vulnerable: Attacker bisa inject `<script>alert(document.cookie)</script>`
- Secure: Script di-encode menjadi text biasa

---

### CSRF (Cross-Site Request Forgery)

**Vulnerable (`vulnerable/csrf.php`)**
```php
// ❌ VULNERABLE - Tidak ada validasi token
if ($_POST['action'] == 'transfer') {
    transferMoney($_POST['to'], $_POST['amount']);
}
```

**Secure (`secure/csrf.php`)**
```php
// ✅ SECURE - Validasi CSRF token
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("CSRF token validation failed!");
}
if ($_POST['action'] == 'transfer') {
    transferMoney($_POST['to'], $_POST['amount']);
}
```

**Dampak:**
- Vulnerable: Attacker bisa membuat form di situs lain untuk eksekusi aksi
- Secure: Request hanya diterima jika memiliki token valid

---

### File Upload

**Vulnerable (`vulnerable/file_upload.php`)**
```php
// ❌ VULNERABLE - Tidak ada validasi
$target = "uploads/" . basename($_FILES["file"]["name"]);
move_uploaded_file($_FILES["file"]["tmp_name"], $target);
```

**Secure (`secure/file_upload.php`)**
```php
// ✅ SECURE - Whitelist extension, MIME check, rename
$allowed = ['jpg', 'jpeg', 'png', 'gif'];
$ext = strtolower(pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION));
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $_FILES["file"]["tmp_name"]);

if (!in_array($ext, $allowed) || !in_array($mime, ['image/jpeg', 'image/png', 'image/gif'])) {
    die("File tidak diizinkan!");
}

$newname = uniqid() . '.' . $ext;
move_uploaded_file($_FILES["file"]["tmp_name"], "uploads/" . $newname);
```

**Dampak:**
- Vulnerable: Attacker bisa upload shell.php untuk RCE
- Secure: Hanya file gambar yang diizinkan dengan nama ter-randomize

---

### Path Traversal

**Vulnerable (`vulnerable/path_traversal.php`)**
```php
// ❌ VULNERABLE - Akses file langsung dari parameter
$file = $_GET['file'];
echo file_get_contents("docs/" . $file);
```

**Secure (`secure/path_traversal.php`)**
```php
// ✅ SECURE - Whitelist & realpath validation
$allowed_files = ['doc1.txt', 'doc2.txt', 'doc3.txt'];
$file = basename($_GET['file']); // Remove directory traversal

if (!in_array($file, $allowed_files)) {
    die("File tidak ditemukan!");
}

$filepath = realpath("docs/" . $file);
if (strpos($filepath, realpath("docs/")) !== 0) {
    die("Access denied!");
}

echo file_get_contents($filepath);
```

**Dampak:**
- Vulnerable: Attacker bisa akses `../../../../etc/passwd`
- Secure: Hanya file dalam whitelist yang bisa diakses

## 🛡️ Teknik Mitigasi

### 1. Input Validation
- **Whitelist approach**: Hanya izinkan karakter/format tertentu
- **Blacklist approach**: Block karakter berbahaya (kurang aman)
- **Type checking**: Validasi tipe data (int, string, email, dll)

### 2. Output Encoding
- **htmlspecialchars()**: Encode HTML special chars
- **ENT_QUOTES**: Encode both single & double quotes
- **UTF-8**: Specify charset untuk mencegah encoding bypass

### 3. Prepared Statements
- **Parameterized queries**: Pisahkan SQL code dari data
- **bind_param()**: Type-safe parameter binding
- **ORM**: Gunakan framework ORM (Laravel Eloquent, etc)

### 4. CSRF Protection
- **Synchronizer Token**: Generate & validate unique token per session
- **SameSite Cookie**: Set cookie attribute SameSite=Strict
- **Double Submit Cookie**: Verify token di cookie & form

### 5. File Upload Security
- **Extension whitelist**: Hanya izinkan extension aman
- **MIME type check**: Validasi actual file content
- **File rename**: Gunakan UUID/random name
- **Separate directory**: Store uploads di luar webroot
- **Disable execution**: .htaccess untuk disable PHP execution

### 6. Authentication Security
- **UUID**: Unique identifier untuk user
- **Session token**: Regenerate session ID setelah login
- **Password hashing**: Gunakan password_hash() & password_verify()
- **Timeout**: Implement session timeout

## 📖 Penggunaan

### Testing Vulnerable Version

1. Login ke aplikasi
2. Pilih modul dari dashboard (misal: SQL Injection)
3. Klik tombol **"Vulnerable Version"**
4. Coba exploit sesuai teknik yang dijelaskan
5. Lihat hasilnya

**Contoh SQL Injection:**
```
Username: admin' OR '1'='1' --
Password: anything
```

### Testing Secure Version

1. Dari modul yang sama
2. Klik tombol **"Secure Version"**
3. Coba exploit yang sama
4. Amati bahwa serangan di-block
5. Baca kode untuk memahami mitigasi

## ⚠️ Keamanan

### PENTING - DISCLAIMER

**🚨 APLIKASI INI HANYA UNTUK PEMBELAJARAN!**

- ❌ **JANGAN deploy ke production server**
- ❌ **JANGAN accessible dari internet publik**
- ✅ Gunakan hanya di **local development environment**
- ✅ Gunakan di **isolated VM/container**
- ✅ Untuk **educational purposes only**

### Fitur Keamanan di Versi Secure

1. **Authentication System**
   - UUID-based user identification
   - Session token regeneration
   - Password hashing dengan bcrypt
   - Session timeout (30 menit)

2. **Session Management**
   ```php
   session_start([
       'cookie_httponly' => true,
       'cookie_secure' => true, // HTTPS only
       'cookie_samesite' => 'Strict'
   ]);
   ```

3. **Security Headers**
   ```php
   header("X-Frame-Options: DENY");
   header("X-Content-Type-Options: nosniff");
   header("X-XSS-Protection: 1; mode=block");
   header("Content-Security-Policy: default-src 'self'");
   ```

## 🧪 Testing Checklist

- [ ] SQL Injection - Bypass login dengan `' OR '1'='1`
- [ ] SQL Injection Secure - Gagal bypass login
- [ ] XSS - Alert popup muncul di vulnerable
- [ ] XSS Secure - Script di-encode jadi text
- [ ] CSRF - Transfer berhasil tanpa token
- [ ] CSRF Secure - Transfer gagal tanpa token valid
- [ ] File Upload - PHP shell ter-upload & executable
- [ ] File Upload Secure - PHP file ditolak
- [ ] Path Traversal - Bisa baca `/etc/passwd`
- [ ] Path Traversal Secure - Access denied di luar whitelist

## 📚 Referensi

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [OWASP SQL Injection Prevention](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html)
- [OWASP XSS Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html)
- [OWASP CSRF Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)
- [PHP Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/PHP_Configuration_Cheat_Sheet.html)

## 📝 License

MIT License - Educational purposes only

## 👥 Contributing

Pull requests are welcome! Untuk perubahan major, mohon buka issue terlebih dahulu.

## 📧 Contact

Untuk pertanyaan atau saran, silakan buka issue di repository ini.

---

**⚠️ Remember: With great power comes great responsibility. Use this knowledge ethically and legally!**