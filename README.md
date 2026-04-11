Leave Management System

📌 Project Overview

The Leave Management System is a web-based application developed to help organizations manage employee leave requests efficiently. It allows employees to apply for leave and administrators to review, approve, or reject those requests.

This system reduces manual paperwork and provides a centralized platform to manage leave records.

🚀 Features
Employee registration and login
Apply for leave
View leave history
Admin dashboard
Approve or reject leave requests
Employee management
Leave status tracking
Secure authentication

🛠️ Technologies Used
Backend: Laravel (PHP Framework)
Frontend: HTML, CSS, Bootstrap
Database: MySQL
Version Control: Git & GitHub

📂 Project Structure
Leave-Management-System
│
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
└── tests/

⚙️ Installation Guide
1. Clone the Repository
git clone https://github.com/your-username/leave-management-system.git
2. Navigate to Project Folder
cd leave-management-system
3. Install Dependencies
   
composer install
5. Configure Environment

Copy the example environment file:

cp .env.example .env

Update the database configuration in the .env file.

5. Generate Application Key
php artisan key:generate

7. Run Database Migrations
php artisan migrate

9. Start the Development Server
php artisan serve

Open your browser and go to:

http://127.0.0.1:8000

👤 User Roles
Employee
Apply for leave
View leave status
View leave history

Admin
Manage employees
View all leave requests
Approve or reject leave requests

Screenshots
1. Dashboard
    <img width="1912" height="861" alt="image" src="https://github.com/user-attachments/assets/09dcde94-cfde-4ece-bc98-9c9e8568d22d" />


