# InternConnect - HOPn Training Internship Platform

A full-stack web application built with PHP for managing internship applications, payments, and administrative tasks.

## 🚀 Features

### Public Features
- **Modern Landing Page**: Responsive design with Bootstrap 5
- **Application Form**: Complete internship application with file upload
- **Payment Integration**: PayPal integration for secure payments
- **Success Confirmation**: User-friendly success page with next steps

### Admin Panel
- **Secure Login**: Password-protected admin access
- **Dashboard**: Overview of all applications with statistics
- **Application Management**: View, filter, search, and manage applications
- **Status Updates**: Mark applications as Pending, Reviewed, Paid, or Incomplete
- **CV Downloads**: Access uploaded CV files
- **Bulk Operations**: Delete applications and manage data

### Technical Features
- **Responsive Design**: Mobile-first approach with Bootstrap 5
- **Form Validation**: Client-side and server-side validation
- **File Upload**: Secure PDF upload with size and type validation
- **Database**: MySQL database with automatic table creation
- **Security**: Session management and input sanitization
- **AJAX**: Dynamic content loading for admin panel

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+ (No frameworks)
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **CSS Framework**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.0.0
- **Payment**: PayPal SDK (Sandbox/Test mode)
- **Hosting**: Compatible with free hosting platforms

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- SSL certificate (for production)
- PayPal Developer Account (for payment integration)

## 🚀 Installation

### 1. Download/Clone
```bash
git clone <repository-url>
cd hopntraining
```

### 2. Database Setup
1. Create a MySQL database named `internconnect`
2. Update database credentials in `config/database.php`:
```php
$host = 'your_host';
$dbname = 'internconnect';
$username = 'your_username';
$password = 'your_password';
```

### 3. File Permissions
```bash
chmod 755 uploads/cv/
chmod 644 config/database.php
```

### 4. PayPal Configuration
1. Get your PayPal Client ID from [PayPal Developer Dashboard](https://developer.paypal.com/)
2. Update the client ID in `payment.php`:
```javascript
<script src="https://www.paypal.com/sdk/js?client-id=YOUR_ACTUAL_CLIENT_ID&currency=EUR"></script>
```

### 5. Admin Access
Default admin credentials:
- **Username**: `admin`
- **Password**: `hopn2024`

**⚠️ Important**: Change these credentials in production!

## 📁 File Structure

```
hopntraining/
├── index.php                 # Landing page
├── apply.php                 # Application form
├── payment.php               # Payment page
├── success.php               # Success confirmation
├── admin/                    # Admin panel
│   ├── index.php            # Admin login
│   ├── dashboard.php        # Admin dashboard
│   ├── view_application.php # Application details
│   └── logout.php           # Admin logout
├── config/
│   └── database.php         # Database configuration
├── assets/
│   ├── css/
│   │   └── style.css        # Custom styles
│   ├── js/
│   │   └── main.js          # JavaScript functionality
│   └── images/              # Image assets
├── uploads/
│   └── cv/                  # CV file uploads
└── README.md                # This file
```

## 🌐 Deployment

### Free Hosting Platforms
This application is compatible with:
- **000webhost** (Recommended)
- **InfinityFree**
- **Byet.host**
- **AwardSpace**

### Deployment Steps
1. Upload all files to your hosting provider
2. Create MySQL database
3. Update database credentials in `config/database.php`
4. Configure PayPal settings
5. Test the application

### Production Considerations
- Use HTTPS/SSL
- Change default admin credentials
- Set up proper email configuration
- Configure PayPal for live payments
- Set appropriate file permissions
- Enable error logging

## 🔧 Configuration

### Database Tables
The application automatically creates the required table:
```sql
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    program_type ENUM('Tech', 'Non-Tech') NOT NULL,
    specialization VARCHAR(255) NOT NULL,
    duration ENUM('3 months', '6 months') NOT NULL,
    english_level VARCHAR(50) NOT NULL,
    cv_filename VARCHAR(255) NOT NULL,
    status ENUM('Pending', 'Reviewed', 'Paid', 'Incomplete') DEFAULT 'Pending',
    payment_date DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Environment Variables
For production, consider using environment variables for:
- Database credentials
- PayPal credentials
- Admin credentials
- Email settings

## 🧪 Testing

### Test Scenarios
1. **Application Submission**
   - Fill out the form with valid data
   - Upload a PDF file
   - Submit and verify database entry

2. **Payment Process**
   - Complete application form
   - Test PayPal integration (use sandbox)
   - Verify payment confirmation

3. **Admin Panel**
   - Login with admin credentials
   - View applications
   - Update application statuses
   - Download CV files

### Test Data
Use these test values:
- **Program Type**: Tech/Non-Tech
- **Duration**: 3 months (€499) / 6 months (€699)
- **English Level**: Beginner to Proficient

## 🔒 Security Features

- Input validation and sanitization
- File type and size validation
- Session management
- SQL injection prevention (PDO prepared statements)
- XSS protection
- CSRF protection (basic)

## 📱 Responsive Design

The application is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones
- All modern browsers

## 🚀 Performance Optimization

- Minified CSS and JavaScript
- Optimized images
- Database indexing
- Efficient queries
- Caching strategies

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials
   - Verify database exists
   - Check server connectivity

2. **File Upload Issues**
   - Verify upload directory permissions
   - Check file size limits in PHP configuration
   - Ensure PDF file type

3. **PayPal Integration**
   - Verify Client ID
   - Check network connectivity
   - Test with sandbox credentials

4. **Admin Access**
   - Clear browser cache
   - Check session configuration
   - Verify login credentials

### Error Logs
Check your hosting provider's error logs for detailed information.

## 📞 Support

For technical support or questions:
- Email: support@hopntraining.com
- Phone: +1 (555) 123-4567
- Documentation: Check this README first

## 📄 License

This project is developed for HOPn Training. All rights reserved.

## 🔄 Updates

### Version 1.0.0
- Initial release
- Complete application system
- Admin panel
- PayPal integration
- Responsive design

## 🤝 Contributing

This is a demonstration project for HOPn Training. For modifications:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📊 Analytics

The application includes:
- Application tracking
- Payment monitoring
- User engagement metrics
- Admin activity logs

---

**Built with ❤️ for HOPn Training**

*For deployment assistance or questions, refer to the hosting provider's documentation or contact support.* 