# MBZ Parts — Laravel Auto Parts eCommerce System

A full-featured **auto parts eCommerce platform** built with Laravel, designed for managing vehicle-based part catalogs, orders, customers, and admin operations.

---

## 🚀 Features

### 🛒 Storefront

* Product listing with categories & filters
* Vehicle-based part compatibility (Make → Model → Year)
* Product detail pages
* Search functionality
* Cart & checkout system
* Coupon/discount support
* Order tracking

### 👤 User Panel

* User registration & authentication
* Profile management
* Address management
* Order history & tracking
* Wishlist
* Return requests

### 🛠️ Admin Panel

* Dashboard analytics
* Product (Parts) management
* Category & subcategory management
* Vehicle management (Make, Model, Year)
* Order management (status tracking, invoice, packing slip)
* Coupon management
* Banner management
* CMS Pages management
* Contact messages
* Newsletter subscribers
* Shipping rates configuration
* Site settings

---

## 🏗️ Tech Stack

* **Backend:** Laravel
* **Frontend:** Blade + Vite
* **Database:** MySQL
* **Authentication:** Laravel Auth
* **Architecture:** MVC Pattern

---

## 📂 Project Structure (Key Modules)

```
app/
 ├── Models/
 ├── Http/Controllers/
 ├── Services/
database/
 ├── migrations/
 ├── seeders/
resources/
 ├── views/
routes/
 ├── web.php
```

---

## ⚙️ Installation

### 1. Clone Repository

```bash
git clone https://github.com/zubair12341/mbzpart.git
cd mbzpart
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database

Update `.env`:

```
DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

### 5. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

### 6. Run Project

```bash
php artisan serve
npm run dev
```

---

## 🔐 Default Admin Access

```
Email: admin@example.com
Password: password
```

*(Update credentials after first login)*

---

## 📦 Core Modules

* Parts & Inventory System
* Vehicle Fitment System
* Order Management System
* Coupon & Discounts
* Returns Management
* CMS Pages
* Newsletter System

---

## 🔄 Order Workflow

1. Customer places order
2. Admin processes order
3. Status updates:

   * Pending
   * Processing
   * Completed
   * Rejected

---

## 📸 Image Handling

* Part images stored via `PartImage` model
* Supports multiple images per product
* Position-based ordering

---

## 🧪 Testing

```bash
php artisan test
```

---

## 📄 API (Basic)

* `/api/*` routes available
* Extendable for mobile or frontend apps

---

## 🛡️ Security

* CSRF Protection
* Auth middleware
* Admin role-based access
* Input validation

---

## 🚧 Future Improvements

* Stripe / Payment gateway integration
* Advanced filtering & search
* REST API expansion
* React / Next.js frontend
* Real-time inventory sync

---

## 🤝 Contributing

Pull requests are welcome. For major changes, please open an issue first.

---

## 📜 License

This project is open-source and available under the MIT License.

---

## 👨‍💻 Author

**Zubair**
GitHub: https://github.com/zubair12341

---
