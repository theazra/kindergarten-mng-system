# 👶 Kindergarten Management System

Full-stack web application for managing kindergarten operations, built with **Laravel (PHP)** and **MySQL** using the MVC architectural pattern.

---

## 🎥 Demo

![Demo](assets/video_demo.gif)

---

## 📌 Project Purpose

This project was developed to digitalize and simplify kindergarten administration by providing a centralized system for managing children, employees, groups, activities, enrollments, and payments.

It ensures better organization, data tracking, and controlled access for employees.

---

## 🚀 Features

- Secure authentication (login/register with session management)
- Employee management (CRUD operations)
- Group management for children with assigned leaders
- Student (Polaznik) tracking and group assignment
- Activity / sports management
- Enrollment (Upis) system for activities
- Payment tracking system (Uplate)
- Attendance and group statistics (Evidencija)
- REST API with full CRUD operations (GET, POST, PUT, DELETE)
- API testing using Postman / Insomnia
- Calendar integration for important events

---

## 🛠️ Tech Stack

| Layer | Technology |
|------|------------|
| Backend | PHP, Laravel |
| Frontend | Blade Templates |
| Database | MySQL |
| ORM | Eloquent ORM |
| Architecture | MVC |
| API Testing | Postman, Insomnia, PHPUnit |

---

## 🗄️ Database Structure

The system consists of 6 main tables:

- Zaposlenici
- Polaznici
- Razredi (Groups)
- Aktivnosti (Courses)
- Upis (Enrollments)
- Uplate (Payments)

Relationships include:
- One-to-Many
- Many-to-Many (resolved via pivot tables)

---

## ⚙️ Installation

```bash
git clone <repo-url>
cd project-folder

composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate
php artisan serve