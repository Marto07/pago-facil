# 💳 PagoFacil

Web application designed to simulate a real-world payment gateway integration using Mercado Pago.

PagoFacil allows users to browse products, manage a shopping cart, validate stock availability, generate purchase orders, and complete payments through Mercado Pago Checkout Pro.

The project focuses on building a realistic e-commerce payment flow using Laravel, emphasizing business logic, order lifecycle management, webhook handling, and backend-driven architecture.

## 🧰 Tech Stack

- Laravel
- Laravel Breeze
- Tailwind CSS
- Alpine.js
- Mercado Pago Checkout Pro

## 🎯 Purpose

This project was built to practice:

- Real-world payment gateway integration
- Mercado Pago Checkout Pro implementation
- Webhook handling and asynchronous payment confirmation
- Shopping cart and checkout systems
- Stock validation and inventory protection
- Order generation and approval workflows
- Authentication and protected user flows
- Service-oriented backend architecture
- Reusable business logic patterns
- Blade component composition

## 🏗️ Architecture

The project follows a classic Laravel MVC structure while introducing additional layers to organize business logic more cleanly.

Core structure
Models
Controllers
Blade Views
Additional patterns used
Services → reusable business logic
Actions → complex application flows and use cases
Blade Components → reusable and composable UI sections

Examples of responsibilities:

Preparing Mercado Pago checkout data
Validating stock before purchase
Generating orders from cart items
Handling payment approval through webhooks
Reusing checkout and cart-related business rules

The architecture was designed to stay simple while still reflecting patterns commonly used in real-world Laravel applications.

## 🛒 Main Features
- Product listing
- Shopping cart system
- Quantity and stock validation
- Order creation
- Mercado Pago Checkout Pro integration
- Payment preference generation
- Webhook payment processing
- Automatic order approval after successful payment
- Authentication with Laravel Breeze
- Protected checkout flow

## 🔄 Payment Flow

The application follows a complete payment lifecycle:

1. User adds products to the cart
1. Cart validates available stock
1. System generates a pending order
1. Mercado Pago Checkout Pro preference is created
1. User completes payment externally
1. Mercado Pago sends a webhook notification
1. Application processes the webhook
1. Order status is updated automatically
1. Stock is confirmed and purchase finalized

This project was built specifically to understand how asynchronous payment systems work in production-like environments.



---

## ⚙️ Installation

Follow these steps to run the project locally.

## Requirements

Make sure you have installed:

- PHP 8+
- Composer
- Node.js & npm
- MySQL **or** SQLite

---

## 1. Clone the repository

```bash
git clone https://github.com/marto07/pago-facil.git
cd tomotrack
```

## 2. Install dependencies

```bash
composer install
npm install
```

## 3. Configure environment

Copy the example environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

## 4. Configure database

You can use MySQL or SQLite.

Option A — MySQL

Create a database and update .env:


```bash
DB_CONNECTION=mysql
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Option B — SQLite (recommended for quick setup)

Update .env:

```bash
DB_CONNECTION=sqlite
```
## 5. Configure Mercado Pago credentials

Add your Mercado Pago credentials to .env:

```bash
MERCADOPAGO_ACCESS_TOKEN=your_access_token
MERCADOPAGO_PUBLIC_KEY=your_public_key
```

## 5. Run migrations and optionally seed the database

```bash
php artisan migrate
php artisan db:seed # optional
```

## 6. Start development server

```bash
composer run dev
```

This will run the Laravel API server and Vite development server.

## 🔐 Authentication

This project uses Laravel Breeze authentication.

Basic features included:

- Login
- Register
- Protected routes
- Email verification 

---
## 📦 Order & Payment Handling

Orders are generated before payment confirmation and initially stored as pending.

Payment approval is handled asynchronously through Mercado Pago webhooks, allowing the application to:

Verify payment state securely
Prevent fake client-side confirmations
Update orders reliably
Keep stock validation centralized on the backend

This mirrors how modern payment systems are typically implemented in production environments.