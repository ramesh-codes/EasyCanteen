# 🍽️ EasyCanteen
### Smart College Canteen Food Ordering and Management System

EasyCanteen is a web-based college canteen food ordering and management system developed using Laravel. It aims to reduce long queues and waiting times in the college canteen by allowing students to browse food items, place orders online, and collect their food using a unique pickup token.

The system provides separate dashboards for Students, Staff, and Administrators to make canteen operations easier and more organised.

---

## 🎯 Project Objectives

- Reduce long queues and waiting time in the college canteen.
- Allow students to browse the food menu online.
- Make food ordering simple and convenient.
- Generate unique pickup tokens for orders.
- Help staff manage incoming orders efficiently.
- Allow administrators to manage food items, categories, prices, and availability.

---

## ✨ Key Features

### 👨‍🎓 Student
- Student registration and login.
- Browse food items and categories.
- Search for available food.
- Add items to the shopping cart.
- Place food orders.
- Select Cash or UPI as the payment method.
- Receive a unique pickup token.
- Track order status.
- View previous orders.

### 👨‍🍳 Staff
- View incoming orders.
- Manage and update order status.
- Update orders as Preparing, Ready, or other supported statuses.
- Verify payments manually.
- Manage the order preparation process.

### 🛠️ Admin
- Admin login and dashboard.
- Add, edit, and delete food items.
- Manage food categories.
- Update food prices.
- Manage food availability.
- View order information and reports.

---

## 💻 Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend Programming |
| Laravel 13 | Web Application Framework |
| MySQL | Database Management |
| HTML5 | Web Page Structure |
| CSS3 | Styling and Design |
| JavaScript | Frontend Interactivity |
| Bootstrap / Custom CSS | Responsive User Interface |
| XAMPP | Local Development Environment |
| Visual Studio Code | Code Editor |
| Composer | PHP Dependency Management |
| Node.js and npm | Frontend Asset Management |

---

## 👥 User Roles

EasyCanteen supports three main user roles:

1. **Student:** Places food orders and collects them using a pickup token.
2. **Staff:** Handles incoming orders and updates their status.
3. **Admin:** Manages food items, categories, availability, and other system operations.

---

## ⚙️ Installation and Setup

Follow these steps to run EasyCanteen on your local computer.

### Prerequisites

Install the following software:

- PHP
- Composer
- MySQL
- XAMPP
- Node.js and npm
- Git

### Step 1: Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Navigate to the project directory:

```bash
cd EasyCanteen
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Frontend Dependencies

```bash
npm install
```

### Step 4: Configure Environment

Create your environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### Step 5: Configure the Database

1. Start Apache and MySQL from XAMPP.
2. Open phpMyAdmin.
3. Create a database named:

```text
easy_canteen
```

4. Open the `.env` file.
5. Update the database configuration according to your local MySQL setup.

Example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=easy_canteen
DB_USERNAME=root
DB_PASSWORD=
```

### Step 6: Run Database Migrations

```bash
php artisan migrate
```

If the project requires sample data, run the appropriate seeders.

### Step 7: Start the Application

Run the Laravel development server:

```bash
php artisan serve
```

In another terminal, run:

```bash
npm run dev
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

---

## 📸 Screenshots

Screenshots of the following application pages can be added here:

- Login and Registration
- Student Dashboard
- Food Menu
- Shopping Cart and Checkout
- Order Confirmation and Pickup Token
- Staff Dashboard
- Admin Dashboard
- Food and Category Management

---

## 🔮 Future Scope

The project can be improved further by adding:

- Online payment gateway integration.
- QR-code-based order verification.
- Real-time order notifications.
- Advanced sales analytics.
- Improved mobile application support.
- Customer feedback and food ratings.

---

## ⚠️ Project Limitations

- Online payment gateway integration is not currently implemented.
- UPI payments require manual verification.
- The system is designed for food pickup rather than delivery.
- Live delivery tracking is not included.

---

## 👨‍💻 Project Team

**Department of Computer Applications**
**Bachelor of Computer Applications (BCA)**
**Academic Session: 2026–2027**

| S. No. | Team Member | Responsibility |
|---|---|---|
| 1 | Ramesh Sharma | C |
| 2 | Dheeraj Rana | Team Member |
| 3 | Rishav Srivastava | Team Member |
| 4 | Manoj Kumar Chakraborthy | Team Member |
| 5 | Ahana Roy | Team Member |
| 6 | Aishi Dey | Team Member |

---

## 📚 References

- Laravel Documentation: https://laravel.com/docs
- PHP Documentation: https://www.php.net/docs.php
- MySQL Documentation: https://dev.mysql.com/doc/
- MDN Web Docs: https://developer.mozilla.org/

---

## 📄 License

This project was developed for academic purposes as part of the Bachelor of Computer Applications (BCA) program.

---

### ⭐ EasyCanteen – Making College Canteen Ordering Easier!