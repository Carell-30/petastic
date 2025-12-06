# 🐾 Petastic - Pet Shop Inventory Management System

A complete web-based inventory management system for pet shops with modern UI/UX and comprehensive admin features.

## ✨ Features Implemented

### 🎯 **Top 5 Priority Features (COMPLETED)**

#### 1. ✅ **Success/Error Toast Notifications**
- Beautiful animated toast messages for all actions
- Success notifications for add/edit/delete operations
- Auto-dismiss after 5 seconds
- Non-intrusive design

#### 2. ✅ **Low Stock Warnings**
- Visual indicators for products with quantity ≤ 10
- Color-coded rows (yellow for low stock, red for out of stock)
- Dashboard stats showing:
  - Total Products
  - Inventory Value
  - Low Stock Count (≤10 items)
  - Out of Stock Count (0 items)
- Warning badges on product names

#### 3. ✅ **Activity Log System**
- Complete audit trail of all actions
- Tracks CREATE, UPDATE, and DELETE operations
- Shows: User, Action, Product Name, Details, Timestamp
- Accessible from navbar
- Last 100 activities displayed

#### 4. ✅ **Table Sorting & Filtering**
- **Filter by Stock Status:**
  - All Products
  - In Stock (>10)
  - Low Stock (≤10)
  - Out of Stock (0)
- **Sort by:**
  - ID
  - Name
  - Quantity
  - Price
  - Date Added
- **Sort Order:**
  - Ascending ↑
  - Descending ↓
- Search functionality maintained during filtering

#### 5. ✅ **User Management Page**
- Add new admin/staff users
- View all users with roles
- Delete users (except yourself)
- Role-based display (admin/staff badges)
- User creation tracking
- Simple interface for user administration
- **ADMIN ONLY ACCESS**

### 🔐 **Role-Based Access Control**

#### **ADMIN (Shop Owner)**
- ✅ Full access to all features
- ✅ Manage inventory (add/edit/delete products)
- ✅ View Activity Log (see all staff actions)
- ✅ Manage Staff (add/remove employee accounts)
- ✅ View all statistics and reports
- ✅ Complete system oversight

#### **STAFF (Shop Employee)**
- ✅ Manage inventory (add/edit/delete products)
- ✅ View dashboard with statistics
- ✅ Search, filter, and sort products
- ❌ **CANNOT** access Activity Log
- ❌ **CANNOT** manage other users
- ❌ **CANNOT** view audit trails

**Visual Indicators:**
- Admin: Green "ADMIN" badge with shield icon
- Staff: Blue "STAFF" badge with user icon
- Navbar shows role-specific buttons

## 📋 **Core CRUD Features**

### ✅ **CREATE** - Add Products
- Add new products with name, category, quantity, price
- Form validation
- Success notification
- Activity logging

### ✅ **READ** - View Products
- Display all products in organized table
- Search by name or category
- Filter and sort functionality
- Empty state when no products

### ✅ **UPDATE** - Edit Products
- Modify product details
- Pre-filled form with current values
- Validation
- Success notification
- Activity logging

### ✅ **DELETE** - Remove Products
- Confirmation page before deletion
- Prevents accidental deletion
- Success notification
- Activity logging

## 🎨 **Modern UI/UX Enhancements**

- **Design System:**
  - Google Fonts (Poppins)
  - Font Awesome icons
  - Modern gradient backgrounds
  - Glassmorphism effects

- **Navigation:**
  - Sticky navbar with logo
  - Quick access to Activity Log and Users
  - User info display
  - Logout button

- **Interactive Elements:**
  - Smooth animations and transitions
  - Hover effects
  - Focus states
  - Button feedback

- **Responsive Design:**
  - Mobile-friendly layout
  - Tablet optimization
  - Desktop full experience

## 🗄️ **Database Structure**

### Tables:
1. **users** - Admin and staff accounts
2. **products** - Inventory items
3. **activity_logs** - Action audit trail

## 📁 **File Structure**

```
Petastic/
├── login.php            # Main login page (choose admin or staff)
├── admin_login.php      # Admin authentication
├── staff_login.php      # Staff authentication
├── index.php            # Main dashboard (READ)
├── create.php           # Add products (CREATE)
├── edit.php             # Modify products (UPDATE)
├── delete.php           # Remove products (DELETE)
├── logout.php           # Session cleanup
├── staff.php            # Staff management (ADMIN ONLY)
├── activity_log.php     # Activity tracking (ADMIN ONLY)
├── db.php               # Database connection
└── database_setup.sql   # SQL setup script
```

## 🚀 **Setup Instructions**

### 1. **Database Setup**
```sql
-- Run in phpMyAdmin or MySQL command line
source database_setup.sql;
```

### 2. **Default Login**

Access the system at: http://localhost/Petastic/login.php

Choose your login type:

- **Admin Login (admin_login.php)**
  - Username: admin
  - Password: admin
  - Access: Full control (inventory, staff management, activity logs)
  
- **Staff Login (staff_login.php)**
  - Username: staff
  - Password: staff123
  - Access: Inventory management only
  
- ⚠️ **Change these in production!**

### 3. **Requirements**
- XAMPP/WAMP/LAMP
- PHP 7.4+
- MySQL 5.7+
- Modern web browser

## 🔐 **Security Features**

- ✅ Prepared statements (SQL injection protection)
- ✅ Session-based authentication
- ✅ Input validation and sanitization
- ✅ XSS prevention with htmlspecialchars()
- ✅ CSRF protection via POST methods
- ⚠️ **NOTE:** Passwords are NOT hashed (use password_hash() in production)

## 📊 **Key Statistics Dashboard**

The main dashboard displays:
- Total number of products
- Total inventory value (₱)
- Low stock alerts
- Out of stock warnings

## 🎓 **For Presentation/Demo**

### What to Highlight:

1. **Complete CRUD Operations** - Show add, view, edit, delete
2. **Real-time Notifications** - Demonstrate toast messages
3. **Low Stock System** - Show color-coded warnings
4. **Activity Tracking** - Display who did what and when
5. **Advanced Filtering** - Filter by stock status
6. **Sorting Capability** - Sort by any column
7. **User Management** - Add/remove users
8. **Modern UI** - Beautiful, professional design
9. **Responsive** - Works on all devices
10. **Code Quality** - Well-commented, secure code

### Impressive Features for Professors:

- ✨ Toast notification system (advanced UX)
- 📊 Real-time statistics dashboard
- 🔍 Multi-criteria filtering and sorting
- 📝 Complete audit trail
- 👥 User role management
- 🎨 Modern design patterns
- 🔒 Security best practices
- 📱 Mobile responsiveness

## 🐛 **Known Limitations**

- Passwords stored in plain text (educational purpose only)
- No password reset functionality
- No email notifications
- No data export (CSV/PDF)
- No backup/restore feature
- No batch operations
- No product images
- No barcode support

## 🎯 **Future Enhancements**

1. Password hashing with bcrypt
2. Password change functionality
3. Data export to Excel/PDF
4. Email notifications
5. Product image uploads
6. Barcode scanning
7. Sales tracking module
8. Customer management
9. Reports and analytics
10. Multi-language support

## 👨‍💻 **Technical Details**

- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Backend:** PHP 7.4+
- **Database:** MySQL/MariaDB
- **Icons:** Font Awesome 6.4
- **Fonts:** Google Fonts (Poppins)
- **Architecture:** MVC-like structure
- **Security:** Prepared statements, input validation

## 📝 **Code Documentation**

All PHP files include:
- File purpose comments
- Function explanations
- Step-by-step code comments
- Security notes
- CRUD operation labels

Perfect for learning and understanding the codebase!

---

## 🎉 **Project Status: COMPLETE**

All top 5 priority features have been successfully implemented and tested!

**Created for:** Educational purposes and portfolio demonstration
**License:** Open source for learning
**Version:** 2.0 (Enhanced with admin features)
