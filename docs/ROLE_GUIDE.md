# 🔐 ROLE-BASED ACCESS CONTROL - PETASTIC

## 👥 User Roles Explained

### 🛡️ ADMIN (Shop Owner)
**Account:** admin / admin

**Full Access Includes:**
- ✅ Manage all products (Add, Edit, Delete)
- ✅ View dashboard with statistics
- ✅ Search, filter, and sort products
- ✅ **View Activity Log** (see all staff actions)
- ✅ **Manage Staff** (add/remove employee accounts)
- ✅ View who did what and when
- ✅ Full system control

**What Admin Sees in Navbar:**
```
[🐾 Petastic]  [Activity Log] [Manage Staff] [👤 admin ADMIN] [Logout]
```

---

### 👤 STAFF (Shop Employee)
**Account:** staff / staff

**Limited Access Includes:**
- ✅ Manage products (Add, Edit, Delete)
- ✅ View dashboard with statistics
- ✅ Search, filter, and sort products
- ❌ **CANNOT** view Activity Log
- ❌ **CANNOT** manage other users
- ❌ **CANNOT** see who made changes

**What Staff Sees in Navbar:**
```
[🐾 Petastic]  [👤 staff STAFF] [Logout]
```

---

## 📊 Feature Comparison Table

| Feature | Admin (Owner) | Staff (Employee) |
|---------|--------------|------------------|
| **Dashboard** | ✅ Full access | ✅ Full access |
| **Add Products** | ✅ Yes | ✅ Yes |
| **Edit Products** | ✅ Yes | ✅ Yes |
| **Delete Products** | ✅ Yes | ✅ Yes |
| **Search Products** | ✅ Yes | ✅ Yes |
| **Filter by Stock** | ✅ Yes | ✅ Yes |
| **Sort Products** | ✅ Yes | ✅ Yes |
| **View Statistics** | ✅ Yes | ✅ Yes |
| **Activity Log** | ✅ Yes | ❌ **No Access** |
| **Manage Staff** | ✅ Yes | ❌ **No Access** |
| **Add/Remove Users** | ✅ Yes | ❌ **No Access** |
| **View All Actions** | ✅ Yes | ❌ **No Access** |

---

## 🔒 Access Protection

### What Happens if Staff Tries to Access Restricted Pages?

**If staff manually types:** `http://localhost/Petastic/users.php`
```
🚫 Redirected to Dashboard
❌ Error Message: "Access denied! Admin only."
```

**If staff manually types:** `http://localhost/Petastic/activity_log.php`
```
🚫 Redirected to Dashboard
❌ Error Message: "Access denied! Admin only."
```

---

## 💡 Use Cases

### 👨‍💼 Admin Use Case (Shop Owner)
1. **Morning Check:**
   - Login and view dashboard
   - Check low stock warnings
   - Review Activity Log to see what staff did yesterday

2. **Managing Staff:**
   - Add new employee: `users.php` → Add staff account
   - Remove employee who quit
   - Monitor all employee actions

3. **Inventory Management:**
   - Add new products
   - Update prices
   - Track who made changes

---

### 👷 Staff Use Case (Employee)
1. **Daily Work:**
   - Login with staff account
   - View current inventory
   - Add new stock deliveries
   - Update product quantities

2. **Customer Service:**
   - Check product availability
   - Update stock after sales
   - Search for specific items

3. **Limitations:**
   - Cannot see what other staff did
   - Cannot add/remove other staff
   - Cannot delete user accounts

---

## 🎯 Why This Structure?

### Business Logic:
- **Owner needs oversight** - Activity log shows all employee actions
- **Owner manages team** - Can hire/fire staff
- **Staff needs independence** - Can do their job without admin access
- **Prevents misuse** - Staff can't delete user accounts or hide actions
- **Accountability** - All actions are tracked and visible to owner

### Real-World Scenario:
```
📦 Scenario: Product goes missing

Admin can:
1. Check Activity Log
2. See who last modified that product
3. When it was deleted
4. Which staff member did it
5. Take appropriate action

Staff cannot:
- Hide their actions
- Delete activity logs
- Remove admin oversight
```

---

## 🔑 Default Accounts

### Testing Both Roles:

**Admin Login:**
```
URL: http://localhost/Petastic/login.php
Username: admin
Password: admin
Role: Owner (full access)
```

**Staff Login:**
```
URL: http://localhost/Petastic/login.php
Username: staff
Password: staff
Role: Employee (limited access)
```

---

## 🎨 Visual Indicators

### Navbar Role Badges:
- **Admin:** Green badge "ADMIN" with shield icon
- **Staff:** Blue badge "STAFF" with user icon

### Navigation Buttons:
- **Admin sees:** Activity Log + Manage Staff buttons
- **Staff sees:** Only basic navigation

### Dashboard Title:
- Both see same dashboard
- Role shown in top-right corner

---

## 🚀 For Your Demo

### Show the Difference:
1. **Login as Staff first**
   - Point out: "Notice staff only sees basic functions"
   - "No Activity Log button"
   - "No Manage Staff button"
   - Try to manage a product - works fine!

2. **Logout and Login as Admin**
   - Point out: "Now as owner, I see everything"
   - "Activity Log shows what staff did"
   - "I can add or remove employees"
   - Show full control

3. **Demonstrate Protection**
   - While logged in as staff
   - Try to access `users.php` manually
   - Show "Access denied" message
   - Explain: "System protects admin-only pages"

### Key Talking Point:
"This mimics a real pet shop where the owner needs oversight of employees, but staff should focus on their daily tasks without being distracted by administrative functions they don't need."

---

## 📋 Summary

✅ **2 Role System Implemented**
✅ **Admin = Full Control (Owner)**
✅ **Staff = Limited Access (Employee)**
✅ **Access Protection Active**
✅ **Role Badges Visible**
✅ **Activity Tracking for Accountability**

Perfect for demonstrating real-world business logic! 🎉
