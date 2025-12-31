# WhatsApp API by Fariz

Multi-user WhatsApp API dengan dashboard modern. Setiap pengguna bisa menghubungkan WhatsApp masing-masing via QR Code.

---

## 📋 Fitur

- ✅ Multi-session (banyak user, banyak WhatsApp)
- ✅ Dashboard responsive (HP, Tablet, Desktop)
- ✅ Kirim pesan teks
- ✅ Kirim media (gambar, video, dokumen)
- ✅ Auto-restore session saat restart
- ✅ Tema pastel modern

---

## 🛠️ Persyaratan

- **Node.js** v18+ → [Download](https://nodejs.org/)
- **PHP** 8.1+ dengan Composer
- **Laravel** 10
- **Browser** Chrome/Chromium (untuk Puppeteer)

---

## 📦 Instalasi

### 1. Clone/Download Project

```bash
cd "C:\Laravel 10\whatsapp_api"
```

### 2. Install Laravel Dependencies

```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Install Node.js Dependencies

```bash
cd wa-server
npm install
```

### 4. Struktur Folder

```
whatsapp_api/
├── app/
│   ├── Http/Controllers/WhatsAppController.php
│   └── Services/WhatsAppService.php
├── resources/views/dashboard.blade.php
├── routes/
│   ├── api.php
│   └── web.php
├── wa-server/                 # Node.js WhatsApp Server
│   ├── index.js
│   ├── package.json
│   ├── .wwebjs_auth/          # Session storage (auto-created)
│   └── uploads/               # Temporary media uploads
└── ...
```

---

## 🚀 Menjalankan Aplikasi

**Buka 2 terminal:**

### Terminal 1 - Node.js Server (Port 3001)
```bash
cd "C:\Laravel 10\whatsapp_api\wa-server"
node index.js
```

### Terminal 2 - Laravel Server (Port 8000)
```bash
cd "C:\Laravel 10\whatsapp_api"
php artisan serve
```

### Akses Dashboard
Buka browser: **http://localhost:8000/dashboard**

---

## 📡 API Endpoints

Base URL: `http://localhost:3001`

### Session Management

#### 1. Buat Session Baru
```http
POST /session/start
Content-Type: application/json

{
    "sessionId": "optional-custom-id"
}
```

**Response:**
```json
{
    "status": true,
    "message": "Session created",
    "sessionId": "abc123-def456"
}
```

---

#### 2. Ambil QR Code
```http
GET /session/qr/{sessionId}
```

**Response:**
```json
{
    "status": true,
    "qr": "data:image/png;base64,...",
    "sessionStatus": "waiting_scan"
}
```

---

#### 3. Cek Status Session
```http
GET /session/status/{sessionId}
```

**Response:**
```json
{
    "status": true,
    "sessionId": "abc123",
    "sessionStatus": "connected",
    "info": {
        "pushname": "Fariz",
        "wid": "628xxx@c.us"
    }
}
```

---

#### 4. Lihat Semua Session
```http
GET /sessions
```

**Response:**
```json
{
    "status": true,
    "sessions": [
        {
            "id": "abc123",
            "status": "connected",
            "info": { "pushname": "Fariz" }
        }
    ]
}
```

---

#### 5. Hapus Session
```http
DELETE /session/{sessionId}
```

**Response:**
```json
{
    "status": true,
    "message": "Session deleted"
}
```

---

### Kirim Pesan

#### 6. Kirim Pesan Teks
```http
POST /send-message/{sessionId}
Content-Type: application/json

{
    "number": "6281234567890",
    "message": "Halo dari API!"
}
```

**Response:**
```json
{
    "status": true,
    "data": {
        "id": "true_628xxx@c.us_3EB0..."
    }
}
```

---

#### 7. Kirim Media (Gambar/Video/Dokumen)
```http
POST /send-media/{sessionId}
Content-Type: multipart/form-data

number: 6281234567890
caption: Ini caption (opsional)
media: [file binary]
```

**Response:**
```json
{
    "status": true,
    "data": {
        "id": "true_628xxx@c.us_3EB0..."
    }
}
```

---

### Legacy Endpoint

#### 8. Kirim Pesan (Auto-select Session)
```http
POST /send-message
Content-Type: application/json

{
    "number": "6281234567890",
    "message": "Halo!"
}
```
*Otomatis menggunakan session pertama yang connected.*

---

## 📱 Format Nomor

| ❌ Salah | ✅ Benar |
|----------|----------|
| 081234567890 | 6281234567890 |
| +6281234567890 | 6281234567890 |
| 0812-3456-7890 | 6281234567890 |

**Format:** Kode negara + Nomor (tanpa 0 di depan, tanpa +, tanpa strip)

---

## 🔄 Auto-Restore Sessions

Session akan otomatis tersimpan di folder `.wwebjs_auth`. Saat server restart, semua session akan di-restore tanpa perlu scan QR ulang.

---

## ⚠️ Catatan Penting

1. **Risiko Banned**: Ini unofficial API. Hindari spam dan gunakan nomor cadangan.
2. **Puppeteer**: Membutuhkan Chrome/Chromium. Pertama kali run akan download otomatis (~150MB).
3. **File Size**: Maksimal upload 50MB per file.

---

## 🧑‍💻 Dibuat Oleh

**Fariz** - Laravel + Node.js WhatsApp Integration

contoh data yang dikirim untuk epsan text dengan CRUL

curl -X POST http://localhost:3001/send-message -H "Content-Type: application/json" -d "{\"number\": \"6281280965725\", \"message\": \"Tes Aplikasi!\"}"
