# Software Requirements Specification (SRS)
## Procurement Management System

**Document Version:** 1.0  
**Date:** December 24, 2025  
**Project Name:** Procurement Management System  
**Project Code:** PMS-2025  
**Technology Stack:** PHP Laravel 12, Laravel Filament, SQLite/MySQL  
**Prepared By:** Development Team  
**Status:** Draft

---

## 1. Introduction

### 1.1 Purpose
This document provides a detailed description of the Procurement Management System. It includes functional and non-functional requirements, system architecture, database design, and implementation specifications.

### 1.2 Scope
The Procurement Management System is a web-based application designed to manage procurement requests, vendor information, inventory items, and track the complete procurement workflow from request creation to item receipt.

### 1.3 Definitions, Acronyms, and Abbreviations
- **PR:** Procurement Request
- **SRS:** Software Requirements Specification
- **CRUD:** Create, Read, Update, Delete
- **RBAC:** Role-Based Access Control
- **API:** Application Programming Interface

### 1.4 References
- Laravel Framework Documentation
- Laravel Filament Documentation
- Spatie Laravel Permission Documentation

### 1.5 Overview
This document is organized into sections covering system overview, functional requirements, non-functional requirements, system architecture, database design, and implementation details.

---

## 2. System Overview

### 2.1 Product Perspective
The Procurement Management System is a standalone web application built using:
- **Backend:** PHP Laravel 12 Framework
- **Admin Panel:** Laravel Filament
- **Frontend:** Blade Templates (User Panel), Filament UI (Admin Panel)
- **Database:** SQLite (Development), MySQL (Production)
- **Authentication:** Laravel Breeze

### 2.2 Product Functions
The system provides the following main functions:
1. User authentication and authorization
2. Procurement request creation and management
3. Admin panel for PR processing
4. Vendor management
5. Inventory management
6. Notification system
7. Department management

### 2.3 User Classes and Characteristics

#### 2.3.1 User (Employee)
- **Role:** Regular employee
- **Access Level:** Limited to own PRs
- **Capabilities:**
  - Create procurement requests
  - View own PRs
  - Track PR status
  - Mark items as received
- **Interface:** User Dashboard (Blade Templates)

#### 2.3.2 Admin (Procurement Manager)
- **Role:** System administrator
- **Access Level:** Full system access
- **Capabilities:**
  - View all PRs
  - Process PRs (inventory selection, vendor selection)
  - Manage vendors
  - Manage inventory
  - View all users
  - Mark PRs as completed
- **Interface:** Filament Admin Panel
- **Quantity:** Only 1 admin user (created via seeder)

---

## 3. Functional Requirements

### 3.1 Authentication & Authorization

#### 3.1.1 User Authentication
- **FR-001:** System shall provide a common login page for both users and admins
- **FR-002:** System shall authenticate users using email and password
- **FR-003:** System shall support "Remember Me" functionality
- **FR-004:** System shall redirect users based on their role after login:
  - User → `/dashboard` (User Dashboard)
  - Admin → `/admin` (Filament Admin Panel)

#### 3.1.2 Role-Based Access Control
- **FR-005:** System shall implement role-based access control using Spatie Laravel Permission
- **FR-006:** System shall have two roles: `user` and `admin`
- **FR-007:** System shall restrict access based on user roles
- **FR-008:** System shall create admin user via database seeder

### 3.2 User Panel (Employee Side)

#### 3.2.1 Dashboard
- **FR-009:** System shall display all PRs created by the logged-in user
- **FR-010:** System shall provide filter options: All, Ongoing, Completed
- **FR-011:** System shall display PR cards with:
  - PR number
  - Procurement type
  - Department
  - Description (truncated)
  - Status badge
  - Created date
  - Action buttons
- **FR-012:** System shall provide "Create New PR" button

#### 3.2.2 Create Procurement Request
- **FR-013:** System shall provide a form to create new PR with fields:
  - Procurement Type (dropdown: Stationery, Car Expense, Driver Expense, Operational Expense)
  - Department (auto-filled with user's department, editable)
  - Description (textarea, minimum 10 characters)
- **FR-014:** System shall validate all required fields
- **FR-015:** System shall save PR with status "ongoing" upon creation
- **FR-016:** System shall redirect to dashboard after successful PR creation

#### 3.2.3 PR Details View
- **FR-017:** System shall display complete PR information
- **FR-018:** System shall display progress timeline showing:
  - PR Created
  - Under Review
  - Processing
  - Completed (if applicable)
  - Received (if applicable)
- **FR-019:** System shall display "Mark as Received" button only when PR status is "completed" and not yet received
- **FR-020:** System shall send notification to admin when user marks PR as received

### 3.3 Admin Panel (Filament)

#### 3.3.1 Dashboard
- **FR-021:** System shall display statistics:
  - Total PRs
  - Ongoing PRs
  - Completed PRs
- **FR-022:** System shall display recent PRs list
- **FR-023:** System shall provide filter options

#### 3.3.2 Procurement Requests Management
- **FR-024:** System shall display all PRs in a table format
- **FR-025:** System shall allow admin to view PR details
- **FR-026:** System shall show inventory suggestions based on PR type when editing PR
- **FR-027:** System shall allow admin to select inventory items or skip
- **FR-028:** System shall allow admin to select vendor for PR
- **FR-029:** System shall allow admin to mark PR as "Completed"
- **FR-030:** System shall send notification to user when PR is marked as completed

#### 3.3.3 Vendors Management
- **FR-031:** System shall provide CRUD operations for vendors
- **FR-032:** System shall store vendor information:
  - Name
  - Type (linked with procurement types)
  - Address
  - Phone
  - Email
  - Notes
- **FR-033:** System shall allow filtering vendors by type

#### 3.3.4 Inventory Management
- **FR-034:** System shall provide CRUD operations for inventory items
- **FR-035:** System shall store inventory information:
  - Item name
  - Procurement type
  - Department (optional)
  - Quantity
  - Unit
  - Minimum quantity (for alerts)
- **FR-036:** System shall suggest inventory items based on PR type

#### 3.3.5 Users Management
- **FR-037:** System shall display all users in a table
- **FR-038:** System shall display user information:
  - Name
  - Employee Number
  - Department
  - Email
  - Role
- **FR-039:** System shall provide read-only access to user data

### 3.4 Notification System

#### 3.4.1 Notifications
- **FR-040:** System shall create notification when PR is completed
- **FR-041:** System shall create notification when user marks PR as received
- **FR-042:** System shall store notifications with:
  - User ID (recipient)
  - Title
  - Message
  - Read status
- **FR-043:** System shall mark notifications as read when viewed

---

## 4. Non-Functional Requirements

### 4.1 Performance Requirements
- **NFR-001:** System shall load pages within 2 seconds under normal load
- **NFR-002:** System shall support at least 100 concurrent users
- **NFR-003:** Database queries shall be optimized with proper indexing

### 4.2 Security Requirements
- **NFR-004:** System shall use Laravel's built-in password hashing (bcrypt)
- **NFR-005:** System shall implement CSRF protection for all forms
- **NFR-006:** System shall use role-based access control
- **NFR-007:** System shall prevent unauthorized access to admin panel
- **NFR-008:** System shall validate all user inputs

### 4.3 Usability Requirements
- **NFR-009:** System shall provide intuitive user interface
- **NFR-010:** System shall display clear error messages
- **NFR-011:** System shall provide responsive design for mobile devices
- **NFR-012:** System shall use consistent navigation

### 4.4 Reliability Requirements
- **NFR-013:** System shall handle errors gracefully
- **NFR-014:** System shall provide data backup mechanism
- **NFR-015:** System shall maintain data integrity with foreign key constraints

### 4.5 Scalability Requirements
- **NFR-016:** System shall be designed to support future feature additions
- **NFR-017:** System architecture shall allow easy extension

---

## 5. System Architecture

### 5.1 Technology Stack

#### 5.1.1 Backend
- **Framework:** PHP Laravel 12
- **PHP Version:** PHP 8.2+
- **Package Manager:** Composer

#### 5.1.2 Frontend
- **User Panel:** Blade Templates + Tailwind CSS
- **Admin Panel:** Laravel Filament
- **JavaScript:** Vanilla JS / Alpine.js (via Filament)

#### 5.1.3 Database
- **Development:** SQLite
- **Production:** MySQL
- **ORM:** Eloquent

#### 5.1.4 Authentication
- **Package:** Laravel Breeze
- **Roles & Permissions:** Spatie Laravel Permission

### 5.2 System Components

#### 5.2.1 User Panel Components
- Dashboard Controller
- Procurement Request Controller
- Blade Views (Dashboard, Create PR, PR Details)
- Routes (web.php)

#### 5.2.2 Admin Panel Components
- Filament Resources (PRs, Vendors, Inventory, Users)
- Filament Dashboard
- Filament Widgets

#### 5.2.3 Core Components
- Models (User, Department, ProcurementRequest, Vendor, InventoryItem, Notification)
- Migrations
- Seeders (Departments, Admin User)
- Middleware (Role-based)

### 5.3 Database Architecture

#### 5.3.1 Database Tables
1. **users** - User accounts
2. **departments** - Department information
3. **procurement_requests** - PR data
4. **vendors** - Vendor information
5. **inventory_items** - Inventory data
6. **notifications** - Notification data
7. **roles** - Role definitions (Spatie)
8. **permissions** - Permission definitions (Spatie)
9. **model_has_roles** - User-role relationships (Spatie)

#### 5.3.2 Relationships
- User → Department (Many-to-One)
- User → ProcurementRequests (One-to-Many)
- Department → ProcurementRequests (One-to-Many)
- User → Notifications (One-to-Many)

---

## 6. Database Design

### 6.1 Entity Relationship Diagram (Conceptual)

```
users (1) ──→ (M) procurement_requests
  │
  │ (M)
  ↓
departments (1) ──→ (M) procurement_requests

users (1) ──→ (M) notifications

vendors (independent)
inventory_items (independent)
```

### 6.2 Table Specifications

#### 6.2.1 users Table
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, AI | Primary key |
| name | string | Required | User full name |
| email | string | Unique, Required | User email |
| email_verified_at | timestamp | Nullable | Email verification |
| password | string | Required | Hashed password |
| remember_token | string | Nullable | Remember me token |
| role | string | Default: 'user' | User role |
| employee_no | string | Nullable | Employee number |
| department_id | bigint | FK, Nullable | Department reference |
| created_at | timestamp | Auto | Creation timestamp |
| updated_at | timestamp | Auto | Update timestamp |

#### 6.2.2 departments Table
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, AI | Primary key |
| name | string | Required | Department name |
| code | string | Nullable | Department code |
| description | text | Nullable | Department description |
| created_at | timestamp | Auto | Creation timestamp |
| updated_at | timestamp | Auto | Update timestamp |

**Default Data:**
1. Operations / Fleet Management (OPS)
2. Sales & Customer Support (SALES)
3. Accounts & Finance (FIN)
4. Drivers Management (DRV)
5. Maintenance (MNT)
6. HR (HR)

#### 6.2.3 procurement_requests Table
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, AI | Procurement ID |
| user_id | bigint | FK, Required | Creator user |
| procurement_type | string | Required | Type of procurement |
| department_id | bigint | FK, Nullable | Department |
| description | text | Required | PR description |
| status | string | Default: 'ongoing' | PR status |
| is_completed | boolean | Default: false | Completion flag |
| completed_at | timestamp | Nullable | Completion time |
| received_at | timestamp | Nullable | Receipt time |
| created_at | timestamp | Auto | Creation timestamp |
| updated_at | timestamp | Auto | Update timestamp |

**Procurement Types:**
- stationery
- car_expense
- driver_expense
- operational_expense

**Status Values:**
- ongoing
- completed
- cancelled

#### 6.2.4 vendors Table
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, AI | Primary key |
| name | string | Required | Vendor name |
| type | string | Required | Vendor type |
| address | text | Nullable | Vendor address |
| phone | string | Nullable | Contact phone |
| email | string | Nullable | Contact email |
| notes | text | Nullable | Additional notes |
| created_at | timestamp | Auto | Creation timestamp |
| updated_at | timestamp | Auto | Update timestamp |

#### 6.2.5 inventory_items Table
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, AI | Primary key |
| name | string | Required | Item name |
| procurement_type | string | Required | Linked type |
| department_id | bigint | FK, Nullable | Department |
| quantity | integer | Required | Current stock |
| unit | string | Nullable | Unit of measure |
| min_quantity | integer | Nullable | Minimum stock |
| created_at | timestamp | Auto | Creation timestamp |
| updated_at | timestamp | Auto | Update timestamp |

#### 6.2.6 notifications Table
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, AI | Primary key |
| user_id | bigint | FK, Required | Recipient user |
| title | string | Required | Notification title |
| message | text | Required | Notification message |
| is_read | boolean | Default: false | Read status |
| created_at | timestamp | Auto | Creation timestamp |
| updated_at | timestamp | Auto | Update timestamp |

---

## 7. User Interface Requirements

### 7.1 User Panel (Blade Templates)

#### 7.1.1 Dashboard Page
- **Layout:** Header with user name and logout
- **Components:**
  - "Create New PR" button (prominent)
  - Filter tabs (All, Ongoing, Completed)
  - PR cards with status badges
  - Empty state message

#### 7.1.2 Create PR Page
- **Layout:** Form with back button
- **Components:**
  - Procurement Type dropdown
  - Department dropdown (pre-filled)
  - Description textarea
  - Cancel and Submit buttons
  - Validation error messages

#### 7.1.3 PR Details Page
- **Layout:** Header with PR number and status
- **Components:**
  - PR information section
  - Progress timeline
  - "Mark as Received" button (conditional)

### 7.2 Admin Panel (Filament)

#### 7.2.1 Dashboard
- **Layout:** Filament default layout
- **Components:**
  - Statistics widgets
  - Recent PRs table
  - Quick actions

#### 7.2.2 Resources
- **PRs Resource:** Table view with filters, edit form with inventory suggestions
- **Vendors Resource:** CRUD interface
- **Inventory Resource:** CRUD interface
- **Users Resource:** Read-only table view

---

## 8. Security Requirements

### 8.1 Authentication
- Password hashing using bcrypt
- Session management
- Remember me functionality
- Password reset capability

### 8.2 Authorization
- Role-based access control
- Route protection via middleware
- Resource authorization

### 8.3 Data Protection
- CSRF protection on all forms
- Input validation and sanitization
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade escaping)

---

## 9. Implementation Plan

### 9.1 Phase 1: Foundation Setup
1. Install Spatie Laravel Permission
2. Create roles and permissions
3. Setup middleware
4. Create admin seeder
5. Implement login redirect logic

### 9.2 Phase 2: Admin Panel
1. Install Laravel Filament
2. Configure Filament
3. Create Filament resources
4. Setup dashboard widgets

### 9.3 Phase 3: Database
1. Create migrations for all tables
2. Create models with relationships
3. Create seeders (departments, admin)
4. Run migrations

### 9.4 Phase 4: User Panel
1. Create controllers
2. Create Blade views
3. Setup routes
4. Implement functionality

### 9.5 Phase 5: Notifications
1. Create notification system
2. Implement notification triggers
3. Create notification views

---

## 10. Testing Requirements

### 10.1 Unit Testing
- Model relationships
- Controller methods
- Validation rules

### 10.2 Integration Testing
- Authentication flow
- PR creation workflow
- Admin processing workflow

### 10.3 User Acceptance Testing
- User panel functionality
- Admin panel functionality
- Complete workflow testing

---

## 11. Deployment Requirements

### 11.1 Environment
- PHP 8.2 or higher
- Composer
- Node.js and NPM
- Database (SQLite/MySQL)

### 11.2 Configuration
- Environment variables setup
- Database configuration
- Application key generation
- Asset compilation

---

## 12. Maintenance and Support

### 12.1 Documentation
- Code documentation
- User manual
- Admin manual
- API documentation (if applicable)

### 12.2 Future Enhancements
- Email notifications
- PDF generation for PRs
- Advanced reporting
- Multi-level approvals
- Budget tracking

---

## 13. Use Cases

### 13.1 Use Case 1: User Login
**Actor:** User/Admin  
**Precondition:** User has valid account  
**Main Flow:**
1. User navigates to login page
2. User enters email and password
3. System validates credentials
4. System checks user role
5. If user → redirect to `/dashboard`
6. If admin → redirect to `/admin`
**Postcondition:** User is authenticated and redirected

### 13.2 Use Case 2: Create Procurement Request
**Actor:** User (Employee)  
**Precondition:** User is logged in  
**Main Flow:**
1. User clicks "Create New PR" button
2. System displays create PR form
3. User selects procurement type
4. System auto-fills department (user's department)
5. User enters description
6. User submits form
7. System validates input
8. System creates PR with status "ongoing"
9. System redirects to dashboard
**Postcondition:** New PR created and visible in dashboard

### 13.3 Use Case 3: Process Procurement Request (Admin)
**Actor:** Admin  
**Precondition:** Admin is logged in, PR exists  
**Main Flow:**
1. Admin views PR list
2. Admin clicks on a PR
3. System displays PR details
4. System shows inventory suggestions (based on PR type)
5. Admin selects inventory item OR skips
6. Admin selects vendor
7. Admin saves changes
8. Admin marks PR as "Completed"
9. System updates PR status
10. System creates notification for user
**Postcondition:** PR is completed, user notified

### 13.4 Use Case 4: Mark PR as Received
**Actor:** User (Employee)  
**Precondition:** PR status is "completed"  
**Main Flow:**
1. User views PR details
2. System displays "Mark as Received" button
3. User clicks button
4. System updates `received_at` timestamp
5. System creates notification for admin
**Postcondition:** PR marked as received, admin notified

---

## 14. Data Flow Diagrams

### 14.1 PR Creation Flow
```
User → Create PR Form → Validation → Controller → Model → Database
                                                      ↓
                                              Success Response
                                                      ↓
                                              Redirect Dashboard
```

### 14.2 PR Processing Flow (Admin)
```
Admin → View PR → Edit PR → Inventory Suggestions → Select Vendor
                                                          ↓
                                                    Save Changes
                                                          ↓
                                                    Mark Complete
                                                          ↓
                                              Notification to User
```

### 14.3 Authentication Flow
```
User → Login Form → Authentication → Role Check
                                        ↓
                              ┌─────────┴─────────┐
                              ↓                   ↓
                         User Role           Admin Role
                              ↓                   ↓
                         Dashboard          Filament Panel
```

---

## 15. Business Rules

### 15.1 Procurement Request Rules
- **BR-001:** A user can only view their own PRs
- **BR-002:** PR status must be "ongoing" when created
- **BR-003:** Only admin can mark PR as "completed"
- **BR-004:** User can mark PR as "received" only when status is "completed"
- **BR-005:** PR description must be at least 10 characters

### 15.2 Department Rules
- **BR-006:** There are exactly 6 departments (fixed list)
- **BR-007:** User's department is auto-filled in PR form but can be changed
- **BR-008:** Department cannot be deleted if it has associated users or PRs

### 15.3 Vendor Rules
- **BR-009:** Vendor type must match one of the procurement types
- **BR-010:** Vendor name must be unique

### 15.4 Inventory Rules
- **BR-011:** Inventory suggestions are based on PR type
- **BR-012:** Quantity cannot be negative
- **BR-013:** Minimum quantity is optional but recommended

### 15.5 User Rules
- **BR-014:** Only one admin user exists in the system
- **BR-015:** Admin user is created via seeder only
- **BR-016:** User email must be unique
- **BR-017:** Employee number is optional but recommended

---

## 16. Constraints

### 16.1 Technical Constraints
- **C-001:** System must run on PHP 8.2 or higher
- **C-002:** System requires Laravel 12 framework
- **C-003:** Database must support foreign key constraints
- **C-004:** System must use SQLite for development, MySQL for production

### 16.2 Business Constraints
- **C-005:** Only one admin user allowed
- **C-006:** Departments list is fixed (6 departments)
- **C-007:** Procurement types are fixed (4 types)
- **C-008:** Users cannot delete their own PRs

### 16.3 Operational Constraints
- **C-009:** System must be accessible via web browser
- **C-010:** System requires internet connection
- **C-011:** System must support modern browsers (Chrome, Firefox, Safari, Edge)

---

## 17. Assumptions

### 17.1 Technical Assumptions
- **A-001:** Server has PHP 8.2+ installed
- **A-002:** Composer is available for package management
- **A-003:** Database server is accessible
- **A-004:** Web server (Apache/Nginx) is configured

### 17.2 Business Assumptions
- **A-005:** All users have valid email addresses
- **A-006:** Users understand basic web navigation
- **A-007:** Admin has knowledge of procurement process
- **A-008:** Departments remain stable (no frequent changes)

### 17.3 User Assumptions
- **A-009:** Users have basic computer literacy
- **A-010:** Users have access to internet
- **A-011:** Users will use system during business hours

---

## 18. Dependencies

### 18.1 External Dependencies
- **D-001:** Laravel Framework 12
- **D-002:** Laravel Breeze (Authentication)
- **D-003:** Laravel Filament (Admin Panel)
- **D-004:** Spatie Laravel Permission (Roles & Permissions)
- **D-005:** PHP 8.2 or higher
- **D-006:** Composer
- **D-007:** Node.js and NPM (for asset compilation)

### 18.2 Internal Dependencies
- **D-008:** Database must be created before migrations
- **D-009:** Departments must exist before creating users
- **D-010:** Users must exist before creating PRs
- **D-011:** Roles must be created before assigning to users

---

## 19. Error Handling

### 19.1 Validation Errors
- **EH-001:** Form validation errors displayed inline
- **EH-002:** Required field errors shown with red border
- **EH-003:** Error messages in user's language (English)

### 19.2 System Errors
- **EH-004:** 404 errors for non-existent resources
- **EH-005:** 403 errors for unauthorized access
- **EH-006:** 500 errors logged, user sees friendly message
- **EH-007:** Database errors handled gracefully

### 19.3 User Errors
- **EH-008:** Invalid login credentials → "Invalid credentials" message
- **EH-009:** Duplicate email → "Email already exists" message
- **EH-010:** Access denied → "You don't have permission" message

---

## 20. Data Validation Rules

### 20.1 User Registration/Update
- Email: Required, valid email format, unique
- Name: Required, minimum 3 characters, maximum 255 characters
- Password: Required, minimum 8 characters
- Employee Number: Optional, alphanumeric, maximum 50 characters

### 20.2 Procurement Request
- Procurement Type: Required, must be one of: stationery, car_expense, driver_expense, operational_expense
- Department: Required, must exist in departments table
- Description: Required, minimum 10 characters, maximum 5000 characters

### 20.3 Vendor
- Name: Required, minimum 3 characters, maximum 255 characters
- Type: Required, must match procurement type
- Email: Optional, valid email format if provided
- Phone: Optional, valid phone format if provided

### 20.4 Inventory Item
- Name: Required, minimum 3 characters, maximum 255 characters
- Procurement Type: Required, must match PR type
- Quantity: Required, integer, minimum 0
- Unit: Optional, maximum 20 characters

---

## 21. Sequence Diagrams

### 21.1 PR Creation Sequence
```
User          Controller        Model         Database
  |                |              |              |
  |--Create PR---->|              |              |
  |                |--Validate--->|              |
  |                |              |              |
  |                |              |--Save PR---->|
  |                |              |<--Success----|
  |                |<--Success----|              |
  |<--Redirect-----|              |              |
```

### 21.2 PR Processing Sequence (Admin)
```
Admin         Filament         Controller     Model      Database
  |              |                 |            |            |
  |--View PR---->|                 |            |            |
  |              |--Get PR-------->|            |            |
  |              |                 |--Fetch---->|            |
  |              |                 |            |--Query---->|
  |              |                 |            |<--Data-----|
  |              |<--PR Data-------|            |            |
  |<--Display----|                 |            |            |
  |              |                 |            |            |
  |--Edit PR---->|                 |            |            |
  |              |--Update-------->|            |            |
  |              |                 |--Update--->|            |
  |              |                 |            |--Save----->|
  |              |                 |            |<--Success-|
  |              |<--Success-------|            |            |
  |<--Updated----|                 |            |            |
```

---

## 22. State Transition Diagrams

### 22.1 PR Status States
```
[New] --Create--> [Ongoing] --Admin Process--> [Processing] --Admin Complete--> [Completed] --User Receive--> [Received]
                                                                                        |
                                                                                        |
                                                                                  [Cancelled]
```

---

## 23. Interface Specifications

### 23.1 User Panel Interface

#### 23.1.1 Dashboard Interface
- **URL:** `/dashboard`
- **Method:** GET
- **Authentication:** Required (User role)
- **Response:** HTML page with PR list
- **Components:**
  - Header (User name, Logout button)
  - Create PR button
  - Filter tabs (All, Ongoing, Completed)
  - PR cards grid
  - Empty state (if no PRs)

#### 23.1.2 Create PR Interface
- **URL:** `/create-pr`
- **Methods:** GET (form), POST (submit)
- **Authentication:** Required (User role)
- **Form Fields:**
  - Procurement Type (select)
  - Department (select, pre-filled)
  - Description (textarea)
- **Validation:** Client-side and server-side
- **Response:** Redirect to dashboard on success

#### 23.1.3 PR Details Interface
- **URL:** `/pr/{id}`
- **Method:** GET
- **Authentication:** Required (User role)
- **Authorization:** User can only view own PRs
- **Response:** HTML page with PR details and timeline

### 23.2 Admin Panel Interface (Filament)

#### 23.2.1 Admin Dashboard
- **URL:** `/admin`
- **Method:** GET
- **Authentication:** Required (Admin role)
- **Response:** Filament dashboard with widgets

#### 23.2.2 PRs Resource
- **URL:** `/admin/procurement-requests`
- **Methods:** GET (list), GET (create), POST (store), GET (edit), PUT (update), DELETE (destroy)
- **Authentication:** Required (Admin role)
- **Features:** Table view, filters, edit form with inventory suggestions

---

## 24. Performance Specifications

### 24.1 Response Time Requirements
- **PT-001:** Page load time: < 2 seconds
- **PT-002:** Database query time: < 500ms
- **PT-003:** Form submission: < 1 second
- **PT-004:** Search/filter operations: < 1 second

### 24.2 Throughput Requirements
- **PT-005:** Support 100 concurrent users
- **PT-006:** Handle 1000 PRs per day
- **PT-007:** Process 50 PRs per hour

### 24.3 Resource Requirements
- **PT-008:** Memory usage: < 256MB per request
- **PT-009:** Database connections: < 20 concurrent
- **PT-010:** File storage: < 1GB for application

---

## 25. Backup and Recovery

### 25.1 Backup Requirements
- **BR-001:** Daily database backups
- **BR-002:** Weekly full system backups
- **BR-003:** Backup retention: 30 days
- **BR-004:** Backup location: Secure off-site storage

### 25.2 Recovery Requirements
- **BR-005:** Database restore time: < 1 hour
- **BR-006:** System restore time: < 4 hours
- **BR-007:** Data loss tolerance: Maximum 24 hours

---

## 26. Configuration Management

### 26.1 Environment Configuration
- **CM-001:** Development environment (SQLite)
- **CM-002:** Production environment (MySQL)
- **CM-003:** Environment variables in `.env` file
- **CM-004:** Configuration caching for production

### 26.2 Application Configuration
- **CM-005:** Timezone: Configurable
- **CM-006:** Locale: English (default)
- **CM-007:** Date format: Y-m-d H:i:s
- **CM-008:** Pagination: 15 items per page

---

## 27. Appendices

### 27.1 Glossary
- **PR:** Procurement Request - A request created by user for procurement of items/services
- **CRUD:** Create, Read, Update, Delete operations
- **RBAC:** Role-Based Access Control - Access control based on user roles
- **ORM:** Object-Relational Mapping - Database abstraction layer
- **MVC:** Model-View-Controller - Software architectural pattern
- **API:** Application Programming Interface
- **CSRF:** Cross-Site Request Forgery - Security attack prevention
- **XSS:** Cross-Site Scripting - Security attack prevention
- **SQL Injection:** Database attack prevention
- **Seeder:** Database seeding script for initial data

### 27.2 Abbreviations
- **SRS:** Software Requirements Specification
- **FR:** Functional Requirement
- **NFR:** Non-Functional Requirement
- **BR:** Business Rule
- **C:** Constraint
- **A:** Assumption
- **D:** Dependency
- **EH:** Error Handling
- **PT:** Performance Target
- **BR:** Backup Requirement
- **CM:** Configuration Management

### 27.3 Change Log
| Version | Date | Author | Changes |
|---------|------|--------|---------|
| 1.0 | 2025-12-24 | Development Team | Initial SRS document creation |

### 27.4 Document History
| Date | Version | Description |
|------|---------|-------------|
| 2025-12-24 | 1.0 | Complete SRS document with all sections |

### 27.5 Related Documents
- Database Design Document (DATABASE_TABLES.txt)
- Project Requirements Document (PROJECT_REQUIREMENTS.md)
- UI Design Document (UI_DESIGN.md)
- Project Review Document (PROJECT_REVIEW.md)

---

## 28. Approval

**Document Title:** Software Requirements Specification - Procurement Management System  
**Document Version:** 1.0  
**Document Date:** December 24, 2025

**Prepared by:** Development Team  
**Date:** December 24, 2025  
**Signature:** _________________

**Reviewed by:** [To be filled]  
**Date:** [To be filled]  
**Signature:** _________________

**Approved by:** [To be filled]  
**Date:** [To be filled]  
**Signature:** _________________

**Project Manager:** [To be filled]  
**Date:** [To be filled]  
**Signature:** _________________

---

## 29. Document Control

**Document Status:** Draft / Review / Approved  
**Distribution List:**
- Development Team
- Project Manager
- Stakeholders
- QA Team

**Confidentiality:** Internal Use Only  
**Classification:** Project Documentation

---

**End of Document**

**Total Pages:** [To be calculated]  
**Last Updated:** December 24, 2025  
**Next Review Date:** [To be determined]

