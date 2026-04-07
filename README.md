# iKarRental – PHP Car Rental Website

A PHP-based car rental web application where guests can browse available cars, registered users can book them for specific dates, and administrators can manage cars and bookings.

This project was developed as part of a **Web Programming course assignment** using **vanilla PHP**, **sessions**, and **JSON-based data storage**, without frameworks.

## Overview

The application simulates a basic car rental platform.

It supports three main user flows:

- **Guest users** can browse cars and view car details
- **Registered users** can create accounts, log in, and book cars
- **Administrators** can manage the car fleet and view or delete bookings

## Main Features

### Car browsing
- homepage listing of all available cars
- filtering by:
  - transmission type
  - number of passengers
  - daily price
- car cards show:
  - brand
  - model
  - image
  - type / transmission
  - passenger count
  - daily price

### Car details
- detailed page for each car
- displays full car information
- logged-in users can book a car for a selected date range

### Authentication
- user registration with validation
- user login with validation
- logout available from all pages
- hashed password storage

### Booking system
- logged-in users can reserve cars
- successful booking stores reservation data
- booking success/failure pages provide feedback
- total price is calculated from booking duration and daily price

### Profile page
- users can see their previous bookings
- logout is available directly from the profile page

### Admin features
- admin login support
- view all bookings
- add new cars
- edit existing cars
- delete cars
- delete bookings when necessary

## Technologies Used

- PHP
- HTML
- CSS
- JavaScript
- Sessions
- JSON file storage

## Project Structure

```
car-rental-booking-php/
├── addcar.php
├── admin_profile.php
├── bookings.json
├── booking_failure.php
├── booking_success.php
├── book_car.php
├── cars.json
├── car_detail.php
├── delete_car.php
├── edit_car.php
├── login.php
├── logout.php
├── menu.php
├── menu.js
├── process_add_car.php
├── process_booking.php
├── process_login.php
├── process_register.php
├── profile.php
├── profile_of_admin.php
├── register.php
├── storage.php
├── users.json
├── default.png
├── .gitignore
├── screenshots/
└── README.md
```

## Pages

### `menu.php`

Homepage listing all available cars with filtering options.

### `car_detail.php`

Detailed page for a selected car.

### `book_car.php`

Booking form for logged-in users.

### `booking_success.php`

Displays successful booking details and total price.

### `booking_failure.php`

Displays booking failure feedback.

### `login.php`

Login page for users.

### `register.php`

Registration page.

### `profile.php`

User profile page with reservation history.

### `profile_of_admin.php` / `admin_profile.php`

Admin pages for bookings and car management.

### `addcar.php`

Page for adding new cars.

### `edit_car.php`

Page for editing existing cars.

## Data Model

### Car

Each car contains fields such as:

* id
* brand
* model
* year
* transmission
* fuel type
* passengers
* daily price
* image

### User

Each user contains:

* full name
* email
* password hash
* admin status

### Booking

Each booking contains:

* start date
* end date
* user email
* car id

## Validation

### Registration

* required fields must not be empty
* email must be valid
* password must be strong enough

### Booking

* user must be logged in
* car must be available for the selected date range

### Car management

* admin input is validated before saving

## Implemented Assignment Features

Implemented:

* listing page with car data
* car details page
* filters for car attributes
* registration and login
* logout
* booking flow with success/failure feedback
* user profile with previous bookings
* admin booking overview
* add/edit/delete car functionality

Not fully implemented:

* date-range availability filter on homepage
* polished mobile-friendly design
* AJAX-based booking modal
* calendar-based available-date selection

## How to Run

Run the project in a local PHP environment such as:

* XAMPP
* Laragon
* PHP built-in server

Example:

```
php -S localhost:8000
```

Then open:

```
http://localhost:8000/menu.php
```

## Screenshots

Create a `screenshots/` folder and add images such as:

```
screenshots/
├── homepage.png
├── car-detail.png
├── login.png
├── register.png
├── booking-success.png
├── user-profile.png
└── admin-profile.png
```

Then display them in the README like this:


## Screenshots

### Homepage
![Homepage](screenshots/homepage.png)

### Car Detail
![Car Detail](screenshots/car-detail.png)

### Booking Success
![Booking Success](screenshots/booking-success.png)

### User Profile
![User Profile](screenshots/user-profile.png)

### Admin Page
![Admin Page](screenshots/admin-profile.png)


## Notes

* built without PHP frameworks
* uses JSON files instead of a database
* authentication is session-based
* intended as a university web programming assignment

## Author

**Hasanli Jafar**
Computer Science Student
Eötvös Loránd University (ELTE)