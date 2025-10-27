# ARS BROTHERS Tournament App

## Overview
ARS BROTHERS is a PHP-based tournament management system that allows users to join gaming tournaments, manage their wallet balance, and participate in competitive gaming events. The application has been adapted to run on Replit using SQLite database instead of MySQL.

## Project Status
**Status:** ✅ Fully functional and ready to use

## Architecture

### Technology Stack
- **Frontend:** HTML, Tailwind CSS (via CDN), JavaScript
- **Backend:** PHP 8.2
- **Database:** SQLite
- **Web Server:** PHP Built-in Development Server

### Database
The application uses SQLite with PDO for database operations. The database file is located at `database/ars_brothers.db`.

**Database Schema:**
- `users` - User accounts with wallet balance
- `admin` - Admin accounts
- `tournaments` - Tournament information
- `participants` - Tournament participation records
- `transactions` - Financial transaction history
- `deposits` - User deposit requests
- `withdrawals` - User withdrawal requests
- `settings` - Application settings (UPI ID, QR code URL)

### Project Structure
```
/
├── common/                 # Shared PHP files
│   ├── config.php         # Database configuration (PDO/SQLite)
│   ├── header.php         # User header template
│   └── bottom.php         # User footer template
├── admin/                 # Admin panel
│   ├── common/           # Admin templates
│   ├── index.php         # Admin dashboard
│   ├── login.php         # Admin login
│   ├── tournament.php    # Tournament management
│   ├── deposits.php      # Deposit approval
│   ├── withdrawals.php   # Withdrawal processing
│   ├── user.php          # User management
│   ├── manage_wallet.php # Wallet management
│   └── setting.php       # Settings management
├── database/              # SQLite database storage
│   └── ars_brothers.db   # Main database file
├── uploads/              # User uploaded files (screenshots, QR codes)
├── images/               # Application images and icons
├── index.php             # User home page (tournament list)
├── login.php             # User login/registration
├── add_money.php         # Deposit request page
├── withdraw.php          # Withdrawal request page
├── wallet.php            # Wallet and transaction history
├── my_tournaments.php    # User's joined tournaments
├── profile.php           # User profile management
├── install.php           # Database installation script
└── manifest.json         # PWA manifest
```

## Installation & Setup

### First Time Setup
1. Run the installation script: `php install.php`
2. This creates the SQLite database and default admin account
3. Default admin credentials:
   - Username: `admin`
   - Password: `admin123`

### Development
The application runs on PHP's built-in web server on port 5000:
```bash
php -S 0.0.0.0:5000
```

### Deployment
The application is configured for Replit's autoscale deployment:
- Deployment target: `autoscale` (for stateless web apps)
- Run command: `php -S 0.0.0.0:5000`

## Key Features

### User Features
- User registration and login
- Browse and join tournaments
- Wallet management (deposits and withdrawals via UPI)
- Transaction history
- Profile management
- View joined tournaments and results

### Admin Features
- Dashboard with statistics
- Create and manage tournaments
- Approve/reject deposit requests
- Process withdrawal requests
- Manage users (block/unblock)
- Manually adjust user wallet balances
- Configure UPI settings

## Recent Changes (Oct 2025)

### Database Migration (MySQL → SQLite)
The application was converted from MySQL/MySQLi to SQLite/PDO for Replit compatibility:

**Schema Changes:**
- `INT AUTO_INCREMENT` → `INTEGER PRIMARY KEY AUTOINCREMENT`
- `DECIMAL(10,2)` → `REAL`
- `TINYINT(1)` → `INTEGER`
- `ENUM` types → `VARCHAR` with `CHECK` constraints
- Removed `ENGINE=InnoDB`
- Replaced `NOW()` with `CURRENT_TIMESTAMP`

**Code Changes:**
- Converted all MySQLi operations to PDO
- Updated prepared statements from `bind_param()` to PDO parameter arrays
- Changed result fetching from `fetch_assoc()` to `fetch(PDO::FETCH_ASSOC)`
- Updated transaction handling to use PDO methods
- Removed `FOR UPDATE` clauses (not supported in SQLite)

All 16 PHP files were systematically converted while maintaining functionality.

## Default Credentials

### Admin Account
- Username: `admin`
- Password: `admin123`

**⚠️ Important:** Change the default admin password after first login!

### UPI Settings
- Default UPI ID: `your-upi-id@okhdfcbank`
- Default QR Code: Sample placeholder image

**⚠️ Important:** Update UPI settings in admin panel before accepting real payments!

## Configuration

### Database Configuration
Located in `common/config.php`:
- Database path: `database/ars_brothers.db`
- Connection type: PDO with SQLite
- Foreign keys enabled
- Error mode: Exception

### Security Considerations
- File uploads are restricted (`.htaccess` prevents PHP execution in uploads folder)
- Passwords are hashed using PHP's `password_hash()` with bcrypt
- Prepared statements prevent SQL injection
- Session-based authentication

## User Preferences
None specified yet. This file will be updated as user preferences are noted.

## Notes
- The application uses Tailwind CSS via CDN (not recommended for production)
- SQLite database file should be backed up regularly
- File uploads are stored in the `uploads/` directory
- For production deployment, consider:
  - Installing Tailwind CSS locally
  - Setting up proper SSL/TLS
  - Configuring stronger security headers
  - Regular database backups
