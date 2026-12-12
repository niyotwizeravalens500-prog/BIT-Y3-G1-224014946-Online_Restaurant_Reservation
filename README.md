# Restaurantly

Restaurantly is a restaurant reservation website built with HTML5, CSS3, JavaScript, PHP, MySQL, and PDO.

Customers can browse restaurants and menu items, register, log in, and reserve tables. Staff can manage users, restaurants, tables, reservations, and menu items from a protected dashboard.

## Features

### Public

- Responsive homepage
- About and Contact pages
- Restaurant list
- Categorized menu
- Live menu search
- Restaurant and food photography

### Customer

- Account registration and login
- Customer reservation creation
- Own reservation history
- Reservation editing and cancellation
- Browser-saved booking preferences

### Staff

- Staff dashboard and reports
- User CRUD
- Restaurant CRUD
- Table CRUD
- Reservation status and deletion
- Menu item CRUD

## Technology

- HTML5
- CSS3
- Vanilla JavaScript
- PHP
- MySQL
- PDO
- XAMPP
- Front-controller routing


## Requirements

- XAMPP
- Apache
- MySQL
- PHP 8.1 or newer
- A modern browser

## Installation

### 1. Place the project

Copy or keep the project under:

```text
C:\xampp\htdocs\ASSIGNMENT\sunday\restaurant-reservation
```

Start Apache and MySQL from the XAMPP Control Panel.

### 2. Create the database

1. Open `http://localhost/phpmyadmin/`.
2. Create a database named `restaurant`.
3. Import [schema.sql](schema.sql).
4. Import [seed.sql](seed.sql) into the same database.

`schema.sql` creates the tables and foreign-key relationships. It drops and recreates the project tables when rerun, so existing project data is removed.

### 3. Configure database access

Database settings are stored in [config/config.php](config/config.php):

```php
return [
    'host' => 'localhost',
    'name' => 'restaurant',
    'user' => 'root',
    'pass' => ''
];
```

Change the values if your local MySQL configuration differs.

### 4. Open the application

For the current XAMPP location, visit:


http://localhost/ASSIGNMENT/sunday/restaurant-reservation/public/

## Database

The database contains the following required entities:

| Table | Description |

| `users` | Usernames, emails, passwords, roles and creation dates |
| `restaurants` | Restaurant names, locations and phone numbers |
| `tables` | Restaurant table numbers, capacities and availability |
| `reservations` | Customer, restaurant table, date, party size and status |

`menu_items` is an additional table for staff menu management.

The schema uses primary keys, foreign keys, unique constraints, InnoDB, and prepared PDO queries.

## Routes

Routes are handled by [public/index.php](public/index.php) using the `page` query parameter.

| Route | Access | Purpose |
|---|---|---|
| `home` | Public | Homepage |
| `about` | Public | About the restaurant |
| `menu` | Public | Menu and live search |
| `our_restaurants` | Public | Restaurant list |
| `contact` | Public | Contact information |
| `register` | Guest | Create an account |
| `login` | Guest | Sign in |
| `logout` | Signed-in user | End the session |
| `reserve` | Customer or staff | Create or edit a reservation |
| `reservations` | Customer or staff | View bookings |
| `dashboard` | Staff | Statistics and reports |
| `users` | Staff | Manage users |
| `restaurants` | Staff | Manage restaurants |
| `tables` | Staff | Manage restaurant tables |
| `menu_items` | Staff | Manage menu items |

## JSON API

The API is available from [public/api.php](public/api.php).

| Request | Purpose |
|---|---|
| `GET api.php?action=search&q=...` | Search available menu items |
| `GET api.php?action=availability&restaurant_id=...&date=...&time=...&size=...` | Check available tables |
| `POST api.php?action=status` | Change a reservation status |

Menu search is debounced for 300 milliseconds. Availability and status responses use JSON and appropriate HTTP status codes.

## Reservation Rules

- Reservations must be at least 30 minutes in the future.
- Reservations are accepted between 07:00 and 23:59.
- Party size must be from 1 to 20 guests.
- The selected table must have enough seats.
- Pending or confirmed bookings block overlapping reservations on the same table.
- Booking changes use a transaction and database row locking.
- Customers can edit or cancel only their own reservations.

## Security

- Passwords use `password_hash()` and `password_verify()`.
- Database statements use PDO prepared statements.
- Output is escaped before rendering.
- POST forms use CSRF tokens.
- JSON status updates verify a CSRF header.
- Staff routes verify the user's role on the server.
- Login regenerates the PHP session ID.
- Session cookies use HttpOnly, SameSite, strict-mode, and HTTPS-where-available settings.

## Testing

Run the project locally and follow [TEST_PLAN.md].

The test plan includes:

- Homepage and menu testing
- Registration and login
- Menu search and category filters
- Customer reservations
- Past date and invalid party-size rejection
- Double-booking prevention
- Customer and staff access control
- Restaurant, table, user, reservation, and menu CRUD
- CSRF and JSON API validation
- Staff dashboard reports




