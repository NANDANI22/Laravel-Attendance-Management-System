# Laravel Attendance Management System

A web-based, role-based Attendance Management System developed using Laravel and MySQL. It provides separate Admin and User panels to efficiently manage employee records, attendance, medical leave requests, and yearly holidays.

## Key Features

### Admin Panel
- **Dashboard & Employee Management:** View, add, update, and delete employee records (CRUD operations).
- **Attendance Management:** Manage daily employee attendance with Present, Absent, and Medical Leave statuses.
- **Attendance Percentage:** Calculate employee attendance percentages based on attendance records.
- **Medical Leave Management:** View, approve, and reject employee medical leave requests.
- **Holiday Management:** Add and manage holidays and employee leave records.
- **Yearly Holiday Management:** Add, update, and manage holidays year-wise.
- **Settings:** Access and manage admin settings.
- **Secure Logout:** Logout functionality for admin users.

### User Panel
- **My Attendance:** View personal attendance records and attendance details.
- **Medical Leave Requests:** Submit medical leave applications and track their status.
- **Yearly Holiday List:** View the yearly holiday calendar.
- **Logout:** Secure logout functionality.

## Technologies Used

- **Backend:** PHP, Laravel
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript, Bootstrap
- **Tools:** VS Code, XAMPP / Local Development Environment, Git, GitHub

## Installation & Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/NANDANI22/Laravel-Attendance-Management-System.git
   ```

2. Navigate to the project directory:

   ```bash
   cd Laravel-Attendance-Management-System
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create the environment file:

   ```bash
   copy .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Create a MySQL database and configure the database credentials in the `.env` file.

7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

9. Open the application in your browser:

   ```text
   http://127.0.0.1:8000
   ```

## Author

**Nandani Masurkar**

[GitHub Profile](https://github.com/NANDANI22) | [Project Repository](https://github.com/NANDANI22/Laravel-Attendance-Management-System)
