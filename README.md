# Motor Rental System

A web-based motor rental platform developed for Camiguin Island that connects tourists with local motor rental business owners. The system provides an easy and convenient way for customers to browse, compare, and book motorcycles online while enabling business owners to manage their rental services through a centralized platform.

---

# Project Description

The Motor Rental System is designed to modernize motorcycle rental services in Camiguin by providing a digital marketplace where tourists can easily find available motorcycles and business owners can promote and manage their rental operations.

The platform reduces the need for walk-in inquiries by allowing customers to search for rental providers, compare available motorcycles, review rental details, and submit booking requests online.

Business owners benefit from an online presence where they can manage their motorcycle listings, monitor bookings, and communicate with customers efficiently.

---

#  Features

## Tourist / Customer

* User Registration and Login
* Browse Available Motorcycles
* Search and Filter Rental Listings
* View Motorcycle Details
* Compare Rental Options
* Submit Booking Requests
* View Booking History
* Manage User Profile

---

## Business Owner

* Business Owner Registration and Login
* Manage Business Profile
* Add Motorcycle Listings
* Upload Motorcycle Images
* Set Rental Prices and Terms
* Update Motorcycle Availability
* Manage Customer Bookings
* View Rental Records

---

## Administrator

* Admin Dashboard
* Manage Users
* Manage Business Owners
* Manage Motorcycle Listings
* Monitor Bookings
* View Reports
* Manage System Records

---

# Technologies Used

## Frontend

* HTML5
* CSS3
* JavaScript
* Bootstrap

## Backend

* PHP
* CodeIgniter 4

## Database

* MySQL

## Development Tools

* Visual Studio Code
* XAMPP
* Composer

---

# Installation Guide

## 1. Clone the Repository

```bash
git clone https://github.com/kukuro-dev/motor-rental-system.git
```

## 2. Open the Project

Move the project into your local web server directory.

Example:

```text
C:\xampp\htdocs\motor-rental
```

---

## 3. Install Dependencies

Open the project folder and run:

```bash
composer install
```

---

## 4. Configure Environment

Duplicate:

```text
env
```

Rename it to:

```text
.env
```

Update your database configuration:

```text
database.default.hostname = localhost
database.default.database = motor-rental
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

---

## 5. Import Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a database:

```text
motor_rental_db
```

Import the SQL file included in the project.

---

## 6. Start the Development Server

Using XAMPP:

```text
http://localhost/motor-rental/public
```

Or using CodeIgniter:

```bash
php spark serve
```

Visit:

```text
http://localhost:8080
```

---

#  Project Structure

```text
motor-rental-system/

├── app/
├── public/
├── writable/
├── tests/
├── vendor/
├── .env
├── composer.json
├── spark
└── README.md
```

---

# Screenshots

Add screenshots of:

* Home Page
<img width="1877" height="917" alt="image" src="https://github.com/user-attachments/assets/16d80a72-fe35-4923-aa00-079825bdc6d4" />
* Motorcycle Listings
<img width="1882" height="900" alt="image" src="https://github.com/user-attachments/assets/9ce26672-17f6-47ce-b3fd-b58ccb689655" />
* Customer Dashboard
 <img width="1885" height="903" alt="image" src="https://github.com/user-attachments/assets/d625f80d-2936-414e-ab53-e7ca7da6df8c" />
* Booking Page
<img width="1893" height="906" alt="image" src="https://github.com/user-attachments/assets/72e509cc-b993-4183-aa5b-299e379f4799" />
* Login & Registration
<img width="1892" height="911" alt="image" src="https://github.com/user-attachments/assets/bf2f9fc7-001c-46cf-94e5-d76464f6ec95" />

---

#  Learning Outcomes

This project strengthened my skills in:

* Full-stack web development
* CodeIgniter 4 framework
* MVC architecture
* Database design
* Authentication and authorization
* CRUD operations
* Responsive web design
* Business-oriented system development

---

# Future Improvements

* Online payment integration
* Email notifications
* Google Maps integration
* GPS location tracking
* Mobile application
* Real-time booking notifications

---

# Author

**Aaron Casimir G. Aranas**

Bachelor of Science in Information Technology
Camiguin Polytechnic State College

GitHub: https://github.com/kukuro-dev
