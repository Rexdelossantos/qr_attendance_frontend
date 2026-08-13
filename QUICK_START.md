# 🎯 Quick Command Reference

## 📊 Current Project Status

```
✅ Backend Structure: COMPLETE
✅ Database Design: COMPLETE
✅ Authentication System: COMPLETE
✅ QR Code Management: COMPLETE
✅ Attendance System: COMPLETE
✅ Admin Functions: COMPLETE
✅ API Endpoints: 15+ endpoints ready
✅ Documentation: COMPLETE
```

---

## 🚀 Getting Started

### Step 1: Setup Database
```bash
# MySQL Command Line or phpMyAdmin
SOURCE backend/setup_database.sql;

# Or if using command line:
mysql -u root -p qr_attendance < backend/setup_database.sql
```

### Step 2: Configure Backend
```
File: backend/config/Database.php
Update: $host, $db_name, $user, $password
```

### Step 3: Deploy Backend
```bash
# Copy to your web server root
cp -r backend /var/www/html/qrscanattend/
# or for XAMPP
cp -r backend C:/xampp/htdocs/qrscanattend/
```

### Step 4: Test Backend
```
Visit: http://localhost/qrscanattend/backend/
Expected: JSON response with API endpoints list
```

### Step 5: Update Flutter Config
```dart
// File: lib/services/api_service.dart
static const String BASE_URL = 'http://192.168.1.100/backend';
```

---

## 📡 API Endpoints (15+)

### Authentication (3)
- `POST /api/auth/login` - Login
- `POST /api/auth/register` - Register
- `GET /api/auth/profile` - Get profile

### QR Code (4)
- `POST /api/qrcode/create` - Create session
- `GET /api/qrcode/list` - List sessions
- `POST /api/qrcode/close` - Close session
- `GET /api/qrcode/details` - Get details

### Attendance (3)
- `POST /api/attendance/scan` - Scan QR
- `GET /api/attendance/history` - History
- `GET /api/attendance/session` - Session records

### User (2)
- `GET /api/user/profile` - Get profile
- `PUT /api/user/update` - Update profile

### Admin (3)
- `POST /api/admin/create-account` - Create account
- `GET /api/admin/students` - List students
- `GET /api/admin/teachers` - List teachers

---

## 🔐 Role-Based Access

| Endpoint | Student | Teacher | Admin |
|----------|---------|---------|-------|
| /auth/login | ✅ | ✅ | ✅ |
| /qrcode/* | ❌ | ✅ | ✅ |
| /attendance/scan | ✅ | ❌ | ❌ |
| /attendance/history | ✅ | ❌ | ❌ |
| /attendance/session | ❌ | ✅ | ✅ |
| /admin/* | ❌ | ❌ | ✅ |

---

## 🧪 Test Requests

### Quick Test - Login
```bash
curl -X POST http://localhost/backend/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"student1@example.com","password":"student123"}'
```

### Quick Test - Create Session (Need Teacher Token)
```bash
curl -X POST http://localhost/backend/api/qrcode/create \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TEACHER_TOKEN" \
  -d '{"subject":"Math","class_section":"Grade 10-A","duration":5}'
```

### Quick Test - Scan QR (Need Student Token)
```bash
curl -X POST http://localhost/backend/api/attendance/scan \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_STUDENT_TOKEN" \
  -d '{"qr_code":"a1b2c3d4e5f6g7h8"}'
```

---

## 📁 Key Files to Know

| File | Purpose | When to Edit |
|------|---------|-------------|
| `config/Database.php` | DB connection | Setup time |
| `config/config.php` | App settings | Setup & production |
| `api/auth.php` | Login/Register | Add auth features |
| `api/qrcode.php` | QR sessions | Add session features |
| `api/attendance.php` | Attendance | Add tracking features |
| `services/*.php` | Business logic | Add new features |
| `models/*.php` | Database operations | Add new models |

---

## ✨ Available Features

### Authentication
- ✅ Login with email/password
- ✅ Register new account
- ✅ JWT token generation
- ✅ Token verification
- ✅ Role-based access control

### Teacher Functions
- ✅ Create attendance sessions
- ✅ Generate QR codes
- ✅ View session attendance
- ✅ Close sessions
- ✅ List all sessions

### Student Functions
- ✅ Login to app
- ✅ Scan QR code
- ✅ View attendance history
- ✅ Check subject & teacher
- ✅ Prevent duplicate attendance

### Admin Functions
- ✅ Create user accounts
- ✅ List all students
- ✅ List all teachers
- ✅ Manage users

---

## 🔧 Adding New Features - Pattern

**1. Create Model** (`backend/models/YourFeature.php`)
```php
class YourFeature {
    public function create() { }
    public function getAll() { }
    public function getById($id) { }
}
```

**2. Create Repository** (`backend/repositories/YourFeatureRepository.php`)
```php
class YourFeatureRepository {
    public function create(...) { }
    public function getAll() { }
}
```

**3. Create Service** (`backend/services/YourFeatureService.php`)
```php
class YourFeatureService {
    public function performAction() { }
}
```

**4. Create API** (`backend/api/yourfeature.php`)
```php
case 'action':
    $result = $service->performAction();
    Response::success($result['message']);
    break;
```

---

## 🐛 Troubleshooting Quick Fixes

| Issue | Solution |
|-------|----------|
| 404 Not Found | Check `.htaccess` exists, enable `mod_rewrite` |
| DB Connection Error | Verify MySQL running, check credentials |
| CORS Error | Add mobile IP to allowed origins in CORS.php |
| Token Invalid | Send token in `Authorization: Bearer TOKEN` header |
| Permission Denied | Check user role matches endpoint requirements |
| SQL Error | Ensure all tables created from `setup_database.sql` |

---

## 📞 When You Need to Modify

### Add User Field (e.g., phone_number)
1. Add column in `setup_database.sql`
2. Add property in `models/User.php`
3. Update `repositories/UserRepository.php`
4. Update `services/UserManagementService.php`
5. Update `api/user.php` or `api/admin.php`

### Add New Endpoint Type (e.g., Reports)
1. Create `backend/api/reports.php`
2. Create `backend/services/ReportService.php`
3. Create `backend/repositories/ReportRepository.php`
4. Document in `API_REFERENCE.md`
5. Connect in Flutter

### Modify Response Format
- Edit `utils/Response.php`
- Update all API files if changing structure
- Update Flutter API service to match

---

## 📚 Documentation

| File | Contains |
|------|----------|
| `README.md` | Overview & structure |
| `SETUP.md` | Installation guide |
| `API_REFERENCE.md` | All endpoints |
| `ADDING_ROUTES.md` | How to add features |
| This file | Quick commands |

---

## ✅ Before Going Live

- [ ] Change `JWT_SECRET` in `config/config.php`
- [ ] Update `API_BASE_URL` to your domain
- [ ] Configure CORS origins correctly
- [ ] Test all endpoints with actual data
- [ ] Enable HTTPS in production
- [ ] Set up error logging
- [ ] Create database backups
- [ ] Test with multiple users
- [ ] Load test the API
- [ ] Document any customizations

---

## 🎓 Learning Path

1. **Understand Structure** → Read `README.md`
2. **Setup Backend** → Follow `SETUP.md`
3. **Test Endpoints** → Use commands above
4. **Connect Flutter** → Use `api_service.dart` example
5. **Add Features** → Follow `ADDING_ROUTES.md`
6. **Deploy** → Move to production server

---

## 💾 Database Tables

```sql
-- Main tables
users                    -- All users (students, teachers, admins)
attendance_sessions      -- QR code sessions created by teachers
attendance_records       -- Individual attendance records

-- Relationships
attendance_sessions.teacher_id → users.id
attendance_records.student_id → users.id
attendance_records.session_id → attendance_sessions.id
```

---

## 🎯 Common Workflows

### Workflow 1: Student Marks Attendance
```
1. Student logs in → Get token
2. See QR code on screen/page
3. Open camera → Scan QR
4. POST /api/attendance/scan with QR code
5. Get success response
6. Attendance recorded in database
```

### Workflow 2: Teacher Creates Session
```
1. Teacher logs in → Get token
2. Click "Start Attendance"
3. Enter subject & class
4. POST /api/qrcode/create
5. Get QR code
6. Display QR on screen
7. Students scan to mark attendance
```

### Workflow 3: Admin Creates Account
```
1. Admin logs in → Get token
2. Click "Add User"
3. Enter email, name, password, role
4. POST /api/admin/create
5. Account created in database
6. Send credentials to user
```

---

## 📋 Success Checklist

- ✅ Database setup complete
- ✅ Backend deployed
- ✅ API responding at `http://localhost/qrscanattend/backend/`
- ✅ Can login with test account
- ✅ Can create QR session
- ✅ Can scan QR and mark attendance
- ✅ Flutter connected to backend
- ✅ All features tested locally
- ✅ Ready for deployment

**You're all set! Start building! 🚀**

