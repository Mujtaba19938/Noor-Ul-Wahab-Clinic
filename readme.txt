================================================================================
  Dr. Noor ul Wahab Dental Clinic - Appointment Booking System
  PHP + MySQL Backend Implementation
================================================================================

DEPLOYMENT INSTRUCTIONS
========================

PREREQUISITES
-------------
✓ PHP 7.0 or higher (with MySQLi extension enabled)
✓ MySQL 5.7+ or MariaDB
✓ Apache web server with mod_rewrite enabled (for .htaccess)
✓ phpMyAdmin access (for database setup)


STEP 1: DATABASE SETUP
----------------------
1. Access phpMyAdmin on your hosting control panel
2. Click on "Import" tab
3. Select the file: clinic_db.sql
4. Click "Go" to import
5. Verify that two tables are created:
   - admin_users
   - appointments

ALTERNATIVE: Manual SQL Import
- Open clinic_db.sql in a text editor
- Copy all SQL commands
- Go to phpMyAdmin → SQL tab
- Paste and execute


STEP 2: UPLOAD FILES
--------------------
Upload the following to your website root directory:

1. Upload the entire /backend/ folder to your root directory
   Structure should be: /public_html/backend/ (or /www/backend/)

2. Upload book-appointment.php to your root directory
   Location: /public_html/book-appointment.php

3. Ensure file permissions are set correctly:
   - Files: 644 (rw-r--r--)
   - Folders: 755 (rwxr-xr-x)


STEP 3: CONFIGURE DATABASE CONNECTION
--------------------------------------
1. Open: backend/db_connect.php
2. Update the following variables with your hosting credentials:

   $db_host = "localhost";        // Usually 'localhost' for shared hosting
   $db_username = "your_db_user"; // Your database username
   $db_password = "your_db_pass"; // Your database password
   $db_name = "clinic_db";        // Database name (if different)

3. Save the file


STEP 4: UPDATE EXISTING HTML FILES
-----------------------------------
Update the "Book Appointment" buttons/links in your HTML files:

In index.html, services.html, contactus.html, etc.:
- Change: <a href="#" class="btn">Book appointment</a>
- To:     <a href="book-appointment.php" class="btn">Book appointment</a>


STEP 5: TEST THE SYSTEM
-----------------------
1. Test Booking Form:
   - Visit: https://yourdomain.com/book-appointment.php
   - Fill out the form and submit
   - Verify appointment appears in database

2. Test Admin Login:
   - Visit: https://yourdomain.com/admin
   - OR: https://yourdomain.com/backend/admin_login.php
   - Login with default credentials:
     Username: admin
     Password: 1234

3. Test Dashboard:
   - View all appointments
   - Test status updates (Confirm, Complete)
   - Test delete functionality
   - Test logout


STEP 6: SECURITY (IMPORTANT!)
------------------------------
⚠️ CRITICAL: Change default admin password immediately!

1. Access phpMyAdmin
2. Select database: clinic_db
3. Go to table: admin_users
4. Click "Edit" on the admin user
5. Change password field to: MD5('your_new_password')
   Example: MD5('MySecurePass123!')
6. Click "Go" to save

OR use SQL command:
UPDATE admin_users SET password = MD5('your_new_password') WHERE username = 'admin';

You can also change the username:
UPDATE admin_users SET username = 'your_new_username' WHERE username = 'admin';


ACCESS URLS
-----------
Booking Form:    https://yourdomain.com/book-appointment.php
Admin Login:     https://yourdomain.com/admin
                 OR https://yourdomain.com/backend/admin_login.php
Admin Dashboard: https://yourdomain.com/backend/dashboard.php (after login)


DEFAULT CREDENTIALS
--------------------
Username: admin
Password: 1234

⚠️ CHANGE THESE IMMEDIATELY AFTER FIRST LOGIN!


FILE STRUCTURE
--------------
/
├── book-appointment.php          [Public booking form]
├── clinic_db.sql                 [Database schema]
├── index.html                     [Homepage - update links]
├── services.html                  [Services page - update links]
├── contactus.html                 [Contact page - update links]
└── backend/
    ├── .htaccess                  [URL rewriting]
    ├── db_connect.php             [Database connection]
    ├── save_appointment.php      [Save booking handler]
    ├── admin_login.php            [Admin login page]
    ├── dashboard.php              [Admin dashboard]
    ├── delete.php                 [Delete appointment]
    ├── logout.php                 [Logout handler]
    └── style.css                  [Admin styles]


TROUBLESHOOTING
---------------

Problem: "Database connection failed"
Solution:
- Check database credentials in backend/db_connect.php
- Verify database exists in phpMyAdmin
- Check database user has proper permissions

Problem: "404 Not Found" when accessing /admin
Solution:
- Verify .htaccess file exists in /backend/ folder
- Check mod_rewrite is enabled on Apache
- Try accessing /backend/admin_login.php directly

Problem: "Session not working" or "Redirect loop"
Solution:
- Check PHP sessions are enabled
- Verify session.save_path is writable
- Clear browser cookies and try again

Problem: "Form submission not working"
Solution:
- Check JavaScript console for errors
- Verify backend/save_appointment.php file exists
- Check file permissions (644)
- Verify database connection

Problem: "Can't see appointments in dashboard"
Solution:
- Verify appointments table has data
- Check database connection
- Verify admin is logged in (check session)

Problem: "Default credentials warning keeps showing"
Solution:
- This is normal if using default credentials
- Change password in database to stop warning
- See "Security" section above


FEATURES
--------
✓ Appointment booking form with validation
✓ Admin authentication system
✓ Appointment management dashboard
✓ Status tracking (Pending → Confirmed → Completed)
✓ Delete appointments
✓ Responsive design (mobile-friendly)
✓ Secure session management
✓ SQL injection prevention (prepared statements)
✓ Clean URL routing (/admin)


TECHNICAL DETAILS
-----------------
- PHP Version: 7.0+ required
- Database: MySQL 5.7+ or MariaDB
- Session: PHP native sessions
- Security: Prepared statements, input sanitization
- Password Hashing: MD5 (consider upgrading to bcrypt for production)


SUPPORT
-------
For issues or questions:
1. Check this readme.txt file
2. Review error logs in hosting control panel
3. Verify all files are uploaded correctly
4. Check database connection settings


VERSION
-------
Version: 1.0
Date: 2025
Compatible with: Shared hosting, cPanel, Apache servers


================================================================================
  IMPORTANT REMINDERS:
  - Change default admin password immediately!
  - Keep database credentials secure
  - Regular backups recommended
  - Test all functionality after deployment
================================================================================

