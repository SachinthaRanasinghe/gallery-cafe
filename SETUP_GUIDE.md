# Gallery Café - Quick Setup Guide

This guide will help you get Gallery Café up and running on your local machine in just a few minutes.

## 📦 What You Need

- **XAMPP** (recommended) or WAMP/MAMP
  - Download from: https://www.apachefriends.org/
- **Web Browser** (Chrome, Firefox, Safari, or Edge)
- **Text Editor** (VS Code, Sublime Text, or any editor)

## ⚡ Quick Start (5 Minutes)

### 1. Install XAMPP
1. Download and install XAMPP
2. Start the **Apache** and **MySQL** services from XAMPP Control Panel

### 2. Setup the Project
1. Copy the entire project folder to:
   - Windows: `C:\xampp\htdocs\gallery-cafe\`
   - Mac: `/Applications/XAMPP/htdocs/gallery-cafe/`
   - Linux: `/opt/lampp/htdocs/gallery-cafe/`

### 3. Create the Database
1. Open your browser and go to: `http://localhost/phpmyadmin/`
2. Click on **"Import"** tab
3. Click **"Choose File"** and select `database_schema.sql` from your project folder
4. Click **"Go"** button at the bottom
5. Wait for "Import has been successfully finished" message

### 4. Configure Database Connection
1. Open the project folder in your text editor
2. Navigate to `PHP/db_config.php`
3. Verify the settings (default should work):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'cafe_db');
   ```

### 5. Access the Application
Open your browser and visit:
- **Main Site**: `http://localhost/gallery-cafe/Home.html`
- **Admin Panel**: `http://localhost/gallery-cafe/admin.html`

## 🔑 Login Credentials

### Admin Account
- **Email**: `admin@gallerycafe.com`
- **Password**: `admin123`

### Test User (Create your own)
1. Go to `http://localhost/gallery-cafe/Registration.html`
2. Fill in the registration form
3. Login with your new credentials

## 🧪 Testing the System

### Test 1: Browse Menu
1. Go to: `http://localhost/gallery-cafe/items.html`
2. You should see food items with images and prices
3. Try the search functionality

### Test 2: Place an Order
1. Click "Add to Cart" on any item
2. Enter your name
3. Click "Confirm Order"
4. Check orders at: `http://localhost/gallery-cafe/PHP/view_orders.php`

### Test 3: Make a Reservation
1. Go to: `http://localhost/gallery-cafe/Reservation.html`
2. Fill in the reservation form
3. Submit and check: `http://localhost/gallery-cafe/PHP/view_Reservation.php`

### Test 4: Admin Functions
1. Login as admin
2. Go to admin dashboard
3. Try adding a new food item
4. Try creating a new user

## ❗ Common Issues & Solutions

### Issue: "Connection failed" error
**Solution**: 
- Make sure MySQL is running in XAMPP
- Check that database `cafe_db` exists
- Verify credentials in `PHP/db_config.php`

### Issue: Blank page or PHP code showing
**Solution**:
- Make sure Apache is running in XAMPP
- Ensure you're accessing via `localhost` not by opening the file directly
- Check that PHP files are in the correct folder

### Issue: Images not loading
**Solution**:
- Ensure the `images` folder is in the root directory
- Check file paths in the code match your folder structure
- Clear browser cache

### Issue: "Table doesn't exist" error
**Solution**:
- Re-import the `database_schema.sql` file
- Make sure you selected the correct database in phpMyAdmin

### Issue: Cannot access admin panel
**Solution**:
- Make sure you imported the database (it creates the default admin user)
- Use the correct credentials: `admin@gallerycafe.com` / `admin123`
- Check that the `users` table exists and has data

## 🔧 Advanced Configuration

### Changing Database Password
If your MySQL has a password:
1. Open `PHP/db_config.php`
2. Update: `define('DB_PASS', 'your_password');`

### Using a Different Port
If Apache is running on a different port (e.g., 8080):
- Access the site as: `http://localhost:8080/gallery-cafe/Home.html`

### Deploying to a Live Server
1. Upload all files to your web hosting
2. Import `database_schema.sql` to your live database
3. Update `PHP/db_config.php` with live database credentials
4. Update file paths if needed

## 📱 Mobile Testing
The site is responsive! Test on mobile by:
1. Finding your computer's local IP (e.g., 192.168.1.100)
2. On your phone, visit: `http://192.168.1.100/gallery-cafe/Home.html`
3. Make sure phone and computer are on the same network

## 🆘 Need Help?

1. Check the main [README.md](README.md) for detailed documentation
2. Verify all prerequisites are installed
3. Ensure XAMPP services are running
4. Check for typos in file paths and URLs

## ✅ Success Checklist

- [ ] XAMPP installed and running
- [ ] Project folder in htdocs
- [ ] Database imported successfully
- [ ] Can access Home.html
- [ ] Can see menu items
- [ ] Can login as admin
- [ ] Orders work correctly
- [ ] Reservations work correctly

## 🎉 You're Ready!

Once all tests pass, you're ready to use and customize Gallery Café!

### Next Steps:
1. Change the default admin password
2. Add your own food items
3. Customize the styling in `styles.css`
4. Add your café's information in About and Contact pages
5. Upload your own images to the `images` folder

---

**Happy Coding! ☕🍰**
