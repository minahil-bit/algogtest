# 🧭 Laravel Dashboard

A simple Laravel-based dashboard that displays:
- Total Users, Orders, Revenue, and Average Order Value
- A line chart showing the **Sales Trend (last 30 days)**
- A bar chart showing **Top Products by Sales**

Built using:
- **Laravel 11+**
- **Chart.js**
- **Bootstrap 5**
- **AJAX API endpoints** for live data updates

---

## ⚙️ Setup Instructions

### 1. Clone the Repository
```bash
git clone https://github.com/your-username/laravel-dashboard.git
cd laravel-dashboard 
```
### 2. Install Dependencies
```bash
composer install
npm install
npm run dev
```
### 3. Configure Environment
Copy .env.example to .env and update database details.

```bash

cp .env.example .env
```
Then generate your application key:

```bash

php artisan key:generate
```
## 🗄️ Database Setup
### 1. Run Migrations
```bash
php artisan migrate
```
### 2. Run Seeders
Seeders populate your database with sample data for testing.

``` bash

php artisan db:seed
(If you want to rerun from scratch:)
```

## 🚀 Running the Application
### 1. Start the Local Server
```bash
php artisan serve
Your app will be available at:
👉 http://localhost:8000
```

## 2. View the Dashboard
Open in your browser:

```bash
http://localhost:8000/dashboard
```
