<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="360" alt="Laravel Logo">
  </a>
</p>

<p align="center">
  <a href="#"><img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"></a>
  <a href="#"><img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel"></a>
  <a href="#"><img src="https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white" alt="Vue"></a>
  <a href="#"><img src="https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind"></a>
  <a href="#"><img src="https://img.shields.io/badge/Stripe-Integrated-635BFF?style=for-the-badge&logo=stripe&logoColor=white" alt="Stripe"></a>
</p>

# SkillSync

**SkillSync** is a premium freelance marketplace built with Laravel, Inertia.js, Vue 3, and Tailwind CSS.  
It is designed with a product-engineering mindset: secure payments, clean workflows, role-based dashboards, and a polished user experience that feels fast, modern, and dependable.

---

## Overview

SkillSync connects clients and freelancers in a structured marketplace where work can be hired, tracked, reviewed, and paid for safely.  
The platform centers on financial trust: wallet management, escrow handling, audit trails, and Stripe-powered payment flows are handled with production-grade discipline. fileciteturn0file0

---

## Core Highlights

- **Escrow-first workflow** for secure hiring and milestone-based releases.
- **Wallet and ledger system** with transaction history and financial traceability.
- **Role-based dashboards** for clients and freelancers.
- **Stripe integration** for payment sessions and webhook-driven updates.
- **SPA-style experience** using Inertia.js and Vue 3.
- **Tenant-aware architecture** to support data isolation and safer access control.
- **Security controls** like rate limiting, scoped access, and transaction safety. fileciteturn0file0

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Frontend | Inertia.js, Vue 3 (Composition API) |
| Styling | Tailwind CSS |
| Database | MySQL |
| Payments | Stripe |
| State / Utilities | VueUse |

---

## Key Features

### Financial System
- Wallet balances for each user
- Ledger-based transaction history
- Escrow lock and release flow
- Atomic database operations for financial integrity

### Marketplace Workflow
- Client posts and hires
- Freelancer proposals and bidding
- Proof-of-work submission
- Client review and approval

### Security & Reliability
- Role-based access control
- Rate-limited sensitive endpoints
- Stripe webhook verification
- Duplicate-credit protection via idempotent handling
- Tenant-scoped data access

### User Experience
- Fast page transitions
- Clean dashboard layouts
- Focused views for each role
- Premium UI feel with a modern emerald theme

---

## 📸 Screenshots

### 🏠 Landing Page

<p align="center">
  <img src="./screenshots/landing_page.png" alt="SkillSync Landing Page" width="100%">
</p>

---

### 🧑‍💼 Client Dashboard

<p align="center">
  <img src="./screenshots/client.png" alt="Client Dashboard" width="100%">
</p>

---

### 👨‍💻 Freelancer Dashboard

<p align="center">
  <img src="./screenshots/freelancer.png" alt="Freelancer Dashboard" width="100%">
</p>

---


## Architecture

SkillSync follows a pragmatic, maintainable structure:

- **Domain-focused logic** for finance, marketplace, and workspace concerns
- **Service/action-based business rules** to keep controllers lean
- **Database transactions** for all critical money movement
- **Scoped models and middleware** to reduce data leakage risk
- **Webhook-based payment updates** for reliable Stripe event processing

The design keeps the business rules where they belong: close to the problem, not buried in the noise.

---

## Security Measures

- **Database Transactions**  
  Ensures wallet, escrow, and ledger updates succeed or fail together.

- **Global Scopes / Tenant Isolation**  
  Helps keep marketplace data separated and access controlled.

- **Middleware Protection**  
  Enforces role-based permissions on protected actions.

- **Rate Limiting**  
  Helps reduce abuse on payments, proposals, and other sensitive endpoints.

- **Webhook Verification**  
  Stripe webhook signatures are validated before processing any event.

---

## Installation

### Prerequisites
- PHP 8.2+
- Composer
- Node.js version 22 and npm
- MySQL

### Setup Steps

```bash
git clone https://github.com/sajid-sajad-khan/skillsync.git
cd skillsync

composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate --seed

npm run dev
php artisan serve
```

---

## Environment Variables

Update your `.env` file with the required application and Stripe settings:

```env
APP_NAME="SkillSync"
APP_ENV=local
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=skillsync
DB_USERNAME=root
DB_PASSWORD=

STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret
```

---

## Usage Flow

1. A client signs in and creates a project or hiring request.
2. The system locks funds into escrow.
3. A freelancer submits work or milestone proof.
4. The client reviews and approves the submission.
5. Funds are released to the freelancer wallet.
6. Every step is recorded for traceability.

---

## Project Status

This project is being built as a production-ready freelance marketplace with financial safety, clean architecture, and a premium experience at its core.

---

## License

This project is intended for personal, educational, and portfolio use unless a separate license is added.

---

## Author

**Sajid Sajad Khan**
