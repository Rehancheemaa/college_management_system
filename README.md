# College Management System

A comprehensive Laravel-based college management system for managing students, teachers, courses, departments, results, and attendance.

## Features

### Admin Features
- **Student Management**: Add, edit, delete, and view student information
- **Teacher Management**: Manage teacher profiles and assignments
- **Course Management**: Create and manage courses with assignments
- **Department Management**: Organize departments and assign heads
- **Result Management**: View and manage student results
- **Reports**: Generate comprehensive reports and statistics

### Teacher Features
- **Course Management**: View assigned courses and enrolled students
- **Attendance Management**: Mark and track student attendance
- **Result Management**: Enter and manage student grades
- **Student Management**: View and manage students in assigned courses

### Student Features
- **Course Viewing**: View enrolled courses and course details
- **Result Viewing**: Check grades and academic performance
- **Attendance Tracking**: Monitor attendance records
- **Profile Management**: Update personal information

## Technology Stack

- **Backend**: Laravel 10
- **Frontend**: Bootstrap 5, HTML5, CSS3, JavaScript
- **Database**: MySQL
- **Authentication**: Laravel's built-in authentication system
- **Icons**: Font Awesome

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL
- Node.js and NPM (for frontend assets)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd college_management_system
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup**
   - Create a MySQL database named `college_management`
   - Update the database credentials in `.env` file
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=college_management
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

6. **Run Migrations and Seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Build Frontend Assets**
   ```bash
   npm run build
   ```

8. **Start the Development Server**
   ```bash
   php artisan serve
   ```

## Default Login Credentials

### Admin Account
- **Email**: admin@college.edu
- **Password**: password

### Teacher Account
- **Email**: john.smith@college.edu
- **Password**: password

### Student Account
- **Email**: alice.johnson@student.college.edu
- **Password**: password

## Project Structure

```
college_management_system/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Application controllers
│   │   └── Middleware/      # Custom middleware
│   └── Models/              # Eloquent models
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── resources/
│   └── views/              # Blade templates
├── routes/
│   └── web.php             # Web routes
└── public/
    ├── css/                # Compiled CSS
    └── js/                 # Compiled JavaScript
```

## Key Features Implementation

### Authentication & Authorization
- Role-based access control (Admin, Teacher, Student)
- Custom middleware for role verification
- Secure password hashing and session management

### Database Design
- Normalized database structure
- Proper foreign key relationships
- Comprehensive data validation

### User Interface
- Responsive design with Bootstrap 5
- Modern and intuitive interface
- Mobile-friendly layout

### Data Management
- CRUD operations for all entities
- Data validation and error handling
- Bulk operations support

## API Endpoints

The system provides RESTful API endpoints for all major operations:

- **Authentication**: `/login`, `/register`, `/logout`
- **Students**: `/admin/students`, `/student/*`
- **Teachers**: `/admin/teachers`, `/teacher/*`
- **Courses**: `/admin/courses`
- **Departments**: `/admin/departments`
- **Results**: `/admin/results`, `/teacher/results`

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and questions, please contact the development team or create an issue in the repository.

## Future Enhancements

- Email notifications system
- File upload functionality
- Advanced reporting features
- Mobile application
- Real-time notifications
- Grade calculation automation
- Academic calendar management
- Fee management system
- Library management integration
