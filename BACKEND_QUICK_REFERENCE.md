# Backend System - Quick Reference Guide

## 🎯 System Overview

**Purpose:** Appointment booking system + Admin dashboard for dental clinic

**Technology Stack:**
- PHP 7.0+ (Server-side)
- MySQL (Database)
- HTML/CSS/JavaScript (Frontend)
- Apache with mod_rewrite (.htaccess)

---

## 📁 File Structure Quick View

```
Project Root/
├── book-appointment.php          [NEW] Public booking form
├── clinic_db.sql                 [NEW] Database schema
├── readme.txt                    [NEW] Deployment guide
└── backend/
    ├── .htaccess                 [NEW] URL rewriting
    ├── db_connect.php            [NEW] Database connection
    ├── save_appointment.php      [NEW] Save booking
    ├── admin_login.php           [NEW] Admin login
    ├── dashboard.php             [NEW] Admin dashboard
    ├── delete.php                [NEW] Delete appointment
    ├── logout.php                [NEW] Logout handler
    └── style.css                 [NEW] Admin styles
```

---

## 🔄 Quick Flow Diagrams

### Booking Flow
```
User → book-appointment.php → Form Submit → save_appointment.php → Database → Success → Homepage
```

### Admin Flow
```
Admin → /admin → Login → Dashboard → View/Update/Delete Appointments → Logout
```

---

## 🗄️ Database Tables

### admin_users
- id, username, password (MD5 hashed)
- Default: admin / 1234

### appointments
- id, name, email, phone, date, time, message, status, created_at
- Status: Pending → Confirmed → Completed

---

## 🔐 Default Credentials

**Admin Login:**
- Username: `admin`
- Password: `1234`

⚠️ **MUST CHANGE AFTER FIRST LOGIN!**

---

## 🌐 Access URLs

- **Booking Form:** `https://yourdomain.com/book-appointment.php`
- **Admin Login:** `https://yourdomain.com/admin` or `/backend/admin_login.php`
- **Dashboard:** `https://yourdomain.com/backend/dashboard.php` (after login)

---

## 🎨 Design Theme

- **Primary Color:** Blue (matching website)
- **Style:** Modern, clean, card-based
- **Responsive:** Mobile-friendly

---

## ✅ Key Features

1. ✅ Appointment booking form
2. ✅ Database storage
3. ✅ Admin authentication
4. ✅ Appointment management (view, confirm, complete, delete)
5. ✅ Status tracking (Pending/Confirmed/Completed)
6. ✅ Secure session management
7. ✅ Clean URL routing (/admin)

---

## 🚀 Quick Deployment

1. Upload `/backend/` folder
2. Upload `book-appointment.php` to root
3. Import `clinic_db.sql` in phpMyAdmin
4. Edit `backend/db_connect.php` with your DB credentials
5. Update "Book Appointment" links in HTML files
6. Test and change default password!

---

## 🔒 Security Features

- ✅ Prepared statements (SQL injection prevention)
- ✅ Session-based authentication
- ✅ Input sanitization
- ✅ Access control
- ✅ XSS prevention

---

## 📞 Support Checklist

**If booking doesn't work:**
- [ ] Check database connection in db_connect.php
- [ ] Verify database exists and tables are created
- [ ] Check PHP error logs
- [ ] Verify form POST method

**If admin login fails:**
- [ ] Check database has admin_users table
- [ ] Verify password is MD5 hashed
- [ ] Check session is enabled in PHP
- [ ] Clear browser cache

**If dashboard doesn't load:**
- [ ] Verify admin is logged in (check session)
- [ ] Check database connection
- [ ] Verify appointments table exists
- [ ] Check file permissions (644 for files)

---

## 📝 Status Codes

- **Pending** (Yellow) - New appointment, awaiting confirmation
- **Confirmed** (Blue) - Admin confirmed the appointment
- **Completed** (Green) - Appointment has been completed

---

## 🎯 Action Buttons

- **✅ Confirm** - Changes status from Pending to Confirmed
- **✔️ Complete** - Changes status from Confirmed to Completed
- **❌ Delete** - Removes appointment from database

---

This is your quick reference. See BACKEND_IMPLEMENTATION_PLAN.md for detailed documentation.

