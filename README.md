# Smart Energy Tracker

A modern web application for tracking, monitoring, and optimizing your energy consumption with real-time analytics.

## Overview

Smart Energy Tracker is a PHP-based web application that empowers users to log, monitor, and analyze their energy usage. The platform provides user authentication, interactive dashboards, detailed reports, and personalized energy-saving tips.

## Features

- **User Authentication**: Secure registration and login system
- **Dashboard**: Real-time energy consumption overview with interactive charts
- **Data Entry**: Simple form to log energy usage by appliance
- **Analytics**: View usage patterns with line and bar charts
- **Reports**: Comprehensive monthly and appliance-based reports
- **Energy Tips**: Personalized energy-saving recommendations
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile
- **Session Management**: Secure session handling with logout functionality

## Requirements

- **PHP**: 7.0 or higher
- **Browser**: Modern web browser (Chrome, Firefox, Safari, Edge)
- **No Database Setup Required**: Uses built-in JSON file storage

## Quick Start

### Using PHP Built-in Server (Easiest)

1. Navigate to the project directory:
   ```bash
   cd energy-tracker
   ```

2. Start the PHP development server:
   ```bash
   php -S localhost:8000
   ```

3. Open your browser and go to:
   ```
   http://localhost:8000
   ```

### Using XAMPP

1. Copy the `energy-tracker` folder to `C:\xampp\htdocs\`
2. Start Apache from XAMPP Control Panel
3. Navigate to `http://localhost/energy-tracker/`

## Usage Guide

### First Time Setup
1. The app automatically initializes the data storage on first run
2. No manual database setup required

### User Registration
1. Click "Get Started" on the homepage
2. Enter your name, email, and password
3. Click "Register" to create your account

### Adding Energy Data
1. Login to your account
2. Navigate to "Add Data" from the sidebar
3. Select an appliance, enter energy consumption, and optional notes
4. Click "Add Entry"

### Viewing Dashboard
1. Access the Dashboard to see your energy consumption summary
2. View weekly consumption charts
3. See energy usage breakdown by appliance

### Generating Reports
1. Go to the Reports section
2. View monthly consumption trends
3. Analyze energy usage by appliance with pie charts

### Energy Tips
1. Visit the Energy Tips page for personalized recommendations
2. Get tips on reducing consumption
3. Learn about efficient appliance usage

## Project Structure

```
energy-tracker/
<<<<<<< HEAD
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
=======
├── index.php              # Homepage
├── login.php              # Login page
├── register.php           # Registration page
├── dashboard.php          # Energy consumption dashboard
├── add_data.php           # Energy data entry form
├── reports.php            # Analytics and reports
├── tips.php               # Energy-saving tips
├── logout.php             # Logout handler
├── auth.php               # Authentication checks
├── db.php                 # Database/Storage handler
├── assets/
│   ├── style.css          # Complete styling with CSS variables
│   └── script.js          # All JavaScript functionality
├── data/                  # JSON data storage (auto-created)
│   ├── users.json         # User accounts
│   └── energy_usage.json  # Energy consumption records
├── image/                 # Images and icons
>>>>>>> 1047300b1abf56a99a1388ea71862a63888205e9
└── README.md              # This file
```

## Data Storage

The application uses JSON files for data persistence. Data is stored in the `data/` directory:

- **users.json**: User account information and credentials
- **energy_usage.json**: Energy consumption records

No external database installation is required - the system creates and manages these files automatically.

### Data Structure

**Users:**
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "password": "hashed_password",
  "created_at": "2026-05-10 12:00:00"
}
```

**Energy Usage:**
```json
{
  "id": 1,
  "user_id": 1,
  "date": "2026-05-10",
  "appliance": "Air Conditioner",
  "energy": 5.5,
  "duration": "8 hours",
  "notes": "Summer cooling",
  "created_at": "2026-05-10 12:30:00"
}
```

## Security

- Password hashing using PHP's `password_hash()` function
- Session-based authentication with secure cookies
- Input validation and sanitization
- Protected admin and user areas
- Secure logout with session destruction

## Design System

The application uses a modern design system with:

- **Color Scheme**: Green (#4CAF50) for primary actions, Blue (#2196F3) for secondary
- **Typography**: System fonts for optimal performance
- **Layout**: Flexible sidebar navigation on desktop, hamburger menu on mobile
- **Spacing**: Consistent 8px base unit spacing
- **Responsiveness**: Mobile-first approach with breakpoints at 480px, 768px, 1024px, 1440px

## JavaScript Features

All JavaScript is consolidated in `assets/script.js` and includes:

- Mobile menu and sidebar toggle functionality
- Interactive Chart.js visualizations
- Responsive navigation handling
- Event delegation for dynamic elements

## Charts & Visualization

The dashboard uses [Chart.js](https://www.chartjs.org/) for:

- **Weekly Line Charts**: Track 7-day energy trends
- **Monthly Bar Charts**: Compare monthly consumption
- **Appliance Doughnut Charts**: See energy distribution by device
- **Responsive Design**: Charts adapt to screen size

## Browser Support

- ✅ Chrome (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)
- ⚠️ Internet Explorer (not supported)

## Troubleshooting

### Page Not Loading
- Verify PHP is installed: `php --version`
- Check that the server is running: `php -S localhost:8000`
- Clear browser cache (Ctrl+Shift+Delete)
- Try a different browser

### Login Issues
- Clear browser cookies
- Check that `data/users.json` exists
- Verify your email and password are correct
- Create a new account if password is forgotten

### Data Not Saving
- Verify `data/` directory is writable
- Check that JSON files exist in the data directory
- Ensure you're logged in before adding data

### Charts Not Showing
- Verify JavaScript is enabled in your browser
- Check browser console for JavaScript errors (F12)
- Ensure Chart.js library is loaded from CDN

## Performance

- Lightweight JSON-based storage (perfect for small to medium datasets)
- No database server overhead
- Fast file I/O operations
- Optimized CSS with CSS variables
- Minimal external dependencies (only Chart.js)

## Future Enhancements

- [ ] Export reports to PDF
- [ ] Email daily/weekly summaries
- [ ] Mobile app version
- [ ] Advanced analytics with ML predictions
- [ ] Dark mode
- [ ] Multi-language support
- [ ] Data backup and restore
- [ ] Cloud synchronization

## Contributing

Feel free to modify and improve the application. Some areas for improvement:

- Add email notifications
- Implement data validation
- Create admin dashboard
- Add budget tracking
- Integrate weather data for correlation

## License

Free to use and modify.

## Support

For issues or questions:
1. Check the troubleshooting section above
2. Review the code comments in each PHP file
3. Check browser console (F12) for JavaScript errors

## Credits

- **Built with**: PHP, HTML, CSS, JavaScript
- **Charts**: Chart.js library
- **Design**: Custom design system with CSS variables
- **Icons**: SVG icons throughout the application

---

**Last Updated**: May 10, 2026  
**Version**: 1.0  
**Status**: Production Ready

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
