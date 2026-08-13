# 🔗 API Reference Documentation

## Base URL
```
http://localhost/backend
or
http://192.168.1.100/qrscanattend/backend (from mobile)
```

---

## 🔐 Authentication

All endpoints (except login/register) require a Bearer token in the Authorization header:

```
Authorization: Bearer [TOKEN]
```

### Get Token
Login first, then use the returned token in all subsequent requests.

---

## 📋 Endpoints

### 🔑 Authentication Endpoints

#### POST `/api/auth/login`
Login with email and password

**Request:**
```json
{
  "email": "student@example.com",
  "password": "student123"
}
```

**Response (Success - 200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "user": {
      "id": 1,
      "email": "student@example.com",
      "name": "Student Name",
      "role": "student",
      "class_section": "Grade 10-A"
    }
  }
}
```

**Response (Error - 400):**
```json
{
  "success": false,
  "message": "Invalid password"
}
```

---

#### POST `/api/auth/register`
Register a new account

**Request:**
```json
{
  "email": "newtudent@example.com",
  "name": "New Student",
  "password": "password123",
  "password_confirm": "password123",
  "role": "student",
  "class_section": "Grade 10-B"
}
```

**Response (Success - 201):**
```json
{
  "success": true,
  "message": "Registration successful"
}
```

---

#### GET `/api/auth/profile`
Get authenticated user's profile

**Headers:**
```
Authorization: Bearer [TOKEN]
```

**Response:**
```json
{
  "success": true,
  "message": "Profile retrieved",
  "data": {
    "id": 1,
    "email": "student@example.com",
    "name": "Student Name",
    "role": "student",
    "class_section": "Grade 10-A"
  }
}
```

---

### 📱 QR Code Endpoints (Teacher Only)

#### POST `/api/qrcode/create`
Create a new attendance session

**Request:**
```json
{
  "subject": "Mathematics",
  "class_section": "Grade 10-A",
  "duration": 5
}
```

**Response:**
```json
{
  "success": true,
  "message": "Attendance session created",
  "data": {
    "id": 1,
    "qr_code": "a1b2c3d4e5f6g7h8"
  }
}
```

---

#### GET `/api/qrcode/list`
Get all teacher's sessions

**Headers:**
```
Authorization: Bearer [TEACHER_TOKEN]
```

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "subject": "Mathematics",
      "class_section": "Grade 10-A",
      "qr_code": "a1b2c3d4",
      "status": "active",
      "created_at": "2024-05-01 10:00:00",
      "expires_at": "2024-05-01 10:05:00"
    }
  ]
}
```

---

#### POST `/api/qrcode/close`
Close an attendance session

**Request:**
```json
{
  "session_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "message": "Session closed successfully"
}
```

---

#### GET `/api/qrcode/details?session_id=1`
Get session details

**Response:**
```json
{
  "success": true,
  "message": "Session retrieved",
  "data": {
    "id": 1,
    "teacher_id": 2,
    "subject": "Mathematics",
    "class_section": "Grade 10-A",
    "qr_code": "a1b2c3d4",
    "status": "active"
  }
}
```

---

### 📊 Attendance Endpoints

#### POST `/api/attendance/scan`
Record attendance by scanning QR code

**Request:**
```json
{
  "qr_code": "a1b2c3d4",
  "location": "Classroom 101"
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Attendance recorded successfully",
  "data": {
    "subject": "Mathematics",
    "class_section": "Grade 10-A"
  }
}
```

**Response (Already Marked):**
```json
{
  "success": false,
  "message": "You are already marked present"
}
```

---

#### GET `/api/attendance/history`
Get student's attendance history

**Headers:**
```
Authorization: Bearer [STUDENT_TOKEN]
```

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "scanned_at": "2024-05-01 10:15:00",
      "location": "Classroom 101",
      "subject": "Mathematics",
      "class_section": "Grade 10-A",
      "teacher_name": "Mr. John Smith"
    }
  ]
}
```

---

#### GET `/api/attendance/session?session_id=1`
Get all attendance for a session (Teacher/Admin only)

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "student_id": 1,
      "name": "Student Name",
      "email": "student@example.com",
      "class_section": "Grade 10-A",
      "scanned_at": "2024-05-01 10:15:00"
    }
  ]
}
```

---

### 👤 User Endpoints

#### GET `/api/user/profile`
Get current user's profile

**Response:**
```json
{
  "success": true,
  "message": "Profile retrieved",
  "data": {
    "id": 1,
    "email": "user@example.com",
    "name": "User Name",
    "role": "student",
    "class_section": "Grade 10-A"
  }
}
```

---

#### PUT `/api/user/update`
Update user profile

**Request:**
```json
{
  "name": "Updated Name",
  "class_section": "Grade 10-B"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Profile updated successfully"
}
```

---

### ⚙️ Admin Endpoints (Admin Only)

#### POST `/api/admin/create`
Create a new user account

**Request:**
```json
{
  "email": "newuser@example.com",
  "name": "New User",
  "password": "password123",
  "role": "student",
  "class_section": "Grade 10-C"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Account created successfully",
  "data": {
    "email": "newuser@example.com",
    "role": "student"
  }
}
```

---

#### GET `/api/admin/students`
Get all students

**Headers:**
```
Authorization: Bearer [ADMIN_TOKEN]
```

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "email": "student1@example.com",
      "name": "Student 1",
      "role": "student",
      "class_section": "Grade 10-A"
    }
  ]
}
```

---

#### GET `/api/admin/teachers`
Get all teachers

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 2,
      "email": "teacher@example.com",
      "name": "Mr. John Smith",
      "role": "teacher",
      "class_section": "Grade 10-A"
    }
  ]
}
```

---

## 📊 Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 201 | Created - Resource created |
| 400 | Bad Request - Invalid input |
| 401 | Unauthorized - Missing or invalid token |
| 403 | Forbidden - Insufficient permissions |
| 404 | Not Found - Resource not found |
| 405 | Method Not Allowed - Wrong HTTP method |
| 500 | Server Error - Internal error |

---

## 🔄 Request/Response Flow

```
Client (Flutter)
    ↓ POST /api/auth/login
Server (PHP Backend)
    ↓ Validate email/password
    ↓ Generate JWT token
    ↓ Return token + user data
Client
    ↓ Store token
    ↓ POST /api/attendance/scan (with token)
Server
    ↓ Verify token
    ↓ Check authorization
    ↓ Process request
    ↓ Return response
Client
    ↓ Display result to user
```

---

## 🧪 Testing with cURL

### Login
```bash
curl -X POST http://localhost/backend/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"student@example.com","password":"student123"}'
```

### Scan QR Code
```bash
curl -X POST http://localhost/backend/api/attendance/scan \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer [TOKEN]" \
  -d '{"qr_code":"a1b2c3d4"}'
```

### Get Sessions (Teacher)
```bash
curl -X GET http://localhost/backend/api/qrcode/list \
  -H "Authorization: Bearer [TEACHER_TOKEN]"
```

---

## 💡 Important Notes

1. **Token Expiry:** Tokens expire after 24 hours
2. **Rate Limiting:** Not implemented yet (add in production)
3. **HTTPS:** Use HTTPS in production, not HTTP
4. **CORS:** Configure allowed origins in `middleware/CORS.php`
5. **Error Handling:** Always check `success` field in response

