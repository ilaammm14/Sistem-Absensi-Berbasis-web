# 📚 Sistem Absensi Online

Sistem absensi online berbasis web menggunakan CodeIgniter 4 yang memungkinkan dosen/admin mengelola absensi mahasiswa dengan sistem token dan waktu.

## 🎯 Fitur Utama

### 👨‍🏫 Admin/Dosen
- **Dashboard Admin** - Overview statistik sistem
- **Kelola Mata Kuliah** - CRUD mata kuliah
- **Kelola Jadwal** - Manajemen jadwal perkuliahan
- **Generate Token** - Membuat token absensi dengan durasi tertentu
- **Rekap Absensi** - Laporan kehadiran mahasiswa

### 👨‍🎓 Mahasiswa
- **Dashboard Mahasiswa** - Overview jadwal dan absensi
- **Input Absensi** - Absensi menggunakan kode token
- **Riwayat Absensi** - Melihat history kehadiran

## 🏗️ Arsitektur Sistem

### Database Schema
```
users (id_user, username, email, password, nama_lengkap, role)
mata_kuliah (id_mk, kode_mk, nama_mk, dosen, sks)
jadwal (id_jadwal, id_mk, hari, jam_mulai, jam_selesai, ruangan)
token (id_token, kode_token, id_jadwal, waktu_mulai, waktu_selesai, status)
absensi (id_absen, id_user, id_jadwal, waktu_absen, status)
```

### MVC Structure
```
Controllers/
├── AuthController.php      # Authentication & authorization
├── AdminController.php     # Admin functionality
├── MahasiswaController.php # Student functionality
└── DevController.php       # Development tools

Models/
├── UserModel.php          # User management
├── MataKuliahModel.php    # Course management
├── JadwalModel.php        # Schedule management
├── TokenModel.php         # Token management
└── AbsensiModel.php       # Attendance management

Views/
├── auth/                  # Login & register pages
├── admin/                 # Admin interface
├── mahasiswa/             # Student interface
└── layouts/               # Layout templates
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.1+
- MySQL/MariaDB
- Composer
- Web server (Apache/Nginx)

### Installation Steps

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd sistem-absensi-online
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Environment Configuration**
   ```bash
   cp env .env
   ```
   
   Edit `.env` file:
   ```env
   CI_ENVIRONMENT = development
   
   database.default.hostname = localhost
   database.default.database = absensi_db
   database.default.username = your_username
   database.default.password = your_password
   database.default.DBDriver = MySQLi
   ```

4. **Database Setup**
   ```bash
   php spark migrate
   php spark db:seed UserSeeder
   php spark db:seed SampleDataSeeder
   ```

5. **Run Application**
   ```bash
   php spark serve
   ```
   
   Access: `http://localhost:8080`

## 👥 Default Users

### Admin Account
- **Username:** `admin`
- **Password:** `admin123`
- **Role:** Admin/Dosen

### Student Accounts
- **Username:** `mahasiswa1` | **Password:** `mahasiswa123`
- **Username:** `mahasiswa2` | **Password:** `mahasiswa123`
- **Role:** Mahasiswa

## 📖 User Guide

### Admin Workflow

1. **Login** sebagai admin
2. **Kelola Mata Kuliah**
   - Tambah mata kuliah baru
   - Set dosen pengampu dan SKS
3. **Buat Jadwal**
   - Pilih mata kuliah
   - Set hari, jam, dan ruangan
4. **Generate Token Absensi**
   - Pilih jadwal kuliah
   - Set durasi token (misal: 10 menit)
   - Bagikan kode token ke mahasiswa
5. **Monitor Absensi**
   - Lihat rekap kehadiran
   - Export data (opsional)

### Mahasiswa Workflow

1. **Login** sebagai mahasiswa
2. **Lihat Jadwal** kuliah hari ini
3. **Input Absensi**
   - Masukkan kode token dari dosen
   - Sistem otomatis validasi waktu
4. **Cek Status**
   - Hadir (dalam waktu)
   - Terlambat (lewat 15 menit)
   - Tidak hadir (tidak input token)

## 🔧 Development

### Code Structure

#### Controllers
```php
// AdminController.php
class AdminController extends BaseController
{
    private function checkAdminAuth() {
        // Simple session validation
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        return null;
    }
}
```

#### Models
```php
// TokenModel.php
class TokenModel extends Model
{
    public function generateToken() {
        return strtoupper(substr(md5(uniqid()), 0, 6));
    }
    
    public function getActiveToken($kode_token) {
        return $this->where('kode_token', $kode_token)
                   ->where('status', 'aktif')
                   ->where('waktu_mulai <=', date('Y-m-d H:i:s'))
                   ->where('waktu_selesai >=', date('Y-m-d H:i:s'))
                   ->first();
    }
}
```

#### Views
```php
// Layout structure
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<!-- Page content -->
<?= $this->endSection() ?>
```

### Development Tools

#### Switch User (Development Only)
```
http://localhost:8080/dev/switch-user
```
- Quickly switch between admin and student accounts
- Only available in development environment
- Useful for testing different user roles

### Session Management

#### Simple Session Structure
```php
$_SESSION = [
    'logged_in' => true,
    'id_user' => 1,
    'username' => 'admin',
    'role' => 'admin',
    'nama_lengkap' => 'Administrator',
    'login_time' => time()
];
```

#### Authentication Check
```php
private function checkAuth($requiredRole) {
    if (!session()->get('logged_in') || session()->get('role') !== $requiredRole) {
        return redirect()->to('/login');
    }
    return null;
}
```

## 🧪 Testing

### Manual Testing Workflow

1. **Admin Testing**
   - Login as admin
   - Create mata kuliah
   - Create jadwal
   - Generate token
   - Check rekap absensi

2. **Student Testing**
   - Login as mahasiswa
   - View jadwal
   - Input absensi with token
   - Check riwayat absensi

3. **Multi-User Testing**
   - Use different browsers for different roles
   - Or use incognito mode for second user
   - Test token validation and timing

### Test Scenarios

#### Token Validation
- ✅ Valid token within time limit
- ❌ Expired token
- ❌ Invalid token code
- ❌ Already used token (same day)

#### Status Logic
- **Hadir:** Absen dalam waktu jadwal
- **Terlambat:** Absen lewat 15 menit dari jam mulai
- **Tidak Hadir:** Tidak input token sama sekali

## 🔒 Security Features

### Authentication
- Password hashing using PHP `password_hash()`
- Session-based authentication
- Role-based access control (RBAC)

### Input Validation
- CSRF protection (CodeIgniter built-in)
- Input sanitization
- SQL injection prevention (Query Builder)

### Authorization
```php
// Role-based route protection
if (session()->get('role') !== 'admin') {
    throw new PageNotFoundException();
}
```

## 📊 Database Relationships

```
users (1) -----> (n) absensi
mata_kuliah (1) -> (n) jadwal
jadwal (1) -----> (n) token
jadwal (1) -----> (n) absensi
```

### Key Relationships
- User has many Absensi
- MataKuliah has many Jadwal
- Jadwal has many Token
- Jadwal has many Absensi

## 🚨 Known Limitations

### Session Override Issue
- **Problem:** Browser tabs share same session cookie
- **Impact:** Login different user in new tab overwrites session
- **Workaround:** 
  - Use different browsers for different roles
  - Use incognito mode for second user
  - Follow proper testing workflow (login → test → logout)

### Token Security
- Tokens are simple 6-character codes
- No encryption (suitable for classroom environment)
- Time-based validation only

## 🔄 Future Enhancements

### Planned Features
- [ ] QR Code token generation
- [ ] Real-time attendance monitoring
- [ ] Email notifications
- [ ] Mobile responsive design
- [ ] Export to Excel/PDF
- [ ] Attendance statistics dashboard

### Technical Improvements
- [ ] API endpoints for mobile app
- [ ] Better session management
- [ ] Token encryption
- [ ] Audit logging
- [ ] Performance optimization

## 📞 Support & Contribution

### Development Environment
- **Framework:** CodeIgniter 4.6.4
- **PHP Version:** 8.2+
- **Database:** MySQL 8.0+
- **Frontend:** Bootstrap 5.1.3

### File Structure
```
project/
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   ├── Database/
│   └── Config/
├── public/
├── writable/
└── system/
```

### Contributing
1. Fork the repository
2. Create feature branch
3. Make changes
4. Test thoroughly
5. Submit pull request

---

**© 2026 Sistem Absensi Online - Built with CodeIgniter 4**