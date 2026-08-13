# 🏗️ Backend Architecture & Data Flow

## 📊 System Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                    FLUTTER MOBILE APP                           │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐          │
│  │   Student   │  │   Teacher    │  │    Admin     │          │
│  │   Screen    │  │   Screen     │  │   Screen     │          │
│  └──────┬───────┘  └──────┬───────┘  └──────┬───────┘          │
│         │                 │                 │                   │
│         └─────────────────┼─────────────────┘                   │
│                           │                                     │
│                    ApiService.dart                              │
│              (HTTP Client with JWT)                             │
│                           │                                     │
└───────────────────────────┼─────────────────────────────────────┘
                            │ HTTP Requests
                            │ (GET, POST, PUT)
                            ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PHP BACKEND (Apache)                         │
│                                                                 │
│  ┌──────────────────────────────────────────────────────┐      │
│  │           Router (index.php)                         │      │
│  │      URL Routing & Middleware                        │      │
│  │    CORS.php | Auth.php | Response.php | JWT.php    │      │
│  └───────────────────┬──────────────────────────────────┘      │
│                      │                                         │
│      ┌───────────────┼───────────────┐                        │
│      ▼               ▼               ▼                         │
│  ┌────────────┐ ┌────────────┐ ┌────────────┐               │
│  │  api/      │ │  api/      │ │  api/      │               │
│  │  auth.php  │ │ qrcode.php │ │attendance  │ ... (more)   │
│  └──────┬─────┘ └──────┬─────┘ └──────┬─────┘               │
│         │               │              │                      │
│         │    Services (Business Logic)  │                      │
│         ▼               ▼              ▼                       │
│  ┌────────────────────────────────────────────┐              │
│  │ AuthService | QRCodeService | AttendanceService           │
│  │ UserManagementService                      │              │
│  └──────────────────┬─────────────────────────┘              │
│                     │                                         │
│     Repositories (Data Access Layer)                         │
│         │                                                     │
│         ▼                                                     │
│  ┌────────────────────────────────────────────┐              │
│  │ UserRepository | AttendanceRepository      │              │
│  │ QRCodeSessionRepository                    │              │
│  └──────────────────┬─────────────────────────┘              │
│                     │                                         │
│      Models (Database Operations)                            │
│         │                                                     │
│         ▼                                                     │
│  ┌────────────────────────────────────────────┐              │
│  │ User.php | Attendance.php | QRCodeSession.php            │
│  └──────────────────┬─────────────────────────┘              │
│                     │                                         │
└─────────────────────┼─────────────────────────────────────────┘
                      │ PDO / SQL Queries
                      ▼
┌─────────────────────────────────────────────────────────────────┐
│              MySQL DATABASE                                    │
│  ┌──────────┐  ┌──────────────────┐  ┌──────────────────┐    │
│  │  users   │  │ attendance_      │  │ attendance_     │    │
│  │          │  │ sessions (QR)    │  │ records         │    │
│  │ id       │  │                  │  │                 │    │
│  │ email    │  │ id               │  │ id              │    │
│  │ name     │  │ teacher_id       │  │ student_id      │    │
│  │ password │  │ qr_code          │  │ session_id      │    │
│  │ role     │  │ subject          │  │ scanned_at      │    │
│  └──────────┘  │ class_section    │  └──────────────────┘    │
│                │ status           │                          │
│                │ expires_at       │                          │
│                └──────────────────┘                          │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Request Flow - Student Scanning QR Code

```
┌─────────────────────────────────────────────────────────────┐
│ 1. FLUTTER APP - Student Opens Camera                       │
│    User taps "Scan QR Code" button                         │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 2. CAMERA - QR Code Detected                                │
│    Camera captures QR code: "a1b2c3d4e5f6g7h8"            │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 3. API CALL - POST /api/attendance/scan                     │
│    Body: {"qr_code": "a1b2c3d4e5f6g7h8"}                 │
│    Header: Authorization: Bearer [STUDENT_TOKEN]          │
└────────────────────┬────────────────────────────────────────┘
                     │ HTTP Request
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 4. BACKEND - Router (index.php)                             │
│    Receives request                                         │
│    Routes to: api/attendance.php                           │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 5. MIDDLEWARE - Authentication (Auth.php)                   │
│    ✓ Verify token is valid                                 │
│    ✓ Extract student ID from token                         │
│    ✓ Check role is 'student'                              │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 6. SERVICE - AttendanceService.scanQR()                     │
│    ✓ Validate QR code is not empty                         │
│    ✓ Check QR code exists in database                      │
│    ✓ Verify session is still active                        │
│    ✓ Check if already marked present                       │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 7. REPOSITORY - AttendanceRepository.record()               │
│    Calls Model to insert attendance record                 │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 8. MODEL - Attendance.record()                              │
│    Executes SQL:                                           │
│    INSERT INTO attendance_records                          │
│    (student_id, session_id, scanned_at)                   │
│    VALUES (123, 45, NOW())                                │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 9. DATABASE - MySQL Insert                                  │
│    ✓ Record inserted successfully                          │
│    Returns success = true                                  │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 10. RESPONSE - Return JSON Response                         │
│    {                                                       │
│      "success": true,                                      │
│      "message": "Attendance recorded successfully",        │
│      "data": {                                             │
│        "subject": "Mathematics",                           │
│        "class_section": "Grade 10-A"                       │
│      }                                                     │
│    }                                                       │
└────────────────────┬────────────────────────────────────────┘
                     │ HTTP Response
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 11. FLUTTER - Handle Response                               │
│    ✓ Parse JSON response                                   │
│    ✓ Check if success = true                               │
│    ✓ Show "Attendance Recorded!" message                   │
│    ✓ Update UI                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔐 Authentication & Token Flow

```
1. LOGIN REQUEST
   POST /api/auth/login
   {"email": "student@example.com", "password": "student123"}
           │
           ▼
2. DATABASE LOOKUP
   SELECT * FROM users WHERE email = 'student@example.com'
   Found: User {id: 1, password_hash: "$2y$10...", role: "student"}
           │
           ▼
3. PASSWORD VERIFICATION
   Check: password_verify("student123", hash) = TRUE
           │
           ▼
4. JWT TOKEN GENERATION
   Header: {alg: "HS256", typ: "JWT"}
   Payload: {sub: 1, role: "student", iat: 1234567890, exp: 1234654290}
   Signature: HMAC-SHA256(header.payload, JWT_SECRET)
   Result: "eyJ0eXAiOiJKV1QiLCJhbGc..."
           │
           ▼
5. RESPONSE TO CLIENT
   {
     "success": true,
     "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
     "user": {id: 1, email: "student@example.com", role: "student"}
   }
           │
           ▼
6. FLUTTER STORES TOKEN
   ApiService._token = "eyJ0eXAiOiJKV1QiLCJhbGc..."
           │
           ▼
7. FUTURE REQUESTS USE TOKEN
   Header: Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
           │
           ▼
8. BACKEND VERIFIES TOKEN
   - Extract header, payload, signature
   - Verify signature matches
   - Check expiry (24 hours)
   - Extract user ID and role
   - Continue processing
```

---

## 🗂️ Layer Responsibilities

### **Presentation Layer** (Flutter)
- User Interface (Pages, Widgets)
- User Interaction (Buttons, Forms)
- Display Data from Backend
- Handle Errors from API

### **API Layer** (api/*.php)
- Receive HTTP Requests
- Extract Request Data
- Call Services
- Return JSON Responses

### **Service Layer** (services/*.php)
- Business Logic & Validation
- Decision Making
- Coordinate between Repositories
- Return Standardized Responses

### **Repository Layer** (repositories/*.php)
- Abstract Data Access
- Call Models
- Handle Data Transformation
- Bridge between Services & Models

### **Model Layer** (models/*.php)
- Direct Database Operations
- SQL Query Execution
- Data Mapping

### **Database Layer** (MySQL)
- Data Persistence
- Data Retrieval
- Relationships & Constraints

---

## 🔗 Data Flow Example: Create Attendance Session

```
TEACHER (Flutter)
      │
      ├─ Click "Start Attendance"
      ├─ Enter Subject: "Math"
      ├─ Enter Class: "Grade 10-A"
      └─ POST /api/qrcode/create
                   │
                   ▼
        API ENDPOINT (api/qrcode.php)
        ├─ Verify token is valid
        ├─ Check user is a teacher
        ├─ Extract teacher_id from token
        └─ Call QRCodeService.createSession()
                   │
                   ▼
        SERVICE (QRCodeService)
        ├─ Validate input (subject, class)
        ├─ Check teacher exists
        ├─ Generate unique QR code
        ├─ Calculate expiry time (now + 5 min)
        └─ Call QRCodeSessionRepository.create()
                   │
                   ▼
        REPOSITORY (QRCodeSessionRepository)
        ├─ Pass data to model
        ├─ Call QRCodeSession.create()
        └─ Return result
                   │
                   ▼
        MODEL (QRCodeSession)
        ├─ Build SQL query
        ├─ Bind parameters
        ├─ Execute INSERT
        └─ Return new session ID
                   │
                   ▼
        DATABASE (MySQL)
        ├─ INSERT INTO attendance_sessions
        ├─ table updated
        └─ Return success
                   │
                   ▼
        BACK UP THE CHAIN
        ├─ Model returns ID
        ├─ Repository returns {id, qr_code}
        ├─ Service returns {success, message, session}
        ├─ API returns JSON response
        └─ Flutter receives response
                   │
                   ▼
        FLUTTER
        ├─ Parse JSON
        ├─ Extract QR code
        ├─ Display QR on screen
        └─ Teacher shares QR code URL or shows QR
```

---

## 🎯 How to Read This When Adding Features

### When Adding New Feature:
1. Identify what **data** you need (create table)
2. Create **Model** (database operations)
3. Create **Repository** (data access interface)
4. Create **Service** (business logic)
5. Create **API Endpoint** (HTTP interface)
6. Update **Flutter** (UI & calls)

### Example: Add "Late Marking"
```
1. Database: Add column "is_late BOOLEAN" to attendance_records
2. Model: Attendance.markLate($id)
3. Repository: AttendanceRepository.markLate($id)
4. Service: AttendanceService.markLate($record_id)
5. API: POST /api/attendance/mark-late
6. Flutter: Button to mark late
```

---

## 📱 Frontend Integration Points

### In Your Flutter Code:
```dart
// Point 1: Initialize token on login
ApiService.token = response['data']['token'];

// Point 2: Include token in all requests
'Authorization': 'Bearer ${ApiService.token}'

// Point 3: Parse response
if (data['success']) {
  // Use data['data']
}

// Point 4: Handle errors
if (!data['success']) {
  // Show data['message']
}
```

---

## ✨ Summary

```
User Action (Flutter)
    ↓
HTTP Request to Backend
    ↓
Router receives request
    ↓
Middleware verifies authentication
    ↓
Service validates and processes
    ↓
Repository accesses data
    ↓
Model executes database operations
    ↓
Response flows back up the chain
    ↓
JSON returned to Flutter
    ↓
UI Updated with result
```

This architecture ensures:
- **Clean Separation of Concerns**
- **Easy to Maintain**
- **Easy to Test**
- **Easy to Scale**
- **Reusable Code**

