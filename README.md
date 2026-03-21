# ⛽ Fuel Service Management System

A full-stack web application built using **Laravel (Backend)** and **Vue.js (Frontend)** to manage fuel delivery services, riders, and orders.

---

## 🚀 Features

- 👤 User Management (Roles & Permissions)
- ⛽ Petrol Station Management
- 📦 Order Management
- 🚴 Rider Assignment System
- 📊 Dashboard for Admin
- 🔐 Authentication & Authorization

---

## 🛠️ Tech Stack

### Backend:
- Laravel 10+
- MySQL
- REST API

### Frontend:
- Vue.js (Vite)
- TypeScript

---

## 📂 Project Structure
app/Frontend → Vue.js Frontend
src/Http → Laravel Controllers
src/ → Services & Business Logic
database/ → Migrations & Seeders

---

## ⚙️ Installation

### 1. Clone the repo
```bash
git clone https://github.com/KoushikReddyVummalareddy/Fuel_Service.git
cd Fuel_Service

**Backend Setup**
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

**Frontend Setup**
cd app/Frontend
npm install
npm run dev

**🌐 API Endpoints**
/api/users
/api/orders
/api/petrol-stations
/api/riders
