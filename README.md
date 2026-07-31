# SuiteCRM Procurement Management System

A customized Procurement Management System built on **SuiteCRM 7.15.1** during my internship at the **Department of Science and Technology – Advanced Science and Technology Institute (DOST-ASTI)**.

This project extends the core functionality of SuiteCRM into a government-oriented procurement management platform by introducing custom procurement modules, supplier access, group email integration, workflow automation, and procurement monitoring.

---

## Features

### Procurement Workflow

The system follows the procurement process:

```
Request
    ↓
Market Analysis
    ↓
Procurement Opportunity
    ↓
Request for Quotation (RFQ)
    ↓
Supplier Quotations
    ↓
Evaluation
    ↓
Contract
    ↓
Meeting
    ↓
Reminder & Monitoring
```

---

## Custom Modules

- Market Analysis
- Procurement Items
- Procurement Opportunities
- Request for Quotation (RFQ)
- Supplier Quotes
- Contracts
- Meetings
- Supplier Management
- Group Email Integration

---

## Supplier Portal

Suppliers are able to:

- View available Procurement Opportunities
- Submit quotations directly
- View procurement details assigned by the administrator
- Manage their own supplier account

Suppliers **cannot**:

- Edit administrator-created procurement records
- Modify quotations submitted by other suppliers
- Access administrative modules

---

## Group Email Integration

The customized Group Email module allows administrators to:

- Organize contacts into groups
- Send emails to multiple suppliers simultaneously
- Simplify procurement announcements
- Reduce repetitive email sending

---

## Future AI Features

Planned enhancements include AI-assisted document processing such as:

- Automatic extraction of procurement information
- OCR document scanning
- Auto-populating form fields from uploaded documents
- Intelligent supplier document analysis

The goal is to minimize manual data entry and improve procurement efficiency.

---

# Technologies Used

| Technology | Version |
|------------|---------|
| SuiteCRM | 7.15.1 |
| PHP | 8.2.x |
| Apache HTTP Server | 2.4.x |
| MySQL | 8.x |
| Homebrew | Latest |
| macOS | Apple Silicon (M1) |

---

# Development Environment

```
MacBook Air M1
macOS
Apache (Homebrew)
PHP 8.2
MySQL
SuiteCRM 7.15.1
```

---

# Installation

## 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
```

---

## 2. Move into the project

```bash
cd YOUR_REPOSITORY
```

---

## 3. Configure Apache

Point your Apache document root to the project directory.

Example:

```
/opt/homebrew/var/www/
```

---

## 4. Install PHP dependencies

If needed:

```bash
composer install
```

---

## 5. Create a MySQL database

Example:

```sql
CREATE DATABASE suitecrm;
```

Import your SQL backup:

```bash
mysql -u root -p suitecrm < database.sql
```

---

## 6. Configure SuiteCRM

Edit:

```
config.php
```

Update:

- Database Name
- Database Username
- Database Password

---

## 7. Repair the System

Navigate to:

```
Admin
→ Repair
→ Quick Repair and Rebuild
```

---

## 8. Run Apache

Example (Homebrew):

```bash
brew services start httpd
```

Run MySQL:

```bash
brew services start mysql
```

---

## 9. Open SuiteCRM

```
http://localhost:8080
```

---

# Demo Accounts

Note: Demo account credentials are not included in this repository for security purposes. They are documented in the Accomplishment Report submitted as part of this project.

---

# Repository Structure

```
custom/
modules/
include/
themes/
cache/
upload/
docs/
README.md
```

---

# Security

The following files should **NOT** be committed to GitHub:

```
config.php
config_override.php
cache/
upload/
*.sql
suitecrm.log
vendor/
```

These files contain environment-specific configuration, uploaded files, logs, and sensitive credentials.

---

# License

This repository contains customizations developed for educational and internship purposes.

The underlying SuiteCRM software remains licensed under **AGPLv3**.

Custom modules and additional source code in this repository are intended for educational, research, and demonstration purposes.

---

# Author

**Shamel Larosa**

BS Computer Science

University of the Philippines Los Baños

DOST-ASTI Intern

---

# Future Improvements

- AI-assisted document processing
- OCR-based procurement data extraction
- Automated supplier accreditation validation
- Dashboard analytics
- Email notifications
- Procurement deadline reminders
- Approval workflow automation
- Role-based procurement dashboards
- Advanced reporting and analytics
