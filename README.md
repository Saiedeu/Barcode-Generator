# Barcode Generator

A powerful and user-friendly web application for generating various barcode formats with customization options. This application allows users to create, customize, and download barcodes in multiple formats including CODE128, EAN13, EAN8, UPC, ISBN, CODE39, ITF14, MSI, pharmacode, and codabar.

## Features

- **Multiple Barcode Formats**: Supports various barcode formats including:
  - 1D Barcodes: CODE128, CODE39, EAN-13, EAN-8, UPC, ITF-14, MSI, Pharmacode, Codabar
  - Special Formats: ISBN (converted to EAN-13 internally)
- **Customization Options**:
  - Adjustable barcode size and color
  - Text display options (show/hide text, font size)
  - Background color customization
  - Margin and padding controls
- **User-Friendly Interface**:
  - Intuitive form for barcode generation
  - Real-time preview
  - Responsive design for all devices
- **Admin Dashboard**:
  - User authentication and access control
  - Barcode generation statistics and analytics
  - File management system
  - System settings management

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser with JavaScript enabled

## Installation

1. **Clone the repository**:
   ```bash
   git clone [repository-url]
   cd barcode-generator
   ```

2. **Import the database**:
   - Create a new MySQL database
   - Import the `QRCG-DB.sql` file into your database

3. **Configure the application**:
   - Copy `includes/config.sample.php` to `includes/config.php`
   - Update the database connection details in `includes/config.php`
   - Configure your site URL and other settings

4. **Set up the web server**:
   - Point your web server to the project root directory
   - Make sure the `uploads/` directory is writable
   - Configure URL rewriting if needed (see `.htaccess`)

5. **Access the application**:
   - Visit your configured URL in a web browser
   - Default admin credentials (change after first login):
     - Username: admin
     - Password: admin123

## Usage

### Generating Barcodes
1. Select the barcode type from the dropdown
2. Enter the content to encode
3. Customize the appearance (optional)
4. Click "Generate Barcode"
5. Download or save the generated barcode

### Admin Panel
Access the admin panel at `/admin`
- **Dashboard**: View statistics and recent activity
- **Analytics**: Detailed reports on barcode generation
- **File Manager**: Manage generated barcodes and uploads
- **Settings**: Configure application settings

## Supported Barcode Formats

| Format     | Description                          | Example Input          |
|------------|--------------------------------------|------------------------|
| CODE128    | General purpose barcode              | ABC123                 |
| EAN-13     | 13-digit product barcode             | 5901234123457          |
| EAN-8      | 8-digit product barcode              | 96385074               |
| UPC        | 12-digit product barcode             | 123456789012           |
| ISBN       | International Standard Book Number   | 978-3-16-148410-0      |
| CODE39     | Alphanumeric barcode                 | CODE39                 |
| ITF-14     | 14-digit shipping barcode            | 12345678901231         |
| MSI        | Retail inventory control              | 123456                 |
| Pharmacode | Pharmaceutical packaging             | 1234                   |
| Codabar    | Libraries and blood banks             | A123456789A            |

## Security

- Password hashing using PHP's `password_hash()`
- Protection against SQL injection using prepared statements
- CSRF protection for forms
- Session management with security measures
- Input validation and sanitization

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support, please open an issue in the GitHub repository or contact the development team.

## Acknowledgments

- [JsBarcode](https://github.com/lindell/JsBarcode) - JavaScript barcode generator
- [Font Awesome](https://fontawesome.com/) - Icons
- [Tailwind CSS](https://tailwindcss.com/) - Utility-first CSS framework
