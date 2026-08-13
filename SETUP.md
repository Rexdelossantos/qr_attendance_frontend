# 🚀 PHP Backend Setup Guide

## 📋 Prerequisites

Before setting up the backend, you need:

- **PHP 7.4 or higher** (with MySQL extension)
- **Apache** with mod_rewrite enabled
- **MySQL 5.7 or higher**
- **Composer** (optional, for future package management)

---

## 🔧 Installation Steps

### Step 1: Database Setup

1. Open **phpMyAdmin** or **MySQL Command Line**
2. Copy the entire SQL script from `backend/setup_database.sql`
3. Run the script to create database and tables
4. Verify tables were created:
   ```sql
   SHOW TABLES IN qr_attendance;
   ```

### Step 2: Configure Database Connection

Edit `backend/config/Database.php`:

```php
private $host = 'localhost';      // Your MySQL host
private $db_name = 'qr_attendance'; // Database name
private $user = 'root';            // MySQL user
private $password = '';            // MySQL password
```

### Step 3: Configure App Settings

Edit `backend/config/config.php`:

```php
// Update these for production:
define('JWT_SECRET', 'change-this-to-random-string');
define('API_BASE_URL', 'http://rexidol.free.nf/backend');

// Update allowed origins for CORS:
$allowed_origins = [
    'http://localhost',
    'http://192.168.1.100',// Your mobile IP
    'http://10.0.2.2', // Android emulator
    
];
```

### Step 4: Deploy Backend Files

1. Copy the `backend/` folder to your web server:
   ```
   /var/www/html/qrscanattend/backend/
   or
   C:\xampp\htdocs\qrscanattend\backend\
   ```

2. Ensure directory permissions:
   ```bash
   chmod -R 755 /var/www/html/qrscanattend/backend/
   chmod -R 777 /var/www/html/qrscanattend/backend/uploads/ (if exists)
   ```

### Step 5: Test the Backend

Navigate to:
```
http://localhost/backend/
```

You should see the API welcome message with all available endpoints.

---

## 🧪 Testing Endpoints

### Using cURL

**Login Request:**
```bash
curl -X POST http://localhost/backend/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "student@example.com",
    "password": "student123"
  }'
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "token": "eyJ0eXAi...",
    "user": {
      "id": 1,
      "email": "student@example.com",
      "name": "Student Name",
      "role": "student"
    }
  }
}
```

### Using Postman

1. Create a new request
2. Set method to `POST`
3. URL: `http://localhost/backend/api/auth/login`
4. Headers:
   - `Content-Type: application/json`
5. Body (raw JSON):
   ```json
   {
     "email": "student@example.com",
     "password": "student123"
   }
   ```
6. Click **Send**

---

## 🔌 Connecting Flutter to Backend

### Update Flutter API Service

Edit `lib/services/api_service.dart`:

```dart
class ApiService {
  static const String BASE_URL = 'http://192.168.1.100/backend';
  // Change 192.168.1.100 to your computer's IP
}
```

### Test Connection

```dart
final response = await http.post(
  Uri.parse('${ApiService.BASE_URL}/api/auth/login'),
  headers: {'Content-Type': 'application/json'},
  body: jsonEncode({
    'email': 'student@example.com',
    'password': 'student123'
  }),
);
```

---

## ❌ Troubleshooting

### "404 Not Found" Error

**Solution:**
1. Ensure `.htaccess` is in the `backend/` folder
2. Enable mod_rewrite in Apache:
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```
3. Check Apache `httpd.conf` has `AllowOverride All`

### "Database Connection Error"

**Solution:**
1. Verify MySQL is running
2. Check credentials in `config/Database.php`
3. Ensure database `qr_attendance` exists

### CORS Error from Flutter

**Solution:**
1. Update `$allowed_origins` in `middleware/CORS.php`
2. Add your Flutter app's origin or use `*` for development only
3. Restart Apache

### "Invalid Token" Error

**Solution:**
1. Ensure token is sent in `Authorization` header:
   ```
   Authorization: Bearer [YOUR_TOKEN]
   ```
2. Check token hasn't expired (24 hours)
3. Verify `JWT_SECRET` matches between requests

---

## 📱 Using the API from Flutter

### Setup HTTP Client

Create `lib/services/api_service.dart`:

```dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class ApiService {
  static const String BASE_URL = 'http://192.168.1.100/backend';
  static String? token;

  // Login
  static Future<Map> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$BASE_URL/api/auth/login'),
      headers: {'Content-Type': 'application/json'},
      body: jsonEncode({'email': email, 'password': password}),
    );
    
    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      token = data['data']['token'];
      return data;
    }
    throw Exception('Login failed');
  }

  // Scan QR Code
  static Future<Map> scanQRCode(String qrCode) async {
    final response = await http.post(
      Uri.parse('$BASE_URL/api/attendance/scan'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token'
      },
      body: jsonEncode({'qr_code': qrCode}),
    );
    
    return jsonDecode(response.body);
  }

  // Get Attendance History
  static Future<Map> getAttendanceHistory() async {
    final response = await http.get(
      Uri.parse('$BASE_URL/api/attendance/history'),
      headers: {'Authorization': 'Bearer $token'},
    );
    
    return jsonDecode(response.body);
  }
}
```

---

## 🎯 Next Steps

1. ✅ Database created and populated
2. ✅ Backend deployed and tested
3. ✅ Flutter connected to API
4. 📝 Ready to add more features!

See **ADDING_ROUTES.md** for how to add new pages/endpoints.
