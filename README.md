# LifeFlow Blood Bank Website

A professional blood bank service website built with PHP, MySQL, HTML, CSS, and JavaScript. The website allows donor management, appointment scheduling, blood requests, and provides educational resources about blood donation.

## Features

- **Responsive Design**: Adapts to different screen sizes (mobile, tablet, desktop)
- **Donor Management**: Schedule blood donation appointments
- **Blood Request System**: Request blood for medical needs
- **Blood Inventory**: Real-time blood type availability status
- **Events & Campaigns**: Information about upcoming blood drives
- **Educational Resources**: Blog posts and FAQs about blood donation
- **Testimonials**: Success stories from donors and recipients
- **Admin Dashboard**: Manage appointments, blood requests, inventory, and more

## Installation & Setup

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Setup Instructions

1. **Clone the repository**

```bash
git clone https://github.com/yourusername/lifeflow-bloodbank.git
cd lifeflow-bloodbank
```

2. **Import the database**

Use phpMyAdmin or MySQL command-line tool to import the database structure:

```bash
mysql -u username -p database_name < bloodbank.sql
```

3. **Configure database connection**

Edit the `includes/db_connect.php` file to set your database connection parameters:

```php
$host = "localhost";     // Your database host
$username = "root";      // Your database username
$password = "";          // Your database password
$dbname = "bloodbank";   // Your database name
```

4. **Configure site settings**

Edit the `includes/config.php` file to set your website URL and other settings:

```php
define('SITE_NAME', 'LifeFlow Blood Bank');
define('SITE_URL', 'http://localhost/php_website'); // Change to your domain
```

5. **Set up the web server**

If using Apache, ensure the document root points to the project directory. If using Nginx, configure the server block to point to the project directory.

6. **Admin access**

Access the admin panel at `/admin/login.php` with the following credentials:
- Username: admin
- Password: admin123

**Note:** For security, change the admin credentials in `admin/login.php` after installation.

## File Structure

```
php_website/
├── admin/                  # Admin panel files
│   ├── appointments.php    # Manage appointments
│   ├── blood-inventory.php # Manage blood inventory
│   ├── dashboard.php       # Admin dashboard
│   ├── login.php           # Admin login
│   └── logout.php          # Admin logout
├── css/                    # CSS files
│   └── styles.css          # Main stylesheet
├── images/                 # Image assets
├── includes/               # PHP includes
│   ├── db_connect.php      # Database connection
│   ├── config.php          # Configuration settings
│   ├── header.php          # Common header
│   └── footer.php          # Common footer
├── js/                     # JavaScript files
│   └── script.js           # Main JavaScript
├── blog.php                # Blog detail page
├── index.php               # Homepage
├── bloodbank.sql           # Database structure and sample data
└── README.md               # This file
```

## Customization

- **Theme Colors**: Edit the CSS variables at the top of `css/styles.css`
- **Content**: Update content in the PHP files as needed
- **Images**: Replace images in the `images` directory

## Security Considerations

- The current admin login uses hardcoded credentials for demonstration. For production, implement proper user authentication and password hashing.
- Sanitize user inputs using the `clean_input()` function provided in `includes/config.php`.
- Implement CSRF protection for forms in a production environment.
- Use HTTPS in production environments.

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Acknowledgments

- Icons by [Font Awesome](https://fontawesome.com/)
- Fonts by [Google Fonts](https://fonts.google.com/)
- Sample images from [Pixabay](https://pixabay.com/) and [Unsplash](https://unsplash.com/)