# 🎯 Backend Complete Setup & Developer Guide

## 📁 Backend Structure Overview

```
backend/
├── api/                      # HTTP Endpoints
│   ├── auth.php             # Login, Register, Profile
│   ├── qrcode.php           # Create/List/Close Sessions
│   ├── attendance.php       # Scan, History, Records
│   ├── user.php             # User Profile & Updates
│   └── admin.php            # Admin Functions
│
├── config/                  # Configuration
│   ├── Database.php         # Database connection
│   └── config.php           # App settings & constants
│
├── models/                  # Data Models
│   ├── User.php            # User operations
│   ├── Attendance.php      # Attendance operations
│   └── QRCodeSession.php   # Session operations
│
├── repositories/            # Data Access Layer
│   ├── UserRepository.php
│   ├── AttendanceRepository.php
│   └── QRCodeSessionRepository.php
│
├── services/                # Business Logic Layer
│   ├── AuthService.php
│   ├── AttendanceService.php
│   ├── QRCodeService.php
│   └── UserManagementService.php
│
├── middleware/              # Request Handlers
│   ├── Auth.php            # JWT verification
│   └── CORS.php            # Cross-origin handling
│
├── utils/                   # Helper Functions
│   ├── Response.php         # Response formatting
│   └── JWT.php             # Token generation
│
├── index.php               # Main Router
├── .htaccess               # URL Rewriting
├── setup_database.sql      # Database setup
│
├── SETUP.md                # Installation guide
├── ADDING_ROUTES.md        # How to add features
└── API_REFERENCE.md        # API documentation
```

---

## ⚡ Quick Start (5 minutes)

### 1. Setup Database
```bash
# Copy SQL script from: backend/setup_database.sql
# Run in MySQL:
mysql -u root < backend/setup_database.sql
```

### 2. Configure Backend
Edit `backend/config/Database.php`:
```php
private $host = 'localhost';
private $db_name = 'qr_attendance';
private $user = 'root';
private $password = '';
```

### 3. Deploy to Web Server
```bash
# Copy entire backend folder to:
# Apache: /var/www/html/qrscanattend/backend
# XAMPP: C:\xampp\htdocs\qrscanattend\backend
```

### 4. Test Connection
```
Visit: http://localhost/backend/
```

### 5. Connect Flutter
Edit `lib/services/api_service.dart`:
```dart
static const String BASE_URL = 'http://192.168.1.100/backend';
```

---

## 🔄 How Everything Works Together

### 1. **Student Logs In**
```
Flutter App → Login Form
    ↓
POST /api/auth/login
    ↓
auth.php → AuthService → UserRepository
    ↓
Database: Check email & password
    ↓
Generate JWT token
    ↓
Return token to Flutter
    ↓
Flutter stores token for future requests
```

### 2. **Teacher Creates QR Session**
```
Teacher App → Create Session Form
    ↓
POST /api/qrcode/create
    ↓
qrcode.php → Verify Teacher Token
    ↓
QRCodeService → QRCodeSessionRepository
    ↓
Database: Create new session with QR code
    ↓
Return QR code to Teacher
    ↓
Teacher displays QR code on screen
```

### 3. **Student Scans QR Code**
```
Student App → Camera/QR Scanner
    ↓
Scan QR code
    ↓
POST /api/attendance/scan
    ↓
attendance.php → Verify Student Token
    ↓
AttendanceService → Check if QR is valid
    ↓
AttendanceRepository → Check if already marked
    ↓
Database: Insert attendance record
    ↓
Return success message
    ↓
Flutter shows "Attendance Recorded!"
```

---

## 🛠️ Layer-by-Layer Explanation

### **Model Layer** (`models/`)
- Handles database operations directly
- One model per table
- Example: `User.php` → `users` table

### **Repository Layer** (`repositories/`)
- Acts as a bridge between Service and Model
- Provides clean interface for data operations
- Example: `UserRepository.create()` calls `User.create()`

### **Service Layer** (`services/`)
- Contains business logic
- Validates input
- Coordinates between repositories
- Returns standardized responses

### **API Layer** (`api/`)
- Receives HTTP requests
- Calls services
- Returns JSON responses
- Handles authentication

---

## 🔐 Authentication Flow

```
1. Login Request
   ↓
2. Verify Email & Password
   ↓
3. Generate JWT Token (valid 24 hours)
   ↓
4. Return Token to Client
   ↓
5. Client stores token
   ↓
6. For future requests, send:
   Authorization: Bearer [TOKEN]
   ↓
7. Server verifies token
   ↓
8. Extract user ID and role
   ↓
9. Check permissions
   ↓
10. Process request
```

---

## 📱 Frontend (Flutter) Integration

### Install HTTP Package
```yaml
# pubspec.yaml
dependencies:
  http: ^1.1.0
```

### Create API Service
```dart
// lib/services/api_service.dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class ApiService {
  static const String BASE_URL = 'http://192.168.1.100/qrscanattend/backend';
  static String? _token;

  // Login
  static Future<bool> login(String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse('$BASE_URL/api/auth/login'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({'email': email, 'password': password}),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success']) {
          _token = data['data']['token'];
          return true;
        }
      }
      return false;
    } catch (e) {
      print('Login error: $e');
      return false;
    }
  }

  // Scan QR
  static Future<bool> scanQR(String qrCode) async {
    try {
      final response = await http.post(
        Uri.parse('$BASE_URL/api/attendance/scan'),
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer $_token',
        },
        body: jsonEncode({'qr_code': qrCode}),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return data['success'];
      }
      return false;
    } catch (e) {
      print('Scan error: $e');
      return false;
    }
  }

  // Get Token
  static String? getToken() => _token;

  // Logout
  static void logout() {
    _token = null;
  }
}
```

### Use in UI
```dart
// lib/screens/login_screen.dart
class LoginScreen extends StatefulWidget {
  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  bool _isLoading = false;

  void _login() async {
    setState(() => _isLoading = true);

    bool success = await ApiService.login(
      _emailController.text,
      _passwordController.text,
    );

    setState(() => _isLoading = false);

    if (success) {
      // Navigate to home
      Navigator.of(context).pushReplacementNamed('/home');
    } else {
      // Show error
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Login failed')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Login')),
      body: Column(
        children: [
          TextField(
            controller: _emailController,
            decoration: InputDecoration(labelText: 'Email'),
          ),
          TextField(
            controller: _passwordController,
            decoration: InputDecoration(labelText: 'Password'),
            obscureText: true,
          ),
          ElevatedButton(
            onPressed: _isLoading ? null : _login,
            child: _isLoading ? CircularProgressIndicator() : Text('Login'),
          ),
        ],
      ),
    );
  }
}
```

---

## ✅ Implementation Checklist

- [ ] Database created with `setup_database.sql`
- [ ] `config/Database.php` configured with your credentials
- [ ] Backend files deployed to web server
- [ ] CORS configured for your mobile IP
- [ ] `.htaccess` enabled on Apache
- [ ] Tested with `http://localhost/qrscanattend/backend/`
- [ ] JWT_SECRET changed in `config/config.php`
- [ ] Flutter `ApiService` created and tested
- [ ] Login page connected to backend
- [ ] QR scanning integrated

---

## 🧪 Testing Endpoints

### Test with Postman or cURL

**Test 1: Register**
```bash
curl -X POST http://localhost/qrscanattend/backend/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email":"test@example.com",
    "name":"Test User",
    "password":"test123",
    "password_confirm":"test123",
    "role":"student",
    "class_section":"Grade 10-A"
  }'
```

**Test 2: Login**
```bash
curl -X POST http://localhost/qrscanattend/backend/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"test123"}'
```

Save the returned token and use it for:

**Test 3: Get Profile**
```bash
curl -X GET http://localhost/qrscanattend/backend/api/auth/profile \
  -H "Authorization: Bearer [YOUR_TOKEN]"
```

---

## 🐛 Common Issues & Fixes

### "404 Not Found"
- Check `.htaccess` exists in `backend/` folder
- Enable `mod_rewrite` in Apache
- Check file paths are correct

### "Database Connection Error"
- Verify MySQL is running
- Check credentials in `config/Database.php`
- Ensure database `qr_attendance` exists

### "CORS Error"
- Add your mobile IP to `$allowed_origins` in `middleware/CORS.php`
- Or use `*` for development (not production)

### "Unauthorized" / "Invalid Token"
- Ensure token is sent in `Authorization` header
- Check token hasn't expired (24 hours)
- Verify token format: `Bearer [TOKEN]`

---

## 📚 Documentation Files

1. **SETUP.md** - Installation and configuration
2. **ADDING_ROUTES.md** - How to add new features
3. **API_REFERENCE.md** - All endpoints documented

---

## 🚀 Next Steps

### When Ready to Add New Feature:

1. Read **ADDING_ROUTES.md**
2. Create Model → Repository → Service → API Endpoint
3. Test with Postman
4. Integrate with Flutter
5. Test end-to-end

### Example: Adding "Excused Absence" Feature
- Create `ExcusedAbsence` model
- Create `ExcusedAbsenceRepository`
- Create `ExcusedAbsenceService`
- Create `/api/excused.php` endpoint
- Add table in database
- Connect Flutter UI

---

## 💡 Best Practices

1. **Always validate input** in services
2. **Return consistent responses** with success/message/data
3. **Check authorization** before processing
4. **Log errors** for debugging
5. **Use prepared statements** to prevent SQL injection
6. **Test locally** before deploying
7. **Document new endpoints** in API_REFERENCE.md
8. **Use proper HTTP methods** (GET, POST, PUT, DELETE)
9. **Handle edge cases** (duplicate entries, expired tokens, etc.)
10. **Keep services thin** and focused on one job

---

## 🎓 Learning Resources

- PHP: https://www.php.net/manual/
- JWT: https://jwt.io/
- REST API: https://restfulapi.net/
- HTTP Methods: https://developer.mozilla.org/en-US/docs/Web/HTTP/Methods
- MySQL: https://dev.mysql.com/doc/

---

## 📞 Support

Having issues? Check:
1. SETUP.md (installation issues)
2. API_REFERENCE.md (endpoint issues)
3. ADDING_ROUTES.md (new feature issues)
4. Browser console (network requests)
5. Server error logs

---

## ✨ You're All Set!

Your backend is now:
✅ **Organized** - Clean layer architecture
✅ **Scalable** - Easy to add new features
✅ **Secure** - JWT authentication & validation
✅ **Documented** - Comprehensive guides included
✅ **Ready to Connect** - Flutter integration ready

**Happy coding!** 🎉

