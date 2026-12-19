CAR RENTAL SYSTEM — XAMPP academic demo
1. Copy the car_rental folder into XAMPP/htdocs (Windows: C:\xampp\htdocs).
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin and import database.sql once. It creates a separate database named car_rental_fixed, leaving the old car_rental database untouched.
4. Open http://localhost/car_rental/ in your browser.
5. Register a customer (password at least 8 characters), then log in.
6. Search cars and reserve one using its ID. For a same-day demo choose today as start and tomorrow as end.
7. Log out, then use Staff login with username admin and password demo-admin-2026.
8. Pick up the reservation, return it, record payment, and generate reports.
9. For the status report use today's date; sample historical records are included for all seeded cars.

Database credentials are at the top of common.php (default XAMPP root, empty password).
Three offices, nine cars, two customers, five reservations and three payments are seeded. Demo customer: demo1@example.com / demo12345. Create customer/reservation/payment data using the workflow above. Repeat with additional customers and cars to test reports.
Rental periods are start-inclusive and end-exclusive; payment uses actual pickup and return dates, with a minimum of one day. Status reports show recorded end-of-day status. Staff password is stored as a hash in the staff table; the seeded credential is a local demo credential, not suitable for public deployment. No real payment processing or hosting is included.
Files: database.sql (schema), separate PHP files (one per operation), style.css (appearance).
PHP syntax was checked; live MySQL integration was not tested in the creation environment.

Use the new car_rental_fixed database. Do not import repeatedly into an existing car_rental_fixed database. Existing accounts in car_rental are not migrated. If registration fails, check the Apache error log for the exact database error.
Study order: database.sql, common.php, index.php, register.php, login.php, cars.php, status.php, search.php, reserve.php, pickup.php, return.php, payment.php, reports.php.
