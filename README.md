# Integrated School Management System (ISMS)

Integrated School Management System (ISMS) is a comprehensive solution designed to streamline school operations, from student admissions to teacher management and reporting.

## Prerequisites

Before you begin, ensure you have the following installed on your Windows machine:

1.  **XAMPP**: Download and install from [Apache Friends](https://www.apachefriends.org/index.html). Ensure PHP 8.2 or higher is included.
2.  **Composer**: Download and install from [getcomposer.org](https://getcomposer.org/).
3.  **Node.js & NPM**: Download and install from [nodejs.org](https://nodejs.org/).
4.  **Git**: Download and install from [git-scm.com](https://git-scm.com/).

---

## Local Development Setup (Windows + XAMPP)

Follow these steps to set up the project on your local machine:

### 1. Project Placement
Clone the repository into your XAMPP `htdocs` directory:
```bash
cd C:\xampp\htdocs
git clone <repository-url> isms
cd isms
```

### 2. Install PHP Dependencies
Open your terminal (Command Prompt or PowerShell) in the project root directory and run:
```bash
composer install
```

### 3. Install JavaScript Dependencies
Run the following commands to install and build the frontend assets:
```bash
npm install
npm run build
```

### 4. Environment Configuration
Copy the default environment file and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Database Setup
1.  Start **Apache** and **MySQL** from the XAMPP Control Panel.
2.  Open your browser and navigate to `http://localhost/phpmyadmin`.
3.  Create a new database named `isms`.
4.  Open the `.env` file in the project root and ensure the database credentials are correct:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=isms
    DB_USERNAME=root
    DB_PASSWORD=
    ```

### 6. Run Migrations and Seeders
Populate the database with the required tables and initial data:
```bash
php artisan migrate --seed
```

### 7. Storage Link
Create a symbolic link from `public/storage` to `storage/app/public` to make uploaded files accessible via the web:
```bash
php artisan storage:link
```

---

## Running the Application

There are two ways to access the application:

### Option A: Laravel Development Server (Recommended)
Run the following command in your terminal:
```bash
php artisan serve
```
Access the application at: [http://127.0.0.1:8000](http://127.0.0.1:8000)

### Option B: Directly via XAMPP
Ensure Apache and MySQL are running, then access the application at:
[http://localhost/isms/public](http://localhost/isms/public)

---

## Development
To start the Vite development server for real-time asset compiling:
```bash
npm run dev
```

## Features
-   **Student Management**: Manage student profiles, admissions, and attendance.
-   **Teacher Portal**: Tools for teachers to manage classes and grades.
-   **Human Resource**: Payroll, attendance, and staff management.
-   **AI Chat Integration**: Modern AI-powered assistant for students and staff.
-   **Customizable Grading**: Configurable GPA and grading systems.

## License
The ISMS is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
