# Energy Tracker

A web-based application for tracking and managing energy consumption data.

## Overview

Energy Tracker is a PHP-based web application that allows users to log, monitor, and analyze their energy usage. The application includes user authentication, data visualization, and reporting features.

## Features

- **User Authentication**: Secure login and registration system
- **Dashboard**: View energy consumption overview
- **Data Entry**: Add and manage energy usage data
- **Reports**: Generate and view energy consumption reports
- **Session Management**: Secure user session handling

## Requirements

- PHP 7.0 or higher
- Apache Web Server
- SQLite database support
- Web browser (Chrome, Firefox, Safari, Edge)

## Installation

### Option 1: Using XAMPP (Recommended)

1. Download and install [XAMPP](https://www.apachefriends.org/)
2. Copy the `energy-tracker` folder to `C:\xampp\htdocs\`
3. Start Apache from XAMPP Control Panel
4. Open your browser and navigate to `http://localhost/energy-tracker/`

### Option 2: Manual Apache Setup

1. Copy the `energy-tracker` folder to your Apache `htdocs` directory
2. Start Apache service
3. Access the application via your web server

## Usage

1. **Register**: Create a new account on the registration page
2. **Login**: Sign in with your credentials
3. **Dashboard**: View your energy consumption summary
4. **Add Data**: Enter energy usage information
5. **Reports**: Generate and view detailed reports
6. **Logout**: Securely log out when finished

## File Structure

```
energy-tracker/
├── index.php              # Application entry point
├── login.php              # Login page
├── register.php           # Registration page
├── dashboard.php          # Main dashboard
├── add_data.php           # Data entry form
├── reports.php            # Energy reports and analytics
├── tips.php               # Energy saving tips
├── logout.php             # Logout handler
├── auth.php               # Authentication check
├── db.php                 # Database connection
├── database.sqlite        # SQLite database file
├── assets/
│   ├── style.css          # CSS styling
│   └── script.js          # JavaScript functionality
├── image/
│   └── (Screenshots)      # Application screenshots
└── README.md              # This file
```

## Database

The application uses SQLite for data storage. The database file (`database.sqlite`) is automatically created on first run.

### Database Tables

- **users**: Stores user account information
- **energy_data**: Stores energy consumption records

## Security Features

- Password hashing using PHP's password functions
- Session-based authentication
- SQL prepared statements to prevent injection attacks
- Secure logout functionality

## Troubleshooting

### Apache Not Starting
- Ensure port 80 is not in use by another application
- Check Windows firewall settings
- Verify Apache installation in XAMPP

### Database Issues
- Ensure SQLite support is enabled in PHP
- Check file permissions for the `database.sqlite` file
- Clear browser cache and cookies if experiencing login issues

### Page Not Loading
- Verify the application is in the correct Apache directory
- Check that Apache is running
- Ensure PHP is properly configured
- Clear browser cache

## Configuration

### Database Connection
Edit `db.php` to modify the database connection:
```php
$db = new PDO("sqlite:database.sqlite");
```

### Session Settings
Modify session timeout in individual files or `auth.php` as needed

## Development

To modify the application:

1. Edit files in the project directory
2. For styling changes, modify `assets/style.css`
3. For functionality changes, edit the relevant PHP files
4. Copy updated files to `C:\xampp\htdocs\energy-tracker\` to test

## Support

For issues or questions:
1. Check the Troubleshooting section
2. Verify all files are present in the directory
3. Ensure Apache and PHP are properly configured
4. Check browser console for JavaScript errors

## License

This project is provided as-is for personal use.

## Version

- **Current Version**: 1.0
- **Last Updated**: May 5, 2026
