# Travel Agency Project

## Overview
The Travel Agency Project is a web application designed to facilitate travel package bookings, user reviews, and administrative management of travel services. It provides a user-friendly interface for customers to browse and book travel packages, as well as an admin dashboard for managing bookings, packages, users, and reports.

## Features
- User registration, login, and profile management
- Browse and view detailed travel packages
- Book travel packages with real-time validation
- Submit and view user reviews for packages
- Admin dashboard with:
  - Package management (add, edit, delete)
  - Booking management and order details
  - User management and reports
  - Notifications and messaging system
  - Payment handling and reports
- Email notifications using PHPMailer
- Responsive design with modern UI enhancements

## Technologies Used
- PHP for backend logic
- MySQL for database management
- HTML, CSS, JavaScript for frontend
- PHPMailer for email notifications
- XAMPP or similar local server environment for development

## Project Structure
- `admin/` - Admin panel pages, scripts, and assets
- `pages/` - User-facing pages such as package listings, booking, reviews, contact
- `includes/` - Common header, footer, and sidebar includes
- `config/` - Configuration files including database and mailer setup
- `uploads/` - Uploaded images and media assets
- `SQL File/` - Database schema and initial data SQL files
- Root PHP files for authentication and main entry points

## Setup Instructions
1. Install XAMPP or any PHP and MySQL compatible server environment.
2. Import the database schema from `SQL File/travel_agency (3).sql` into your MySQL server.
3. Configure database connection settings in `config/dbconfig.php`.
4. Place the project files in your server's root directory (e.g., `htdocs` for XAMPP).
5. Start Apache and MySQL services.
6. Access the application via `http://localhost/Travel_Agency_Project/` in your browser.
7. Use the admin panel to manage packages, bookings, and users.

## Usage
- Users can sign up, browse packages, make bookings, and leave reviews.
- Admins can log in to the admin panel to manage all aspects of the travel agency operations.
- Notifications and reports help track bookings and user activities.

## Contribution
Contributions are welcome. Please fork the repository and submit pull requests for improvements or bug fixes.

## License
This project is for educational and demonstration purposes.

## Contact
For questions or support, please contact the project maintainer.
