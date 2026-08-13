# 📚 How to Add New Routes & Features

## 🔄 Architecture Overview

```
Flutter (Client)
    ↓ HTTP Request
Backend API
    ↓
Router (index.php)
    ↓
API Endpoint (api/[resource].php)
    ↓
Service (business logic)
    ↓
Repository (data access)
    ↓
Model (database operations)
    ↓
Database (MySQL)
```

---

## ➕ Adding a New Feature (Step by Step)

### Example: Add "Class Management" feature

#### Step 1: Create the Model

File: `backend/models/Class.php`

```php
<?php
class ClassModel {
    private $db;
    private $table = 'classes';

    public $id;
    public $name;
    public $section;
    public $teacher_id;

    public function __construct($db) {
        $this->db = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (name, section, teacher_id) 
                  VALUES (:name, :section, :teacher_id)";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':section', $this->section);
        $stmt->bindParam(':teacher_id', $this->teacher_id);

        return $stmt->execute();
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
```

#### Step 2: Create the Repository

File: `backend/repositories/ClassRepository.php`

```php
<?php
class ClassRepository {
    private $class;

    public function __construct($db) {
        $this->class = new ClassModel($db);
    }

    public function create($name, $section, $teacher_id) {
        $this->class->name = $name;
        $this->class->section = $section;
        $this->class->teacher_id = $teacher_id;
        return $this->class->create();
    }

    public function getAll() {
        return $this->class->getAll();
    }

    public function getById($id) {
        return $this->class->getById($id);
    }
}
```

#### Step 3: Create the Service

File: `backend/services/ClassService.php`

```php
<?php
class ClassService {
    private $classRepository;

    public function __construct(ClassRepository $classRepository) {
        $this->classRepository = $classRepository;
    }

    public function createClass($name, $section, $teacher_id) {
        if (empty($name) || empty($section)) {
            return ['success' => false, 'message' => 'Name and section are required'];
        }

        if ($this->classRepository->create($name, $section, $teacher_id)) {
            return ['success' => true, 'message' => 'Class created successfully'];
        }

        return ['success' => false, 'message' => 'Failed to create class'];
    }

    public function getAllClasses() {
        $classes = $this->classRepository->getAll();
        return ['success' => true, 'classes' => $classes];
    }

    public function getClassById($id) {
        $class = $this->classRepository->getById($id);
        
        if (!$class) {
            return ['success' => false, 'message' => 'Class not found'];
        }

        return ['success' => true, 'class' => $class];
    }
}
```

#### Step 4: Create the API Endpoint

File: `backend/api/class.php`

```php
<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../config/Database.php');
require_once(__DIR__ . '/../../config/config.php');
require_once(__DIR__ . '/../../utils/Response.php');
require_once(__DIR__ . '/../../utils/JWT.php');
require_once(__DIR__ . '/../../middleware/Auth.php');
require_once(__DIR__ . '/../../models/Class.php');
require_once(__DIR__ . '/../../repositories/ClassRepository.php');
require_once(__DIR__ . '/../../services/ClassService.php');

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

$database = new Database();
$db = $database->connect();
$classRepository = new ClassRepository($db);
$classService = new ClassService($classRepository);

$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'create':
        if ($method !== 'POST') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        Auth::hasRole($payload, ROLE_TEACHER);
        $teacher_id = Auth::getUserId($payload);

        $name = $input['name'] ?? '';
        $section = $input['section'] ?? '';

        $result = $classService->createClass($name, $section, $teacher_id);

        if ($result['success']) {
            Response::created($result['message']);
        } else {
            Response::error($result['message']);
        }
        break;

    case 'list':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }

        $result = $classService->getAllClasses();
        Response::success($result['message'], $result['classes']);
        break;

    case 'details':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }

        $id = $_GET['id'] ?? '';

        if (empty($id)) {
            Response::error('Class ID is required');
        }

        $result = $classService->getClassById($id);

        if ($result['success']) {
            Response::success($result['message'], $result['class']);
        } else {
            Response::notFound($result['message']);
        }
        break;

    default:
        Response::notFound('Endpoint not found');
}
```

#### Step 5: Add Database Table

Add to `backend/setup_database.sql`:

```sql
CREATE TABLE classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    section VARCHAR(100) NOT NULL,
    teacher_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (teacher_id) REFERENCES users(id),
    INDEX idx_teacher (teacher_id)
);
```

#### Step 6: Use in Flutter

```dart
// In your Flutter code
final response = await http.get(
  Uri.parse('${ApiService.BASE_URL}/api/class/list'),
  headers: {
    'Authorization': 'Bearer ${ApiService.token}',
  },
);

final data = jsonDecode(response.body);
if (data['success']) {
  List classes = data['data'];
  // Use classes in your UI
}
```

---

## 🎯 Quick Reference: Adding New Routes

### 1️⃣ Model (database operations)
```php
class YourModel {
    public function create() { }
    public function getAll() { }
    public function getById($id) { }
    public function update() { }
    public function delete($id) { }
}
```

### 2️⃣ Repository (data access)
```php
class YourRepository {
    public function create(...) { }
    public function getAll() { }
    public function getById($id) { }
}
```

### 3️⃣ Service (business logic)
```php
class YourService {
    public function performAction() {
        // Validate
        // Call repository
        // Return response
    }
}
```

### 4️⃣ API Endpoint (`/api/your-resource.php`)
```php
$action = $_GET['action'] ?? '';
switch ($action) {
    case 'list':
        // GET /api/your-resource/list
        break;
    case 'create':
        // POST /api/your-resource/create
        break;
}
```

---

## 🔐 Access Control

### Student Only
```php
Auth::verify();
Auth::hasRole($payload, ROLE_STUDENT);
```

### Teacher Only
```php
Auth::verify();
Auth::hasRole($payload, ROLE_TEACHER);
```

### Teacher or Admin
```php
Auth::verify();
Auth::isTeacherOrAdmin($payload);
```

### Admin Only
```php
Auth::verify();
Auth::hasRole($payload, ROLE_ADMIN);
```

---

## 📊 Response Format

All responses follow this format:

```json
{
    "success": true/false,
    "message": "Description",
    "data": { },
    "timestamp": "2024-05-01 10:30:00"
}
```

---

## ✅ Checklist for New Feature

- [ ] Created Model class
- [ ] Created Repository class
- [ ] Created Service class
- [ ] Created API endpoint file
- [ ] Added database table (if needed)
- [ ] Tested with Postman/cURL
- [ ] Updated Flutter frontend
- [ ] Tested end-to-end

---

## 🚀 Common Endpoints Pattern

```
GET  /api/[resource]/list           → Get all items
GET  /api/[resource]/details        → Get single item
POST /api/[resource]/create         → Create item
PUT  /api/[resource]/update         → Update item
DELETE /api/[resource]/delete       → Delete item
```

---

## 💡 Tips

1. **Always validate input** before processing
2. **Use try-catch** for database operations
3. **Return consistent** error messages
4. **Test each endpoint** before connecting Flutter
5. **Document** your new endpoints in this file
6. **Use proper HTTP methods** (GET, POST, PUT, DELETE)
7. **Implement proper authentication** where needed

---

## 🐛 Debugging

### Check logs
```bash
tail -f /var/log/apache2/error.log
```

### Test endpoint
```bash
curl -X GET "http://localhost/backend/api/class/list"
```

### Check database
```sql
SELECT * FROM classes;
DESCRIBE classes;
```

