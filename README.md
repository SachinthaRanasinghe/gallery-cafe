# Gallery Café - Restaurant Management System

A comprehensive web-based restaurant management system for Gallery Café featuring online ordering, reservations, user authentication, and admin management capabilities.

![Gallery Café](images/cafe.webp)

## 🌟 Features

### For Customers
- **Browse Menu**: View food items with prices, descriptions, and images
- **Online Ordering**: Add items to cart and place orders
- **Table Reservations**: Book tables with date, time, and party size
- **User Registration & Login**: Create accounts and manage orders
- **Search & Filter**: Find items by name and cuisine type

### For Staff
- **Order Management**: View and manage customer orders
- **Reservation Management**: View and confirm table reservations
- **Order Status Updates**: Mark orders as confirmed or completed

### For Administrators
- **User Management**: Create, view, and delete user accounts
- **Food Item Management**: Add, edit, and delete menu items
- **Full System Access**: Complete control over orders, reservations, and users

## 🛠️ Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Libraries**: Font Awesome for icons

## 📋 Prerequisites

Before you begin, ensure you have the following installed:
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server (or XAMPP/WAMP/MAMP)
- Web browser (Chrome, Firefox, Safari, or Edge)

## 🚀 Installation & Setup

### Step 1: Clone the Repository
```bash
git clone https://github.com/SachinthaRanasinghe/gallery-cafe.git
cd gallery-cafe
```

### Step 2: Database Setup
1. Start your MySQL server
2. Open phpMyAdmin or MySQL command line
3. Import the database schema:
   ```bash
   mysql -u root -p < database_schema.sql
   ```
   Or import `database_schema.sql` through phpMyAdmin

### Step 3: Configure Database Connection
1. Navigate to the `PHP` folder
2. Open `db_config.php`
3. Update the database credentials:
   ```php
   define('DB_HOST', 'localhost');     // Your database host
   define('DB_USER', 'root');          // Your MySQL username
   define('DB_PASS', '');              // Your MySQL password
   define('DB_NAME', 'cafe_db');       // Database name
   ```

### Step 4: Start the Server
If using XAMPP/WAMP/MAMP:
1. Copy the project folder to `htdocs` (XAMPP) or `www` (WAMP)
2. Start Apache and MySQL services
3. Open browser and navigate to: `http://localhost/gallery-cafe/`

If using PHP built-in server:
```bash
php -S localhost:8000
```
Then open: `http://localhost:8000/`

## 👤 Default Login Credentials

After installing the database, you can login with:
- **Email**: admin@gallerycafe.com
- **Password**: admin123

⚠️ **Important**: Change this password immediately after first login!

## 📁 Project Structure

```
gallery-cafe/
├── images/                 # All images and media files
├── Java_Script/           # JavaScript files
│   └── index.js          # Main JavaScript functionality
├── PHP/                   # PHP backend files
│   ├── db_config.php     # Database configuration (DO NOT COMMIT)
│   ├── db_config.example.php  # Example config file
│   ├── Login.php         # User authentication
│   ├── Register.php      # User registration
│   ├── order.php         # Order processing
│   ├── Reservation.php   # Reservation handling
│   ├── ADMIN.php         # Admin food management
│   ├── acount_create.php # Admin user management
│   └── ...               # Other PHP files
├── Style/                 # Additional CSS files
├── index.html            # Main landing page
├── Home.html             # Home page with login
├── aboutUs.html          # About page
├── items.html            # Menu page
├── contactUs.html        # Contact page
├── Reservation.html      # Reservation form
├── Registration.html     # User registration form
├── admin.html            # Admin dashboard
├── Staff.html            # Staff dashboard
├── styles.css            # Main stylesheet
├── database_schema.sql   # Database structure
├── .gitignore            # Git ignore file
└── README.md             # This file
```

## 🔒 Security Features

- Password hashing using PHP's `password_hash()` function
- Prepared statements to prevent SQL injection
- Input validation and sanitization
- Secure session management
- Centralized database configuration

## 🌐 Pages Overview

| Page | Description | Access Level |
|------|-------------|--------------|
| Home.html | Landing page with login | Public |
| index.html | Main homepage | Public |
| items.html | Menu/Food items listing | Public |
| aboutUs.html | About the café | Public |
| contactUs.html | Contact information | Public |
| Reservation.html | Table reservation form | Public |
| Registration.html | New user registration | Public |
| admin.html | Admin dashboard | Admin only |
| Staff.html | Staff dashboard | Staff only |

## 🤝 Contributing

Contributions are welcome! Please follow these steps:
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 📧 Contact

For questions or support, please contact:
- Email: contact@gallerycafe.com
- Website: [Gallery Café](https://gallerycafe.com)

## 🙏 Acknowledgments

- Font Awesome for icons
- All contributors who have helped with the project

---

**Note**: This is a student/educational project. For production use, additional security measures and testing are recommended.