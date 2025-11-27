# 🏪 Inventory Management System

A modern, web-based inventory management system designed for small to medium businesses. Built with PHP and MySQL, featuring a beautiful responsive interface, secure user authentication, and comprehensive product management capabilities.

## 🚀 Project Overview

The Inventory Management System is a comprehensive solution for businesses looking to streamline their inventory operations. It provides an intuitive interface for managing products, tracking stock levels, and monitoring inventory value in real-time. The system is designed with security, usability, and scalability in mind, making it suitable for various business environments.

### Key Benefits
- **Real-time Inventory Tracking**: Monitor stock levels and inventory value instantly
- **User-friendly Interface**: Modern, responsive design that works on all devices
- **Secure Authentication**: Robust user management with role-based access
- **Comprehensive Reporting**: Detailed insights into inventory status and trends
- **Scalable Architecture**: Built to grow with your business needs

## 🛠️ Technologies Used

### Backend Technologies
- **PHP 8.1+** - Server-side scripting language
- **MySQL 8.0+** - Relational database management system
- **PDO** - Database abstraction layer for secure database operations

### Frontend Technologies
- **HTML5** - Semantic markup structure
- **CSS3** - Modern styling with gradients and animations
- **JavaScript** - Interactive functionality and form validation
- **Bootstrap 5.1.3** - Responsive CSS framework
- **Bootstrap Icons 1.7.2** - Icon library for consistent UI

### Development & Deployment
- **Apache 2.4+** or **Nginx** - Web server (production)
- **PHP Built-in Server** - Development server
- **Git** - Version control system

## ✨ Key Features

### 🔐 Authentication & Security
- **Secure User Registration** with email validation
- **Password Hashing** using PHP's `password_hash()` function
- **Session Management** with automatic timeout protection
- **CSRF Token Protection** for all forms
- **Input Validation & Sanitization** to prevent XSS attacks
- **SQL Injection Prevention** using prepared statements

### 📦 Product Management
- **Add/Edit/Delete Products** with comprehensive details
- **Real-time Stock Tracking** with quantity monitoring
- **SKU Management** with uniqueness validation
- **Category Organization** for better product classification
- **Price Management** with decimal precision support
- **Minimum Stock Alerts** for inventory control

### 📊 Dashboard & Analytics
- **Real-time Statistics** showing total products and inventory value
- **Low Stock Alerts** to prevent stockouts
- **Out-of-Stock Tracking** for immediate attention
- **Visual Status Indicators** with color-coded badges
- **Quick Action Buttons** for common tasks

### 🔍 Search & Filtering
- **Advanced Search** across product names, descriptions, and SKUs
- **Category Filtering** to organize products by type
- **Stock Status Filtering** (In Stock, Low Stock, Out of Stock)
- **Pagination** for handling large product catalogs

### 📱 Responsive Design
- **Mobile-First Approach** ensuring usability on all devices
- **Modern UI/UX** with gradient backgrounds and smooth animations
- **Cross-Browser Compatibility** supporting all modern browsers
- **Touch-Friendly Interface** for mobile and tablet users

## 👥 User Roles

### Administrator
- **Full System Access** to all features and functions
- **User Management** - Create, edit, and manage user accounts
- **System Configuration** - Modify application settings
- **Data Management** - Import/export data and manage backups
- **Security Oversight** - Monitor system security and access logs

### Manager
- **Product Management** - Add, edit, and delete products
- **Inventory Control** - Monitor stock levels and set alerts
- **Reporting Access** - View inventory reports and analytics
- **User Supervision** - Oversee regular user activities

### Regular User
- **Product Viewing** - Browse and search product catalog
- **Stock Checking** - View current stock levels
- **Basic Operations** - Perform routine inventory tasks
- **Profile Management** - Update personal information

## 📁 Project Structure

```
inventory_system/
├── 📂 config/
│   ├── config.php          # Application configuration & constants
│   └── database.php        # Database connection settings
├── 📂 pages/
│   ├── login.php          # User authentication page
│   ├── register.php       # User registration page
│   ├── dashboard.php      # Main dashboard with statistics
│   ├── products.php       # Product listing & management
│   ├── add_product.php    # Add new product form
│   ├── edit_product.php   # Edit existing product form
│   ├── profile.php        # User profile management
│   └── logout.php         # Session termination
├── 📂 assets/
│   └── 📂 css/
│       └── style.css      # Custom styles & animations
├── 📂 sql/
│   └── setup.sql          # Database schema & sample data
├── index.php              # Application entry point
├── README.md              # Project documentation

```

## 🚀 Setup Instructions

### Prerequisites
- **PHP 8.1 or higher** with PDO MySQL extension
- **MySQL 8.0 or higher** database server
- **Web server** (Apache, Nginx, or PHP built-in server)
- **Git** (optional, for version control)

### Step 1: Download/Clone Project
```bash
# Option 1: Clone from repository
git clone https://github.com/soikot-shahriaar/inventory_system.git
cd inventory_system

# Option 2: Download ZIP file and extract
# Extract to your web server directory
```

### Step 2: Database Setup
1. **Create Database**:
```sql
CREATE DATABASE inventory_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. **Create Database User** (recommended):
```sql
CREATE USER 'inventory_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON inventory_management.* TO 'inventory_user'@'localhost';
FLUSH PRIVILEGES;
```

3. **Import Schema**:
```bash
mysql -u inventory_user -p inventory_management < sql/setup.sql
```

### Step 3: Configuration
1. **Update Database Settings** in `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'inventory_management');
define('DB_USER', 'inventory_user');
define('DB_PASS', 'your_secure_password');
```

2. **Configure Application Settings** in `config/config.php` (optional):
```php
define('SESSION_TIMEOUT', 3600); // Session timeout in seconds
define('PRODUCTS_PER_PAGE', 10); // Pagination settings
```

### Step 4: Web Server Configuration

#### For Apache/Nginx (Production):
1. Copy project files to web server document root
2. Set proper file permissions:
```bash
chmod 755 -R inventory_system/
chown www-data:www-data -R inventory_system/
```
3. Access via: `http://localhost/inventory_system/` or `http://your-domain.com/inventory_system/`

#### For PHP Built-in Server (Development):
**Option 1: Run from parent directory (Recommended)**
```bash
# Navigate to parent directory of inventory_system
cd ..
php -S localhost:80 -t .
```
Access via: `http://localhost/inventory_system`

**Option 2: Run from project directory**
```bash
cd inventory_system
php -S localhost:80
```
Access via: `http://localhost/inventory_system` (Note: The application will auto-detect the base path)

### Step 5: Initial Setup
1. Access the application in your browser
2. You'll be redirected to the login page
3. Use default credentials or register a new account:
   - **Username**: `admin`
   - **Password**: `admin123`

## 📖 Usage Guide

### Getting Started
1. **Login** to the system using your credentials
2. **Dashboard Overview** - Review inventory statistics and quick actions
3. **Add Products** - Start by adding your first products to the system
4. **Configure Alerts** - Set minimum stock levels for automatic alerts

### Managing Products

#### Adding New Products
1. Navigate to **"Add Product"** from dashboard or navigation
2. Fill required fields:
   - **Product Name** (required)
   - **Quantity** (required)
   - **Price** (required)
3. Optional fields:
   - **SKU** - Stock Keeping Unit for unique identification
   - **Description** - Detailed product information
   - **Category** - Product classification
   - **Minimum Stock** - Alert threshold for low inventory

#### Viewing & Searching Products
1. Access **"Products"** page to view all inventory items
2. Use **search bar** to find specific products by name, description, or SKU
3. Apply **filters** by category or stock status
4. Navigate through pages using **pagination**

#### Editing Products
1. Click **edit button** (pencil icon) next to any product
2. Modify product details as needed
3. Click **"Update Product"** to save changes
4. Changes are reflected immediately in the system

#### Deleting Products
1. Click **delete button** (trash icon) next to any product
2. **Confirm deletion** in the popup modal
3. Product is permanently removed from inventory

### User Profile Management
1. Click **user dropdown** in navigation
2. Select **"Profile"** to access profile settings
3. Update **personal information** (name, email)
4. **Change password** (requires current password verification)

### Dashboard Features
- **Statistics Cards** - Real-time overview of inventory metrics
- **Quick Actions** - Direct access to common tasks
- **Status Indicators** - Visual alerts for low stock and out-of-stock items
- **Navigation Menu** - Easy access to all system features

## 🎯 Intended Use

### Target Users
- **Small to Medium Businesses** - Managing inventory for retail, e-commerce, or service businesses
- **Warehouse Managers** - Tracking stock levels and managing product catalogs
- **Small Retail Stores** - Point-of-sale inventory management
- **E-commerce Businesses** - Online store inventory control
- **Service Companies** - Managing equipment and supply inventories

### Use Cases
- **Retail Inventory Management** - Track products, monitor stock levels, and manage pricing
- **Warehouse Operations** - Organize products by categories and locations
- **E-commerce Backend** - Manage product catalogs and stock availability
- **Service Business** - Track equipment, tools, and supplies
- **Educational Institutions** - Manage library books, laboratory equipment, or supplies

### Limitations
- **Single Location** - Designed for single-location businesses
- **Basic Reporting** - Limited to basic inventory statistics
- **No Barcode Support** - Manual product entry required
- **No Multi-currency** - Single currency support only
- **No Advanced Analytics** - Basic reporting features only

### Scaling Considerations
- **Database Optimization** - May require indexing for large product catalogs
- **Performance Tuning** - Consider caching for high-traffic applications
- **Security Enhancements** - Additional security measures for enterprise use
- **Feature Extensions** - May need custom development for specific requirements

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).
