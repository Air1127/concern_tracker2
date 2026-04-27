# ConcernTrack Login System

A formal PHP login system with role-based access control for students and administrators.

## Features

- **Secure Authentication**: Password hashing using PHP's `password_hash()` and `password_verify()`
- **Role-Based Access Control**: Separate dashboards for students and admins
- **Modern UI**: Responsive design with gradient backgrounds and smooth animations
- **Form Validation**: Client-side JavaScript validation with server-side verification
- **Session Management**: Secure session-based authentication
- **Remember Me**: Optional remember functionality for convenience
- **Error Handling**: Comprehensive error messages and validation feedback

## System Requirements

- PHP 7.0 or higher
- MySQL/MariaDB database
- XAMPP/WAMP/MAMP or similar web server environment

## Installation Instructions

### 1. Database Setup

1. Start your XAMPP control panel and start Apache and MySQL services
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the `database_setup.sql` file or run the SQL commands manually

### 2. File Structure

Place all files in your web server's root directory (e.g., `htdocs/concerntrack2/`):

```
concerntrack2/
├── database_setup.sql    # Database setup file
├── db.php              # Database connection
├── auth_guard.php      # Authentication middleware
├── login.php           # Login page
├── student_dashboard.php # Student dashboard
├── admin_dashboard.php  # Admin dashboard
├── logout.php          # Logout functionality
├── index.php           # Entry point (redirects to login)
├── css/
│   └── style.css       # Stylesheets
├── js/
│   └── validation.js   # JavaScript validation
└── README.md           # This file
```

### 3. Configuration

1. Open `db.php` and configure your database settings if needed:
   ```php
   $host = 'localhost';
   $dbname = 'concerntrack_db';
   $username = 'root';
   $password = ''; // Default XAMPP password is empty
   ```

### 4. Access the System

1. Open your web browser and navigate to: `http://localhost/concerntrack2/`
2. You will be redirected to the login page

## Test Accounts

### Student Accounts
- **Username**: `student1` or `student2`
- **Email**: `student@example.com` or `student2@example.com`
- **Password**: `password123`

### Admin Account
- **Username**: `admin1`
- **Email**: `admin@example.com`
- **Password**: `password123`

## File Descriptions

### Core Files

- **`login.php`**: Main login page with form validation and authentication
- **`student_dashboard.php`**: Dashboard for student users
- **`admin_dashboard.php`**: Dashboard for admin users
- **`logout.php`**: Handles session destruction and logout
- **`auth_guard.php`**: Middleware for protecting pages and checking user roles
- **`db.php`**: Database connection and session management

### Frontend Assets

- **`css/style.css`**: Modern responsive CSS styling with gradient themes
- **`js/validation.js`**: Client-side form validation and user experience enhancements

### Database

- **`database_setup.sql`**: SQL script to create database and sample users

## Security Features

1. **Password Hashing**: Uses PHP's built-in password hashing functions
2. **Session Security**: Secure session management with proper destruction
3. **SQL Injection Prevention**: Uses prepared statements with PDO
4. **Role-Based Access**: Strict role checking for page access
5. **Input Validation**: Both client-side and server-side validation
6. **CSRF Protection**: Session-based authentication prevents CSRF attacks

## Usage Instructions

### For Students

1. Login with student credentials
2. View dashboard with personal statistics
3. Submit new concerns
4. Track concern status
5. View personal reports

### For Administrators

1. Login with admin credentials
2. View system-wide statistics
3. Manage all student concerns
4. Assign concerns to staff
5. Generate reports
6. Manage user accounts

## Customization

### Adding New Users

To add new users, insert records into the `users` table:

```sql
INSERT INTO users (username, email, password, role) VALUES 
('new_student', 'new@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student');
```

**Note**: The password hash shown is for "password123". Use PHP's `password_hash()` function to generate secure hashes for new passwords.

### Modifying Styles

Edit `css/style.css` to customize:
- Color schemes (gradient colors)
- Layout and spacing
- Typography
- Responsive breakpoints

### Adding New Pages

1. Create the PHP file
2. Include `auth_guard.php` at the top
3. Use `checkRole('student')` or `checkRole('admin')` for role restrictions
4. Use `getCurrentUser()` to get logged-in user information

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check XAMPP services are running
   - Verify database credentials in `db.php`
   - Ensure database exists and tables are created

2. **Login Not Working**
   - Verify user exists in database
   - Check password is correct
   - Ensure session isn't blocked by browser settings

3. **Page Access Denied**
   - Check user role matches page requirements
   - Verify session is active
   - Clear browser cookies and try again

4. **Styling Issues**
   - Ensure CSS file path is correct
   - Check browser console for CSS errors
   - Verify file permissions

### Error Messages

- **"Database connection failed"**: Check database configuration
- **"Invalid username/email or password"**: Verify credentials
- **"Please fill in all fields"**: Complete all form fields
- **Access denied errors**: Check user role and permissions

## Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## License

This project is for educational purposes. Feel free to modify and use according to your needs.

## Support

For issues and questions, refer to the troubleshooting section or check the error messages displayed in the application.
