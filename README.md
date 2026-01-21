# 📘 Online Homework Diary System

A comprehensive web-based homework management platform built with PHP, MySQL, and modern web technologies.

## 🌟 Features

### 🔐 Role-Based Access Control
- **Admin**: Complete system management
- **Teacher**: Create and manage homework, review submissions
- **Student**: View homework, submit assignments
- **Parent**: Monitor child's homework and progress

### ✨ Key Functionalities
- ✅ Digital homework assignment and submission
- ✅ File upload support (PDF, DOC, DOCX, Images)
- ✅ Real-time submission tracking
- ✅ Grade and remark system
- ✅ Role-based dashboards with statistics
- ✅ Responsive modern UI with animations
- ✅ Secure authentication with password hashing
- ✅ AJAX-powered interactions
- ✅ Search and filter capabilities

## 🛠️ Technology Stack

### Frontend
- HTML5
- CSS3 (Custom Design System)
- JavaScript (ES6)
- jQuery
- Font Awesome Icons
- Google Fonts (Inter)

### Backend
- PHP 7.4+
- MySQL 5.7+
- Session Management
- File Upload Handling

### Security
- Password Hashing (bcrypt)
- SQL Injection Prevention (Prepared Statements)
- XSS Protection
- CSRF Token Implementation
- Role-Based Access Control

## 📦 Installation

### Prerequisites
- XAMPP/WAMP/LAMP installed
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Edge)

### Setup Steps

1. **Copy Project to htdocs**
   ```
   Copy the 'homework' folder to C:\xampp\htdocs\
   ```

2. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Import the database:
     - Click "Import" tab
     - Choose file: `database.sql`
     - Click "Go"

3. **Configure Database Connection** (Optional)
   - Edit `includes/db.php` if needed
   - Default credentials:
     ```php
     DB_HOST: localhost
     DB_USER: root
     DB_PASS: (empty)
     DB_NAME: homework_diary
     ```

4. **Set Permissions**
   - Create uploads directory if it doesn't exist
   - Ensure write permissions for uploads folder

5. **Access the Application**
   ```
   http://localhost/homework
   ```

## 👥 Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@homework.com | admin123 |
| **Teacher** | teacher@homework.com | admin123 |
| **Student** | student@homework.com | admin123 |
| **Parent** | parent@homework.com | admin123 |

## 📁 Project Structure

```
homework/
├── admin/              # Admin module
│   ├── dashboard.php
│   ├── teachers.php
│   ├── students.php
│   ├── parents.php
│   ├── classes.php
│   └── subjects.php
├── teacher/            # Teacher module
│   ├── dashboard.php
│   ├── homework.php
│   └── submissions.php
├── student/            # Student module
│   ├── dashboard.php
│   ├── homework.php
│   └── submissions.php
├── parent/             # Parent module
│   ├── dashboard.php
│   ├── homework.php
│   └── progress.php
├── includes/           # Core files
│   ├── db.php         # Database connection
│   ├── auth.php       # Authentication
│   ├── header.php     # Header template
│   └── footer.php     # Footer template
├── assets/            # Static assets
│   ├── css/
│   │   └── style.css  # Main stylesheet
│   └── js/
│       └── main.js    # Main JavaScript
├── uploads/           # File uploads
│   └── homework/
├── database.sql       # Database schema
├── login.php          # Login page
├── dashboard.php      # Dashboard router
└── logout.php         # Logout handler
```

## 🎨 Design Features

### Modern UI/UX
- ✨ Gradient backgrounds
- 🎭 Smooth animations and transitions
- 📱 Fully responsive design
- 🌈 Color-coded role themes
- 💫 Glassmorphism effects
- 🎯 Interactive hover states

### Color Palette
- **Primary**: Purple gradient (#667eea → #764ba2)
- **Admin**: Purple (#8b5cf6)
- **Teacher**: Blue (#3b82f6)
- **Student**: Green (#10b981)
- **Parent**: Orange (#f59e0b)

## 🔒 Security Features

1. **Authentication**
   - Secure password hashing (bcrypt)
   - Session-based authentication
   - Role-based access control

2. **Data Protection**
   - SQL injection prevention
   - XSS protection
   - Input sanitization
   - CSRF token validation

3. **File Upload Security**
   - File type validation
   - File size limits (5MB)
   - Secure file naming
   - Allowed extensions: PDF, DOC, DOCX, JPG, PNG

## 📊 Database Schema

### Main Tables
- `users` - User authentication and profiles
- `teachers` - Teacher information
- `students` - Student information
- `parents` - Parent information
- `classes` - Class management
- `subjects` - Subject management
- `homework` - Homework assignments
- `submissions` - Student submissions
- `notifications` - System notifications
- `settings` - System settings

## 🚀 Usage Guide

### For Admin
1. Login with admin credentials
2. Manage teachers, students, parents
3. Create classes and subjects
4. Assign teachers to classes
5. View system reports

### For Teachers
1. Login with teacher credentials
2. Create homework for assigned classes
3. Upload attachments
4. Review student submissions
5. Provide grades and remarks

### For Students
1. Login with student credentials
2. View assigned homework
3. Download attachments
4. Submit homework
5. Check grades and remarks

### For Parents
1. Login with parent credentials
2. Monitor child's homework
3. View submission status
4. Check grades and teacher remarks

## 🔧 Customization

### Changing Colors
Edit `assets/css/style.css` and modify CSS variables:
```css
:root {
    --primary: #6366f1;
    --secondary: #ec4899;
    /* ... more variables */
}
```

### Adding New Features
1. Create new PHP files in respective module folders
2. Follow existing code structure
3. Use authentication functions from `includes/auth.php`
4. Use database functions from `includes/db.php`

## 📝 Development Notes

### Best Practices Used
- ✅ Separation of concerns
- ✅ DRY (Don't Repeat Yourself)
- ✅ Secure coding practices
- ✅ Responsive design
- ✅ Progressive enhancement
- ✅ Graceful degradation

### Browser Compatibility
- ✅ Chrome (Latest)
- ✅ Firefox (Latest)
- ✅ Edge (Latest)
- ✅ Safari (Latest)

## 🐛 Troubleshooting

### Database Connection Error
- Check XAMPP MySQL is running
- Verify database credentials in `includes/db.php`
- Ensure database is imported correctly

### File Upload Not Working
- Check `uploads/homework/` directory exists
- Verify folder permissions (777 for testing)
- Check PHP upload settings in `php.ini`

### Login Issues
- Clear browser cache and cookies
- Check database has demo users
- Verify session is starting correctly

## 📞 Support

For issues or questions:
1. Check the troubleshooting section
2. Review the code comments
3. Verify database structure
4. Check PHP error logs

## 📄 License

This project is created for educational purposes.

## 👨‍💻 Author

Created as a comprehensive homework management solution for educational institutions.

---

**Version**: 1.0.0  
**Last Updated**: January 2026  
**Status**: Production Ready ✅
