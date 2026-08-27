Appointment Booking — Device Repair Shop

A repair-shop appointment system built with plain PHP 8 (no framework), FastRoute, PDO/MariaDB and a Docker Compose stack. Clients book device repairs, technicians pick them up and update status, admins manage services, users, payments and analytics.

Built as a school project for Inholland University of Applied Sciences.

Stack
Layer	Choice
Language	PHP 8.3 (declare(strict_types=1))
Routing	nikic/fast-route
Database	MariaDB via PDO (prepared statements)
Views	Plain PHP templates
Web server	nginx + php-fpm
Tooling	Docker Compose, phpMyAdmin, Composer (PSR-4)
Architecture
app/
├── public/
│   ├── index.php          # front controller — all routes defined here
│   ├── assets/            # css + js
│   └── Views/             # PHP templates (Admin, Auth, Appointments, Payment, ...)
└── src/
    ├── Controllers/       # HTTP layer: auth guards, request parsing, render
    ├── Services/          # business rules (booking, auth, payment, uploads)
    ├── Repositories/      # data access (PDO queries, JSON payment store)
    ├── Interfaces/        # repository contracts, injected into services
    ├── Models/            # row shapes / helpers
    └── Database.php       # PDO singleton

Flow: index.php → Controller → Service → Repository (Interface) → MariaDB.

Services depend on interfaces, not concrete repositories, so storage can be swapped (payments use a JSON file store behind PaymentStorageInterface as proof of that).

Features

Client

Register / login / logout, profile edit, password change
Book an appointment: service, device type + model, issue description, date/time, optional device photo upload
Cancel and reschedule own appointments
Pay for an appointment (mock checkout) and download an invoice
Message thread per appointment with the assigned technician/admin
Public tracking link (/track/{token}) — no login required

Technician

Claim unassigned appointments
Move status through pending → approved → in_progress → ready → completed
View uploaded device photos (login + role required)

Admin

Approve / reject appointments, set status, assign work
Manage services (create, edit, activate/deactivate)
Manage users (create, edit, change role)
Analytics dashboard, CSV export of appointments
Payments overview with count and total revenue

API

GET /api/appointments → JSON, session-authenticated. Admins get all appointments, everyone else gets their own.
Running it

Requirements: Docker + Docker Compose.

bash
git clone https://github.com/WisestWhale/Appointment-Booking-.git
cd Appointment-Booking-
docker compose up -d --build

Composer dependencies install automatically on first php-container start (the Dockerfile runs composer install if vendor/ is missing).

Then import the schema:

Open phpMyAdmin at http://localhost:8081 (server mysql, user developer, password secret123)
Select the developmentdb database
Import → choose database.sql → Go

Or from the CLI:

bash
docker compose exec -T mysql mysql -udeveloper -psecret123 developmentdb < database.sql

App: http://localhost → redirects to /login.

Service	URL
App	http://localhost
phpMyAdmin	http://localhost:8081
MariaDB	localhost:3306
Demo accounts

Seeded by database.sql. Password for all three: 1234

Role	Email
Admin	hamzasultan610@gmail.com
Technician	ling@gmail.com
Client	johnsmith@gmail.com
Test payment card

Checkout is a simulation — no real payment provider is called. Accepted test numbers:

4242 4242 4242 4242
5555 5555 5555 4444
4000 0566 5566 5556

Anything else is declined. Card numbers are never stored; only the last 4 digits go into the payment record.

Database

Four tables: users, services, appointments, messages.

users.role — enum client | technician | admin
appointments.status — enum pending | approved | rejected | in_progress | ready | completed | cancelled
appointments.tracking_token — random token backing the public /track/{token} page
Passwords stored as password_hash() bcrypt hashes, never plaintext
Payments are not in MySQL — they're appended to a JSON file via JsonPaymentStorage
Security notes

Implemented:

All SQL goes through PDO prepared statements
Passwords hashed with password_hash() / verified with password_verify()
Role guards (requireLogin() / requireAdmin()) on every protected controller action
Uploads validated by real MIME type (not the client-supplied extension), capped at 5 MB, stored outside the web root with a generated filename, and served only to admins/technicians through a controller
Output escaped in views

Known gaps (documented deliberately, not hidden):

No CSRF tokens on state-changing POST forms
Credentials are hardcoded in Database.php and docker-compose.yml — they belong in environment variables
display_errors is on in public/index.php, and the 404/405 handlers print debug info — both must be off in production
No rate limiting on login; minimum password length is 4 characters
The JSON payment store is not concurrency-safe (read-modify-write with no locking)
Tracking tokens are unguessable but never expire