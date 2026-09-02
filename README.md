# MIQI Huiswerkbegeleiding - Booking Prototype

A small working booking prototype for MIQI Huiswerkbegeleiding, built as part of the Senior Full-Stack Developer assessment.

## Overview

The prototype demonstrates the complete tutoring booking flow:

1. Select a tutoring service
2. Select school level, year and subject
3. Select an available date and time slot
4. Enter parent and student details
5. Review booking and price
6. Complete a simulated test payment
7. View booking confirmation
8. Simulate a confirmation email
9. Add the booking to Google Calendar
10. Download an Apple Calendar-compatible `.ics` file
11. Prevent duplicate bookings
12. View bookings through a simple administrator page

## Technology Stack

- Laravel 12
- PHP 8.2+
- MySQL
- Blade
- Bootstrap
- JavaScript
- Eloquent ORM
- PHPUnit
- Git

## Architecture

The application follows a simple server-rendered Laravel architecture:


Browser
   |
   v
Laravel Blade UI
   |
   v
Controllers
   |
   v
Application Services
   |
   +---- BookingService
   |
   +---- PaymentService
   |
   +---- CalendarService
   |
   v
Eloquent Models
   |
   v
MySQL
Main responsibilities

Controllers

Handle HTTP requests
Validate incoming data
Coordinate application services
Return views or responses

BookingService

Creates bookings
Checks slot availability
Uses a database transaction
Prevents duplicate slot bookings

PaymentService

Simulates successful or failed payments
Stores payment status
Updates booking status

CalendarService

Generates a Google Calendar URL
Generates downloadable .ics calendar content

MySQL

Stores services, school levels, subjects, slots, bookings and payments
Booking Flow
Service Selection
       |
       v
School / Subject Selection
       |
       v
Date & Time Slot
       |
       v
Parent & Student Details
       |
       v
Booking Review
       |
       v
Simulated Payment
       |
       v
Booking Confirmation
       |
       +---- Simulated Email
       |
       +---- Google Calendar
       |
       +---- .ics Download
Setup Instructions
Requirements
PHP 8.2+
Composer
Node.js and npm
MySQL
Laravel 12 compatible environment
Installation

Clone the repository and enter the project directory:

git clone https://github.com/AbdulSamadAlvi73/miqi-booking.git
cd miqi-booking

Install PHP dependencies:

composer install

Install frontend dependencies:

npm install

Create the environment file:

cp .env.example .env

Generate the Laravel application key:

php artisan key:generate

Configure the MySQL database in .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=miqi_booking
DB_USERNAME=root
DB_PASSWORD=

Create the database and run migrations:

php artisan migrate

Seed the fictitious demo data:

php artisan db:seed

Build frontend assets:

npm run build

Start the development server:

php artisan serve

Open:

http://127.0.0.1:8000
Administrator View

The prototype includes a simple administrator booking overview:

/admin/bookings

Authentication and role-based access control are intentionally omitted because the assessment only requires a simple administrator view.

In a production system, this route would be protected using authentication and authorization.

Automated Tests

The project includes feature tests covering the main booking functionality.

Run:

php artisan test

Current test coverage includes:

Booking page loads successfully
Available slots are returned
Booking can be created
Duplicate bookings for the same slot are prevented

All current tests pass.

Data Validation

Booking input is validated server-side using Laravel validation rules.

Validated fields include:

Service
School level
Subject
Slot
Parent name
Parent email
Parent phone
Student name
Student year

The backend does not rely only on frontend validation.

Duplicate Booking Prevention

Each slot has a capacity of one in the prototype.

Duplicate booking prevention is implemented at multiple levels:

The booking service checks whether the slot is already booked.
The booking operation uses a database transaction with row locking.
The database contains a unique constraint on slot_id.
Automated tests verify duplicate booking prevention.

This approach helps prevent race-condition-related double bookings.

Simulated Integrations
Payment

Payment is simulated for the assessment.

The prototype records:

Payment amount
Payment status
Test transaction reference
Payment timestamp

No real payment provider is connected.

Email

The confirmation email is simulated.

The confirmation page displays the recipient email and simulated email status.

No external email provider is required.

Google Calendar

The prototype generates a Google Calendar event URL containing the booking information.

A production implementation could use the Google Calendar API if required.

Apple Calendar

The prototype generates a standard .ics calendar file containing the booking event.

The file can be imported into Apple Calendar and other calendar applications supporting the iCalendar format.

Security Considerations
Server-side validation is used for booking input.
Laravel CSRF protection is enabled for POST requests.
Database transactions are used for booking/payment operations.
Duplicate slot bookings are prevented.
No API keys or production secrets are required.
Only fictitious assessment data is used.
Limitations

This is an assessment prototype rather than a production booking platform.

Current limitations include:

Payment is simulated.
Email sending is simulated.
Google Calendar integration uses a generated event URL rather than OAuth/API integration.
No real Apple Calendar API integration is implemented; an .ics file is generated instead.
Administrator authentication is not implemented.
No customer account system is included.
Slot availability uses a simple one-booking-per-slot model.
No production email/payment/calendar credentials are required.
Next Steps for Production

If this prototype were developed into a production system, the next steps would include:

Add authentication and role-based authorization.
Integrate a real payment provider.
Add transactional email delivery.
Add Google Calendar OAuth/API integration if required.
Add tutor availability and scheduling management.
Add booking cancellation and rescheduling.
Add timezone-aware scheduling.
Add stronger concurrency and availability handling for larger scale.
Add audit logs and monitoring.
Add CI/CD with automated tests.
Add production deployment and environment configuration.
Add comprehensive unit, feature and integration test coverage.
AI Usage Statement

ChatGPT was used for assistance with project structure and testing.

Assessment Notes

This project intentionally uses fictitious data and simulated external services in accordance with the assessment requirements.

No production API keys, payment credentials or private secrets are required.