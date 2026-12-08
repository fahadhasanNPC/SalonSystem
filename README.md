# Beauty Salon Booking System
 
A web app where customers discover beauty salons and book appointments online, and salon owners manage their business: services, staff, availability and bookings.
 
Rebuilt from an earlier Flask version, with a new clean design.
 
## Features
 
### Customers
- Browse and search salons by name or area, filter by service, sort by rating or price
- View a salon's photos, services, team, opening hours and reviews
- Book a service by choosing a date and an available time slot
- Optionally pay a small deposit to get a discount on the service
- Track upcoming and past appointments, cancel, or book the same service again
- Message the salon about an appointment
- Leave a rating and review after a completed appointment
- In-app notifications for confirmations, cancellations and messages
 
### Salon owners
- Dashboard with pending requests, confirmed appointments and monthly earnings
- Confirm, complete or cancel appointments
- Edit the salon profile: description, address, phone, hours, weekly day off, photos
- Manage services (name, description, price, duration)
- Manage team members with photos
- Open and remove time slots, with overlap protection
 
## Business rules
 
| Rule | Value |
|---|---|
| Deposit to lock a booking | 3% of the service price |
| Discount when the deposit is paid | 5% off the service price |
| Who can review a salon | Customers with a completed appointment there |
 

 
## Tech stack
 
- PHP 8.2+ with the Laravel framework
- Blade templates, plain CSS and a little vanilla JavaScript
- MySQL 

 
<!-- ### Demo accounts
 
All use the password `password`.
 
| Role | Email |
|---|---|
| Customer | `customer@example.com` |
| Salon owner | `owner1@example.com`, `owner2@example.com`, `owner3@example.com` | -->
 
<!-- ## Project structure
 
| Path | Contents |
|---|---|
| `app/Models` | Salon, Service, Employee, TimeSlot, Appointment, Review, Message, UserNotification, User |
| `app/Http/Controllers` | Public pages, booking, payment, reviews, messages; `Customer/` and `Owner/` dashboards |
| `app/Http/Middleware/EnsureRole.php` | Restricts pages to customers or salon owners |
| `database/migrations` | Database tables |
| `database/seeders/DemoSeeder.php` | Demo salons, services, staff and slots |
| `resources/views` | Pages and reusable components |
| `public/css`, `public/js` | Styling and booking-page script |
| `config/salon.php` | Deposit, discount, currency and payment methods | -->
 
## Roadmap
 
- Real payment gateway
- Email notifications
- Bulk creation of time slots for owners
- Automated tests
 

 ## Status
 The project is still under development, more featurs is to come.
