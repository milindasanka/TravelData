# Travel Data Laravel Platform

This is a private Laravel-based backend platform for integrating and managing airline booking data via multiple Global Distribution Systems (GDS) including **Amadeus**, **Sabre**, and **Travelport**.

Developed as part of the *Travel Data* initiative, the platform provides a secure, modular foundation for B2B booking tools and agency operations.

---

## ✈️ Features

- GDS Integration (SOAP)
  - Session authentication
  - Flight search & pricing
  - Booking creation and ticketing
  - Queue and PNR management
- Role-based access control (admin, agent, subagent)
- Subagent booking limits and dashboards
- Issuance approval workflows
- Real-time booking status tracking
- Notifications and alerts
- Modular service-ready architecture for future verticals: hotels, visas, insurance, tours

---

## ⚙️ Tech Stack

- **Laravel 12** (PHP 8.3)
- **Laravel Breeze + Inertia.js**
- **Tailwind CSS + Bootstrap 5**
- **MySQL 8**
- **Vite** for asset bundling
- **Herd** for local development

---

## 🚀 Getting Started

### 1. Requirements

- PHP 8.3+
- Composer
- MySQL
- Node.js and NPM
- Laravel Herd (or Valet)

### 2. Installation

```bash
git clone https://gitlab.com/DralaFi/travel-data-laravel.git
cd travel-data-laravel
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate
npm run dev
```

Ensure `.env` is correctly configured for your database and WSDL paths.

---

## 🔐 Access & Licensing

This project is **private and proprietary**. Unauthorized access or redistribution is strictly prohibited.

---
