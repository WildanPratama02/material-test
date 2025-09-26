# Material Test System AI Agent Instructions

## Project Overview
This is a PHP-based web application for managing material testing and quality control processes. The system is built on the Sneat Bootstrap admin template and uses a MySQL database.

## Architecture

### Core Components
- `/config` - Database connection and configuration files
- `/includes` - Core functionality (authentication, RBAC, common functions)
- `/pages` - Feature-specific modules organized by functionality
- `/assets` - Static resources (CSS, JS, images)

### Key Patterns

1. Authentication & Authorization
```php
// User authentication check pattern
require_once "../../includes/functions.php";
redirect_if_not_logged_in();

// Role-based access control (RBAC)
require_permission("view_data"); // or other permission names
```

2. Database Operations
```php
// Use the global $koneksi object from config/koneksi.php
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $param);
$stmt->execute();
```

3. API Integration
```php
// External API calls pattern (see incomingmat_admin.php)
$apiUrl = "http://192.168.44.149/apidata/Qip/incomingStatus/{$start_date}/{$end_date}/";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
```

## Development Workflow

### Local Setup
1. Requires XAMPP (Apache + MySQL)
2. Place code in `htdocs/material_test`
3. Import `db_mat_status.sql` to create database schema

### Key Dependencies
- Bootstrap 5 (UI Framework)
- DataTables (Table Management)
- Font Awesome (Icons)
- jQuery (DOM manipulation)

### Asset Management
- Custom styles in `/assets/css`
- Vendor libraries in `/assets/vendor`
- JavaScript modules in `/assets/js`

## Common Tasks

### Adding New Pages
1. Create PHP file in appropriate `/pages/{module}` directory
2. Include authentication and permission checks
3. Use standard template structure from existing pages
4. Add menu entry if needed in page layout

### Database Operations
Always use prepared statements:
```php
$stmt = $koneksi->prepare("SELECT * FROM table WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
```

### Security Considerations
1. Always sanitize user input with `htmlspecialchars()`
2. Use RBAC for access control
3. Validate permissions before sensitive operations
4. Use prepared statements for all SQL queries

## Debugging Tips
1. Check PHP error logs in XAMPP/logs
2. Use browser dev tools for JavaScript/network issues
3. Enable error reporting in development:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## Project Conventions

### File Organization
- Module-based directory structure in `/pages`
- Shared utilities in `/includes`
- Configuration in `/config`

### Naming Conventions
- Files: lowercase with underscores (e.g., `incomingmat_admin.php`)
- Functions: lowercase with underscores (e.g., `redirect_if_not_logged_in()`)
- Database: table names in snake_case

### Code Style
- Use prepared statements for SQL
- Sanitize output with htmlspecialchars
- Include authentication checks at start of files
- Comment complex business logic
- Use consistent indentation (spaces preferred)