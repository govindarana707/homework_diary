# Sample Data Documentation

## Overview
This document describes the comprehensive sample data created for the Online Homework Diary System. The sample data provides a realistic testing environment with multiple users, classes, subjects, and assignments.

## Installation

### Quick Install
1. Run the installer script: `http://localhost/homework/install_sample_data.php`
2. Follow the on-screen instructions
3. Use the provided login credentials to test the system

### Manual Install
Execute the SQL files in order:
1. `sample_data.sql` - Classes, Teachers, Subjects, Assignments
2. `sample_data_part2.sql` - Parents, Students
3. `sample_data_part3.sql` - Homework, Submissions
4. `sample_data_part4.sql` - Notifications, Settings

## Data Structure

### Users & Authentication

#### Admin User
- **Email:** admin@homework.com
- **Password:** password
- **Role:** System Administrator

#### Teachers (8 Teachers)
1. **Sarah Williams** - Mathematics & Science
   - Email: sarah.williams@school.com
   - Specialization: Mathematics & Science
   - Classes: All grades (1-5)

2. **Michael Chen** - English Literature
   - Email: michael.chen@school.com
   - Specialization: English Literature
   - Classes: All grades (1-5)

3. **Emily Rodriguez** - General Science
   - Email: emily.rodriguez@school.com
   - Specialization: General Science
   - Classes: Grades 2-5

4. **David Thompson** - History & Geography
   - Email: david.thompson@school.com
   - Specialization: Social Studies
   - Classes: All grades (1-5)

5. **James Wilson** - Primary Education
   - Email: james.wilson@school.com
   - Specialization: Primary Education
   - Classes: Grade 1 only

6. **Lisa Anderson** - Art & Creative Studies
   - Email: lisa.anderson@school.com
   - Specialization: Art & Creative Studies
   - Classes: All grades (1-5)

7. **Maria Garcia** - Physical Education
   - Email: maria.garcia@school.com
   - Specialization: Physical Education
   - Classes: All grades (1-5)

8. **Robert Taylor** - Computer Science
   - Email: robert.taylor@school.com
   - Specialization: Computer Science
   - Classes: Grades 3-5

#### Parents (20 Parents)
- Diverse professional backgrounds
- Contact information and addresses
- Each parent has 1-2 children in the system

#### Students (40 Students)
- Distributed across 10 classes
- 4 students per class section
- Unique roll numbers and admission dates
- Linked to parent accounts

### Academic Structure

#### Classes (10 Classes)
- **Grade 1:** Section A, Section B
- **Grade 2:** Section A, Section B  
- **Grade 3:** Section A, Section B
- **Grade 4:** Section A, Section B
- **Grade 5:** Section A, Section B

#### Subjects (60 Subjects)
Each class has 6-7 subjects:
- **Core Subjects:** Mathematics, English, Science, Social Studies
- **Special Subjects:** Art, Physical Education
- **Advanced Subjects:** Computer Science (Grades 3-5)

### Homework & Submissions

#### Homework Assignments (25 Assignments)
- **Mathematics:** Addition practice, multiplication tables, fractions, decimals
- **English:** Reading comprehension, creative writing, grammar, essays
- **Science:** Plant life cycle, solar system, weather observation
- **Social Studies:** Family tree, community helpers, map skills
- **Computer Science:** Coding basics, internet safety
- **Art:** Color mixing, geometric art, self-portraits
- **Physical Education:** Exercise logs, sports research

#### Submission Status Distribution
- **Reviewed:** 8 submissions (with grades and remarks)
- **Submitted:** 16 submissions (pending review)
- **Pending:** 16 submissions (not yet submitted)
- **Late:** 2 submissions (submitted after due date)

### Notifications (30 Notifications)
- **Student Notifications:** Homework alerts, reminders, grade updates
- **Parent Notifications:** Child homework alerts, performance updates
- **Teacher Notifications:** New submission alerts
- **System Notifications:** Updates, maintenance notices

## Login Credentials

All sample accounts use **password** as the password:

### Administrator
- **Email:** admin@homework.com
- **Password:** password

### Teachers
- **Email:** sarah.williams@school.com
- **Password:** password

### Parents  
- **Email:** john.johnson@email.com
- **Password:** password

### Students
- **Email:** emma.johnson@student.com
- **Password:** password

## Testing Scenarios

### 1. Admin Dashboard Testing
- View statistics and reports
- Manage users, classes, subjects
- Monitor system activity

### 2. Teacher Functionality
- Create and manage homework assignments
- Grade student submissions
- View class performance
- Communicate with students/parents

### 3. Student Experience
- View assigned homework
- Submit assignments
- Check grades and feedback
- Track progress

### 4. Parent Portal
- Monitor child's homework
- View grades and performance
- Receive notifications
- Communicate with teachers

## Data Relationships

### Family Structure Example
```
John Johnson (Parent)
├── Emma Johnson (Student - Grade 1-A)
└── Evelyn Robinson (Student - Grade 3-A)
```

### Teacher-Student Assignment Example
```
Sarah Williams (Math Teacher)
├── Grade 1-A Mathematics
├── Grade 2-A Mathematics  
├── Grade 3-A Mathematics
└── Grade 4-A Mathematics
```

## System Features Demonstrated

### Academic Management
- Multi-grade class structure
- Subject assignment per grade
- Teacher specialization and assignment

### User Management
- Role-based access control
- Parent-student relationships
- Teacher-class-subject assignments

### Homework Workflow
- Assignment creation and distribution
- Student submission process
- Teacher grading and feedback
- Parent monitoring capabilities

### Communication System
- Automated notifications
- Grade alerts
- Homework reminders
- System announcements

## Performance Considerations

### Data Volume
- **Total Records:** ~300+ records across all tables
- **User Accounts:** 69 total (1 admin + 8 teachers + 20 parents + 40 students)
- **Academic Data:** 10 classes, 60 subjects, 25 homework assignments
- **Activity Data:** 40 submissions, 30 notifications

### Query Performance
- Indexed foreign keys for fast joins
- Optimized queries for dashboard statistics
- Efficient filtering and search capabilities

## Security Notes

### Password Security
- All sample passwords use the same hash for testing
- In production, each user should have unique passwords
- Password complexity requirements should be enforced

### Data Privacy
- Sample data uses fictional information
- No real personal information is included
- Email addresses are formatted for testing only

## Customization

### Adding More Data
1. Modify the SQL files to add more records
2. Maintain referential integrity
3. Update the installer script if needed

### Modifying Structure
1. Update database schema first
2. Modify sample data accordingly
3. Test all relationships

### School-Specific Customization
1. Update school name and settings
2. Modify class structure to match your school
3. Adjust subjects and curriculum
4. Customize teacher specializations

## Troubleshooting

### Common Issues
1. **Foreign Key Constraints:** Ensure parent records exist before child records
2. **Duplicate Data:** Clear existing data before reinstalling
3. **Permission Issues:** Ensure database user has INSERT privileges

### Reset Sample Data
1. Run `install_sample_data.php` again
2. Or manually execute SQL files in order
3. Verify all tables are populated correctly

## Support

For issues with sample data:
1. Check database connection
2. Verify file permissions
3. Review SQL syntax
4. Check for missing dependencies

---

*This sample data is designed for testing and demonstration purposes only. Do not use in production environments without proper security review.*
