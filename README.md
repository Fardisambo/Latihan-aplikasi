# Laporin Lingkungan

Platform pelaporan lingkungan yang memudahkan masyarakat melaporkan masalah lingkungan.

## Fitur Utama

### 1. Sistem User Management
- **Login/Register**: Sistem autentikasi dengan role-based access
- **Profil User**: Manajemen profil dengan informasi NIK dan alamat
- **Password Management**: Fitur ubah password dengan validasi

### 2. Fitur NIK dan Alamat di Profil User

#### NIK (Nomor Induk Kependudukan)
- **Sumber Data**: Diambil dari tabel `warga` berdasarkan username
- **Akses**: User hanya dapat melihat NIK, tidak dapat mengubah
- **Tampilan**: Field read-only dengan styling khusus
- **Fallback**: Menampilkan "NIK tidak ditemukan" jika data tidak ada

#### Alamat
- **Sumber Data**: Diambil dari tabel `warga` berdasarkan username
- **Akses**: User dapat melihat dan mengubah alamat
- **Validasi**: Alamat wajib diisi (required field)
- **Update**: Perubahan alamat langsung disimpan ke tabel `warga`

### 3. Struktur Database

#### Tabel `users`
```sql
CREATE TABLE users (
  id int(11) NOT NULL AUTO_INCREMENT,
  username varchar(50) NOT NULL,
  email varchar(100) DEFAULT NULL,
  password varchar(255) NOT NULL,
  role enum('admin','rt','user') NOT NULL DEFAULT 'user',
  created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY username (username),
  UNIQUE KEY email (email)
);
```

#### Tabel `warga`
```sql
CREATE TABLE warga (
  id int(11) NOT NULL AUTO_INCREMENT,
  nik varchar(16) NOT NULL,
  nama varchar(100) NOT NULL,
  alamat text NOT NULL,
  -- ... field lainnya
  PRIMARY KEY (id),
  UNIQUE KEY nik (nik)
);
```

### 4. Implementasi Fitur

#### Query untuk Mengambil Data NIK dan Alamat
```php
// Get NIK and alamat from warga table based on username
$stmt = $conn->prepare("SELECT nik, alamat FROM warga WHERE username = ?");
$stmt->bind_param("s", $user['username']);
$stmt->execute();
$warga_result = $stmt->get_result();
$nik = '';
$alamat = '';
if ($warga_result->num_rows > 0) {
    $warga_data = $warga_result->fetch_assoc();
    $nik = $warga_data['nik'];
    $alamat = $warga_data['alamat'];
}
```

#### Update Alamat
```php
// Update alamat in warga table if provided
if (!empty($alamat)) {
    $stmt = $conn->prepare("UPDATE warga SET alamat = ? WHERE username = ?");
    $stmt->bind_param("ss", $alamat, $username);
    $stmt->execute();
}
```

### 5. Validasi

#### Client-side (JavaScript)
- Validasi username dan email wajib diisi
- Validasi alamat wajib diisi
- Validasi password (jika diubah)

#### Server-side (PHP)
- Validasi required fields: username, email, alamat
- Validasi username unik
- Validasi password strength

### 6. UI/UX Features

#### Field Styling
- **NIK**: Read-only dengan background abu-abu dan cursor disabled
- **Alamat**: Editable dengan placeholder dan styling normal
- **Pesan Informasi**: Icon dan teks penjelasan untuk setiap field

#### Responsive Design
- Bootstrap 5.3.7 untuk layout responsive
- Font Awesome untuk icons
- Custom CSS untuk styling khusus

## Cara Penggunaan

1. **Login** ke sistem dengan username dan password
2. **Akses Profil** melalui menu dropdown di navbar
3. **Lihat NIK** di field read-only (tidak dapat diubah)
4. **Edit Alamat** sesuai kebutuhan
5. **Simpan Perubahan** untuk menyimpan data

## Keamanan

- **SQL Injection Protection**: Menggunakan prepared statements
- **XSS Protection**: htmlspecialchars() untuk output
- **Password Hashing**: Menggunakan password_hash()
- **Session Management**: Validasi session untuk setiap halaman

## File yang Dimodifikasi

- `user/profil.php`: Menambahkan fitur NIK dan alamat
- `database_structure.sql`: Struktur database yang digunakan

## Catatan Penting

- NIK hanya dapat dilihat, tidak dapat diubah oleh user
- Alamat dapat diubah dan akan disimpan ke tabel warga
- Data NIK dan alamat diambil berdasarkan username user
- Jika data tidak ditemukan, akan menampilkan pesan yang sesuai
