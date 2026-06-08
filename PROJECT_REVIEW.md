# Procurement Management System - Complete Project Review

## 📋 Project Overview

**System Name:** Procurement Management System  
**Tech Stack:** PHP Laravel 12 + Laravel Filament (Admin Panel)  
**Database:** SQLite (Development) / MySQL (Production)  
**Authentication:** Laravel Breeze (Already Installed ✅)

---

## 👥 User Roles

### 1. **User (Employee)**
- Regular employees who create procurement requests
- Can view and track their own PRs
- Can mark items as "Received"
- Access: User Dashboard (Blade Templates)

### 2. **Admin (Procurement Manager)**
- Manages all procurement requests
- Has access to Filament Admin Panel
- Manages Vendors, Inventory, and Users
- Only 1 admin user (created via seeder)
- Access: Filament Admin Panel

---

## 🔐 Authentication & Authorization

### Current Status:
- ✅ Laravel Breeze installed
- ✅ Login/Register pages ready
- ⏳ Roles & Permissions (To be implemented)

### Required Setup:
1. **Spatie Laravel Permission** package install
2. **Roles:** `user`, `admin`
3. **Login Redirect Logic:**
   - User → `/dashboard` (User Dashboard)
   - Admin → `/admin` (Filament Panel)
4. **Admin Seeder:** Create 1 admin user with credentials

---

## 📊 Database Design (6 Main Tables)

### 1. **users** Table
**Purpose:** Store system users (employees + admins)

**Columns:**
- `id` (PK)
- `name`
- `email` (unique)
- `email_verified_at` (nullable)
- `password`
- `remember_token` (nullable)
- `role` (string: 'user', 'admin') - Simple role storage
- `employee_no` (nullable) - Employee number/code
- `department_id` (FK → departments.id, nullable)
- `created_at`, `updated_at`

**Relationships:**
- belongsTo: Department
- hasMany: ProcurementRequests

---

### 2. **departments** Table
**Purpose:** Store list of departments

**Columns:**
- `id` (PK)
- `name` (string)
- `code` (nullable) - e.g. 'OPS', 'SALES', 'FIN', 'DRV', 'MNT', 'HR'
- `description` (nullable)
- `created_at`, `updated_at`

**Default Data (6 Departments):**
1. Operations / Fleet Management
2. Sales & Customer Support
3. Accounts & Finance
4. Drivers Management
5. Maintenance
6. HR

**Relationships:**
- hasMany: Users
- hasMany: ProcurementRequests

---

### 3. **procurement_requests** Table
**Purpose:** Store all Procurement Requests (PRs)

**Columns:**
- `id` (PK) - Procurement ID
- `user_id` (FK → users.id) - Who created the PR
- `procurement_type` (string) - stationery, car_expense, driver_expense, operational_expense
- `department_id` (FK → departments.id) - Concern department
- `description` (text) - Procurement description
- `status` (string) - ongoing, completed, cancelled (default: 'ongoing')
- `is_completed` (boolean, default: false)
- `completed_at` (nullable timestamp) - When admin marked as completed
- `received_at` (nullable timestamp) - When user marked as received
- `created_at`, `updated_at`

**Relationships:**
- belongsTo: User
- belongsTo: Department

**Scopes:**
- `ongoing()` - Filter ongoing PRs
- `completed()` - Filter completed PRs

---

### 4. **vendors** Table
**Purpose:** Store vendor/supplier information

**Columns:**
- `id` (PK)
- `name` (string)
- `type` (string) - Links with procurement types (stationery, car_expense, etc.)
- `address` (nullable text)
- `phone` (nullable string)
- `email` (nullable string)
- `notes` (nullable text)
- `created_at`, `updated_at`

**Usage:** Admin selects vendor when processing PR

---

### 5. **inventory_items** Table
**Purpose:** Store inventory items for suggestions

**Columns:**
- `id` (PK)
- `name` (string) - Item name (e.g. 'Printer Paper A4')
- `procurement_type` (string) - Links with PR types
- `department_id` (FK → departments.id, nullable) - Which department usually uses
- `quantity` (integer) - Current stock
- `unit` (nullable string) - e.g. 'pcs', 'packs', 'liters'
- `min_quantity` (nullable integer) - For low stock alerts (future)
- `created_at`, `updated_at`

**Usage:** Admin sees inventory suggestions when processing PR

---

### 6. **notifications** Table
**Purpose:** Store in-app notifications

**Columns:**
- `id` (PK)
- `user_id` (FK → users.id) - Who receives notification
- `title` (string) - Short message title
- `message` (text) - Detail message
- `is_read` (boolean, default: false)
- `created_at`, `updated_at`

**Examples:**
- "Your PR #001 has been completed."
- "User John Doe has marked PR #001 as received."

---

## 🔄 Complete Workflow

```
1. User creates PR
   ↓
2. PR appears in User Dashboard (Status: Ongoing)
   ↓
3. Admin sees PR in Filament Admin Panel
   ↓
4. Admin clicks PR → Sees inventory suggestions (based on PR type)
   ↓
5. Admin selects inventory item (if available) OR skips
   ↓
6. Admin selects vendor
   ↓
7. Admin processes order
   ↓
8. Item received → Added to inventory
   ↓
9. Admin marks PR as "Completed"
   ↓
10. User gets notification → "Received" button becomes active
   ↓
11. User clicks "Received" → Admin gets confirmation notification
```

---

## 🎨 User Panel Features (Blade Templates)

### Pages Required:
1. **Dashboard** (`/dashboard`)
   - Shows all PRs created by logged-in user
   - Filter tabs: All, Ongoing, Completed
   - "Create New PR" button
   - PR cards with status badges

2. **Create PR** (`/create-pr`)
   - Form fields:
     - Procurement Type (dropdown)
     - Department (auto-filled, can change)
     - Description (textarea)
   - Submit button

3. **PR Details** (`/pr/{id}`)
   - PR information
   - Progress timeline
   - "Mark as Received" button (if completed)

---

## 🔧 Admin Panel Features (Laravel Filament)

### Modules Required:
1. **Dashboard**
   - Statistics (Total PRs, Ongoing, Completed)
   - Recent PRs list
   - Filter options

2. **Procurement Requests (PRs)**
   - View all PRs
   - Edit PR details
   - Inventory suggestions (when editing PR)
   - Vendor selection
   - Mark as Completed

3. **Vendors**
   - CRUD operations
   - Filter by type

4. **Inventory**
   - CRUD operations
   - Track quantities
   - Link to procurement types

5. **Users**
   - View all users
   - User details (Name, Employee No, Department, Email)
   - Read-only or view-only

---

## 📝 Procurement Types

1. **Stationery**
2. **Car Expense**
3. **Driver Expense**
4. **Operational Expense**

---

## 🚀 Implementation Plan (Step by Step)

### Phase 1: Roles & Permissions ✅ (First Priority)
- [ ] Install Spatie Laravel Permission
- [ ] Create roles: `user`, `admin`
- [ ] Setup middleware
- [ ] Login redirect logic (role-based)
- [ ] Admin seeder (1 admin user)

### Phase 2: Laravel Filament Setup
- [ ] Install Filament
- [ ] Configure admin panel
- [ ] Setup admin login
- [ ] Create admin dashboard

### Phase 3: Database Tables
- [ ] Departments migration + seeder
- [ ] Users table update (add department_id, employee_no)
- [ ] Procurement Requests migration
- [ ] Vendors migration
- [ ] Inventory Items migration
- [ ] Notifications migration

### Phase 4: Models & Relationships
- [ ] Department model
- [ ] ProcurementRequest model
- [ ] Vendor model
- [ ] InventoryItem model
- [ ] Notification model
- [ ] User model relationships

### Phase 5: Admin Panel (Filament)
- [ ] PRs Resource
- [ ] Vendors Resource
- [ ] Inventory Resource
- [ ] Users Resource
- [ ] Dashboard widgets

### Phase 6: User Panel (Blade)
- [ ] Dashboard page
- [ ] Create PR page
- [ ] PR Details page
- [ ] Controller & Routes

### Phase 7: Notifications
- [ ] Notification system
- [ ] PR completed notification
- [ ] Item received notification

---

## ✅ Current Status

### Completed:
- ✅ Laravel 12 project setup
- ✅ Laravel Breeze authentication
- ✅ Database design document
- ✅ Project requirements documented

### Pending:
- ⏳ Roles & Permissions
- ⏳ Filament installation
- ⏳ Database migrations
- ⏳ Models & Controllers
- ⏳ Admin Panel (Filament)
- ⏳ User Panel (Blade)
- ⏳ Notification system

---

## 📌 Key Points to Remember

1. **Admin User:** Only 1 admin, created via seeder
2. **Departments:** 6 fixed departments (Operations, Sales, Finance, Drivers, Maintenance, HR)
3. **Procurement Types:** 4 types (Stationery, Car Expense, Driver Expense, Operational Expense)
4. **Workflow:** User creates → Admin processes → Admin completes → User receives
5. **Access Control:** Role-based (user vs admin)
6. **Admin Panel:** Filament (separate login)
7. **User Panel:** Blade templates (common login)

---

## 🎯 Next Immediate Steps

1. **Install Spatie Laravel Permission**
2. **Setup roles and permissions**
3. **Create admin seeder**
4. **Install Filament**
5. **Start with database migrations**

---

**Project Status:** Ready for implementation  
**Priority:** Roles & Permissions first, then Filament, then database, then panels

