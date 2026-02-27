# 🧑‍💼 Laravel Job Portal System

A full-featured Job Portal web application built using **Laravel**, designed for Candidates, Companies, and Admin management.

---

## 📌 Project Overview

This Job Portal system allows companies to post jobs and manage applicants, while candidates can search, save, and apply for jobs. The system includes role-based authentication and dashboard functionality.

---

## 🚀 Features

### 👨‍💼 Candidate Panel
- Candidate Registration & Login
- Profile Management
- Job Search & Filtering
- Apply for Jobs
- Save Jobs
- Job Alerts
- View Applied Jobs

### 🏢 Company Panel
- Company Registration & Login
- Company Profile Management
- Post New Jobs
- Edit/Delete Jobs
- View Job Applicants
- Analytics Dashboard

### 🛠 Admin Panel
- Dashboard Overview
- Manage Users
- Manage Jobs
- System Monitoring

---

## 🧰 Tech Stack

- **Backend:** Laravel (PHP)
- **Database:** MySQL
- **Frontend:** Blade Templates, Bootstrap
- **Authentication:** Role-Based Middleware
- **Server:** Apache (XAMPP)

---

## ⚙️ Installation Guide

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/yourusername/Job_portal.git
```

### 2️⃣ Navigate to Project Folder

```bash
cd Job_portal
```

### 3️⃣ Install Dependencies

```bash
composer install
```

### 4️⃣ Create Environment File

```bash
copy .env.example .env
```

### 5️⃣ Generate Application Key

```bash
php artisan key:generate
```

### 6️⃣ Configure Database

Create a database in **phpMyAdmin**.

Then update `.env` file:

```
DB_DATABASE=job_portal
DB_USERNAME=root
DB_PASSWORD=
```

### 7️⃣ Run Migrations

```bash
php artisan migrate
```

### 8️⃣ Start Development Server

```bash
php artisan serve
```

Now open in browser:

```
http://127.0.0.1:8000
```

---

## 📂 Folder Structure Highlights

- `app/Models` → Database Models
- `app/Http/Controllers` → Business Logic
- `resources/views` → Frontend Blade Files
- `routes/web.php` → Application Routes
- `database/migrations` → Database Structure

---

## 🔐 Important Notes

- Do NOT upload `.env` file to GitHub.
- Make sure XAMPP MySQL and Apache are running.
- Use correct database credentials.

---

## 📈 Future Improvements

- Email Notifications
- Resume Upload System
- Job Recommendation System
- REST API Integration
- Payment Integration for Premium Jobs

---

## 👨‍💻 Developer

**Rajat Kohli**  
Full Stack Developer (Laravel | Django | React)

---

## 📄 License

This project is open-source and available for educational purposes.