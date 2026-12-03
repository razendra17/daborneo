Markdown
# 🌿 daBorneo — Local UMKM Marketplace (Balikpapan)

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)

> **Discover Local Treasures.** A dedicated digital directory and marketplace showcasing curated local products from Micro, Small, and Medium Enterprises (UMKM) in Balikpapan, East Kalimantan.

---

## ✨ Key Features

### 🛍️ Public Storefront
* **Curated Product Showcase:** Browse local products complete with pricing, images, and merchant details.
* **Category Exploration:** Filter and explore products across active local categories.
* **Direct WhatsApp Ordering:** Seamless one-click checkout/inquiry via pre-filled WhatsApp messages directly to the UMKM owner.
* **Responsive Design:** Crafted with Tailwind CSS for a clean, modern browsing experience on desktop and mobile.

### 🛡️ Admin Control Panel
* **Role-Based Authentication:** Protected admin dashboard via custom `AdminMiddleware`.
* **Product Management:** Full CRUD operations with real-time search and pagination.
* **UMKM Directory Management:** Manage merchant profiles, logos, WhatsApp contacts, and active statuses.
* **Category Management:** Organize and toggle visibility for product categories.

---

## 🛠️ Tech Stack

* **Backend:** Laravel 10.x (PHP 8.1+)
* **Frontend:** Blade Templates, Tailwind CSS
* **Database:** MySQL / MariaDB
* **Local Environment:** Laragon / Artisan Server

---

## 🚀 Getting Started

Follow these steps to set up and run the project locally.

### 1. Clone the Repository
```bash
git clone [https://github.com/your-username/daBorneo.git](https://github.com/your-username/daBorneo.git)
cd daBorneo
2. Install Dependencies
Bash
composer install
3. Environment Configuration
Duplicate the example environment file and configure your local database settings:

Bash
cp .env.example .env
Update the .env file with your database credentials:

Cuplikan kode
APP_NAME=daBorneo
APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=daborneo
DB_USERNAME=root
DB_PASSWORD=
4. Generate Application Key
Bash
php artisan key:generate
5. Run Database Migrations & Seeders
Bash
php artisan migrate --seed
6. Storage Link (For Product & UMKM Images)
Bash
php artisan storage:link
7. Start the Development Server
Bash
php artisan serve
Visit http://127.0.0.1:8000 in your browser (or http://daborneo.test if using Laragon).

🔐 Admin Access
To access the Administrator Panel, navigate to:

Plaintext
[http://127.0.0.1:8000/admin/login](http://127.0.0.1:8000/admin/login)
(Ensure you have an admin user in your users table with is_admin = 1 / true.)