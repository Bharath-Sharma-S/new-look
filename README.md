# ShowPulse - Movie Ticket Booking System

ShowPulse is a complete full-stack movie ticket booking demo built with HTML, CSS, JavaScript, PHP, and MySQL. It includes a modern responsive customer site, dark/light mode, simulated payments, visual seat selection, downloadable PDF receipts, QR codes, reviews, favorites, and a glassmorphism admin analytics dashboard.

## Tech Stack

- Frontend: HTML5, CSS3, JavaScript
- Backend: PHP with PDO prepared statements
- Database: MySQL
- UI libraries: Font Awesome, Chart.js, QRCode.js, jsPDF
- Local stack: XAMPP or Laragon

## Folder Structure

```text
assets/       CSS, JS, placeholder images
admin/        Admin login, dashboard, CRUD, reports
api/          AJAX and action endpoints
config/       Database connection
database/     MySQL schema and dummy data
includes/     Reusable PHP components and helpers
uploads/      Poster and banner uploads
php/          Reserved for extra PHP modules
```

## Setup

1. Copy this project folder into your web root:
   - XAMPP: `htdocs/movie-ticket-booking`
   - Laragon: `www/movie-ticket-booking`
2. Start Apache and MySQL.
3. Open phpMyAdmin and import:
   `database/movie_ticket_booking.sql`
4. If needed, update database credentials in:
   `config/database.php`
5. Visit:
   `http://localhost/movie-ticket-booking`

## Demo Credentials

Admin panel:

- URL: `http://localhost/movie-ticket-booking/admin/login.php`
- Email: `admin@showpulse.test`
- Password: `password`

User account:

- Email: `user@showpulse.test`
- Password: `password`

## Included Features

- User registration, login, logout, forgot password demo, session authentication
- User profile editing with photo upload, booking history, cancellation, favorites, notifications table
- Browse movies, live search, genre and language filters
- Movie details, cast, description, duration, rating, trailer links
- Visual seat selection and theater/showtime selection
- Simulated payment with fake transaction ID
- Booking confirmation receipt with QR code and PDF download
- Movie reviews and ratings
- Admin login and secure dashboard
- Admin profile editing with photo upload
- Manage users with ban/unban
- Manage movies with poster/banner uploads
- Manage theaters and showtimes
- View bookings and payment receipts
- Revenue, booking, popularity, occupancy, and peak-time charts
- Activity logs and reports
- CSV export for Excel and browser print export for PDF
- Responsive tables, modern cards, smooth UI, dark/light mode

## Notes

This is a portfolio-ready educational project. It intentionally does not integrate a real payment gateway. For production, add CSRF tokens, stronger upload validation, email delivery, role permissions, server-side PDF generation, and deployment hardening.
