# 💎 Revive: Premium 3D Sustainable Marketplace

**Revive** is a modern, high-end second-hand marketplace focused on sustainability and premium user experience. Built for a Web Term Project, this platform reimagines the traditional marketplace with a "Sustainable 3D Obsidian" design system, making ethical shopping immersive and exciting.

![Revive Hero Section](src/img/hero_preview.jpg) *(Replace with actual screenshot link if available)*

---

## 🚀 Key Features

### 🛒 User Experience
*   **3D Obsidian UI**: A state-of-the-art interactive interface using CSS 3D perspective and glassmorphism.
*   **Sustainability Scanner**: An interactive tool (simulated) that calculates CO2 and Water savings for every pre-loved artifact.
*   **Discovery Shop**: Filter products by category (Electronics, Music, Fashion, etc.) and price range with real-time feedback.
*   **Interactive Cart & Wishlist**: Manage your sustainable artifacts with a tactile, visual feedback system.
*   **Artifact Testimonials**: A premium 3D review system where users can share their experiences.

### 🛡️ Core Functionality
*   **Full CRUD**: List, Edit, and Delete items (Seller/Admin).
*   **Advanced Image Proxy**: Automated high-quality product photography sourcing through the integrated Unsplash proxy (`img.php`).
*   **Secure Authentication**: Password hashing using SHA-256 with custom salt.
*   **SQL Protection**: Robust database interaction layer using prepared statements and advanced escaping.

---

## 🛠️ Technology Stack
*   **Frontend**: HTML5, Vanilla CSS3 (Advanced 3D Engine), JavaScript (ES6+), Bootstrap 5.
*   **Backend**: PHP 8.x.
*   **Database**: MySQL / MariaDB.
*   **Server**: Apache (via XAMPP / Docker).

---

## 📦 Navigation & Structure
- `index.php`: Isometric Hero & Featured Collections.
- `products.php`: Interactive Shop with Deep Filtering.
- `shop-details.php`: 3D Product Gallery & Impact Scanner.
- `shoping-cart.php`: Order review and management.
- `checkout.php`: Seamless transaction processing.
- `admin/`: Complete management dashboard for platform oversight.

---

## 🚦 Quick Start Guide

### 1. Prerequisites
*   XAMPP, WAMP, or any PHP/MySQL server environment.
*   PHP 7.4+ (PHP 8.0+ recommended).

### 2. Database Setup
1. Open **phpMyAdmin**.
2. Create a new database named `ecoexchange`.
3. Import the `database.sql` file provided in the root directory.

### 3. Configuration
1. Open `config.php`.
2. Update your database credentials (Host, Username, Password).
3. Update the `dbname` to `ecoexchange`.

### 4. Default Accounts
| Role | Username | Password |
| :--- | :--- | :--- |
| **Admin** | `Muskan` | `MUSKAN` |
| **Seller** | `seller` | `MUSKAN` |
| **User** | `user` | `MUSKAN` |

---

## 🎖️ Bonus Features Implemented
- [x] **Full 3D Perspective UI** (Custom design system)
- [x] **Real-time Sustainability Calculation** (Impact Scanner)
- [x] **Product Search & Advanced Price Filter**
- [x] **3D Rating & Review System**
- [x] **Automated Asset Management** (Unsplash integration)

---

## ✍️ Project Author
*   **Muskan**
*   **Course**: Web Term Project 2026

---
*Developed with ❤️ and a focus on the future of sustainable e-commerce.*
