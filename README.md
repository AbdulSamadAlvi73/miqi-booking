<div align="center">

<img src=".github/logo.svg" alt="MIQI Booking logo" width="120" height="120" />

# MIQI Booking

**Book a tutoring session in a few steps, from picking a time to the calendar invite.**

![Laravel](https://img.shields.io/badge/Laravel_12-ff2d20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777bb4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479a1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952b3?style=flat-square&logo=bootstrap&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-366488?style=flat-square&logo=php&logoColor=white)

</div>

## About

A working booking prototype for MIQI Huiswerkbegeleiding, a homework tutoring service. A parent picks a service, school level, subject and time slot, checks the price, pays through a test checkout and gets a confirmation with calendar links.

## Features

- **Step by step booking.** Service, school level, year, subject, then a free date and time slot.
- **Review and pay.** A clear price overview followed by a simulated test payment.
- **Calendar ready.** Add the session to Google Calendar or download an `.ics` file for Apple Calendar.
- **No double bookings.** A database transaction with row locking, plus a unique rule on every slot.
- **Admin overview.** All bookings on one page at `/admin/bookings`.
- **Tested.** Feature tests cover the booking flow and the double booking guard.

Payment and the confirmation email are simulated, and all demo data is made up, so no keys or accounts are needed to run it.

## Getting started

You need PHP 8.2 or newer, Composer, Node.js and MySQL.

```bash
git clone https://github.com/AbdulSamadAlvi73/miqi-booking.git
cd miqi-booking
composer install
npm install
cp .env.example .env          # then set your MySQL details in .env
php artisan key:generate
php artisan migrate --seed    # create the tables and load the demo data
npm run build
php artisan serve
```

Open [127.0.0.1:8000](http://127.0.0.1:8000) to make a booking.

Run the tests with `php artisan test`.

---

<div align="center">

Built by [Abdul Samad Alvi](https://github.com/AbdulSamadAlvi73), founder of [Cybrix](https://cybrixpk.com)

[GitHub](https://github.com/AbdulSamadAlvi73) · [LinkedIn](https://www.linkedin.com/in/abdulsamadalvi/)

</div>
