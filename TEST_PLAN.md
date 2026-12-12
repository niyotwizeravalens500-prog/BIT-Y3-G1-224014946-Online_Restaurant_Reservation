# Restaurantly Test Plan

## 1. Document Purpose

This document defines the manual acceptance tests for the Restaurantly restaurant reservation system. It covers public browsing, authentication, role-based access, reservation management, CRUD operations, API validation, CSRF protection, and database behavior.

## 2. Test Scope

### In scope

- Public homepage, menu, restaurants, about, and contact pages
- Registration and login for customers and staff
- Customer reservation creation, editing, cancellation, and history
- Restaurant, table, reservation, user, and menu-item administration
- Menu search and category filtering
- Availability, reservation status, and validation APIs
- CSRF and server-side authorization checks
- Database constraints and seeded data

### Out of scope

- Automated load, performance, stress, and penetration testing
- Browser compatibility beyond a current desktop browser
- Email delivery, payment processing, and mobile application testing
- Testing against production hosting or external payment systems

## 3. Test Environment

| Item | Required setup |
|---|---|
| Operating system | Windows with XAMPP, or an equivalent Apache/PHP/MySQL environment |
| Software | Apache, MySQL, PHP 8.1 or newer, and a modern browser |
| Database | Import `schema.sql`, then `seed.sql`, into the `restaurant` database |
| Application URL | `http://localhost/ASSIGNMENT/sunday/restaurant-reservation/public/` or the equivalent local project URL |
| API URL | `http://<local-host>/ASSIGNMENT/sunday/restaurant-reservation/public/api.php` |
| Browser state | Clear cookies and `localStorage` before authentication tests |

Database setup changes are performed from a clean test database. Retain a database backup before destructive CRUD tests.

## 4. Test Accounts

| Role | Email | Password | Notes |
|---|---|---|---|
| Staff | `staff@example.com` | `Admin@123` | Seeded staff account; do not delete during the self-deletion test |
| Customer | `amina@example.com` | `Customer@123` | Seeded customer account |
| Customer | A newly registered account | A valid test password | Created during registration tests |

If seeded credentials cannot be verified, reset the test database before continuing.

## 5. Test Data

| Record | Suggested value |
|---|---|
| Restaurant | `Test Restaurant` / `Test Location` / `+250788999000` |
| Table | Table number `99`; capacity `4` |
| Menu item | `Test Steak` / `Test menu description` / `5000` / `Mains` |
| Future booking | Tomorrow at 19:00, or a different future slot with no existing booking |
| Invalid party size | `0` and `21` |
| Invalid date | `2027-02-31` or another impossible calendar date |

Clean up records created only for testing after execution.

## 6. Execution Rules

- Execute tests from a clean browser session unless a test specifies otherwise.
- Record the observed behavior, screenshot or response payload, and defect reference for every failure.
- Do not reuse an existing table or reservation as a unique-test fixture unless the test is intended to verify that record.
- Verify both the visible result and the related database row for CRUD, reservation, and authorization tests.
- Mark a test **Passed** only when every expected result is satisfied.
- Mark a test **Blocked** when required setup or data is unavailable, and add the blocking reason.

## 7. Entry and Exit Criteria

### Entry criteria

- Apache and MySQL are running.
- The database schema and seed data are imported successfully.
- Test accounts and data are available.
- The application opens without server or database errors.

### Exit criteria

- All critical and high-priority tests pass.
- No open defect allows unauthorized access or corrupt/duplicate reservations.
- No unresolved server error, database error, or unhandled exception remains in the test run.
- Failed, blocked, or deferred tests have documented owners and evidence.

## 8. Test Cases

**Status values:** `Not run`, `Passed`, `Failed`, `Blocked`, or `Deferred`.

### 8.1 Public Browsing and Menu

| ID | Priority | Test case / preconditions | Steps | Expected result |
|---:|:---|:---|:---|:---|
| PUB-01 | High | Public homepage | Open `/public/` in a current browser. | Homepage, navigation, and restaurant imagery load without server errors. |
| PUB-02 | Medium | Public restaurant list | Open the **Our Restaurants** page. | Seeded restaurants and their locations appear. |
| PUB-03 | High | Public menu | Open the **Menu** page. | Available menu items, categories, images, descriptions, and prices display. |
| PUB-04 | High | Menu live search; menu is loaded | Enter `steak` in search. Wait at least 300 ms. | Matching menu items appear without a full-page reload; unrelated items are excluded. |
| PUB-05 | Medium | Empty search result; menu is loaded | Enter `zzzz-no-match`. | A clear no-results message appears and stale results are removed. |
| PUB-06 | Medium | Category filter; menu is loaded | Select **Drinks**. | Only available drinks appear. |
| PUB-07 | Medium | Responsive layout | Repeat homepage and menu checks at desktop, tablet, and phone widths. | Content remains readable and controls remain usable without horizontal overflow. |

### 8.2 Registration and Authentication

| ID | Priority | Test case / preconditions | Steps | Expected result |
|---:|:---|:---|:---|:---|
| AUTH-01 | High | Valid registration; logged out | Register with a unique username, unique email, matching passwords, and a strong password. | Account is created with the customer role and the user receives an appropriate success or login response. |
| AUTH-02 | High | Weak password; logged out | Submit a password such as `abc`. | Registration is rejected, an accessible validation message is shown, and no account is created. |
| AUTH-03 | High | Duplicate email; seeded customer exists | Register using `amina@example.com`. | Duplicate email is rejected and no second account is created. |
| AUTH-04 | High | Password mismatch | Enter different password and confirmation values. | Submission is rejected and both password fields remain protected. |
| AUTH-05 | High | Customer login; seeded account exists | Sign in with `amina@example.com` / `Customer@123`. | Customer session starts and customer navigation is available. |
| AUTH-06 | High | Invalid login; logged out | Enter a valid email and incorrect password. | A generic login error appears and no authenticated session is created. |
| AUTH-07 | High | Staff login; seeded account exists | Sign in with `staff@example.com` / `Admin@123`. | Staff session starts and staff dashboard/navigation are available. |
| AUTH-08 | Medium | Logout; signed in | Use logout. | Session data is cleared and protected pages cannot be reopened as authenticated pages. |
| AUTH-09 | Medium | Session ID | Sign in and compare the session identifier before and after authentication. | PHP rotates the session ID after login. |

### 8.3 Authorization and Access Control

| ID | Priority | Test case / preconditions | Steps | Expected result |
|---:|:---|:---|:---|:---|
| ACC-01 | Critical | Customer signed in | Open `index.php?page=menu_items` directly. | Server denies access with HTTP 403 or an equivalent authorization response; no data changes. |
| ACC-02 | Critical | Customer signed in | Open `index.php?page=dashboard`, `users`, `restaurants`, or `tables`. | Staff-only routes remain inaccessible. |
| ACC-03 | Critical | Logged out | Open a customer or staff protected route directly. | User is redirected or denied; protected data is not exposed. |
| ACC-04 | Critical | Customer signed in | Open another customer's reservation ID using `reserve&id=<id>` or an equivalent route. | Server denies access and the reservation is not changed. |
| ACC-05 | Critical | Customer signed in | Submit menu, restaurant, table, user, or reservation-admin mutations directly. | Server rejects customer requests and data remains unchanged. |

### 8.4 Local Booking Draft

| ID | Priority | Test case / preconditions | Steps | Expected result |
|---:|:---|:---|:---|:---|
| LOCAL-01 | Medium | Booking form available | Enter restaurant, date, time, and party size, then refresh. | Non-sensitive draft values are restored from `localStorage`. |
| LOCAL-02 | Medium | Saved booking draft exists | Select **Clear saved selection**. | Saved preferences are removed and form fields are cleared. |
| LOCAL-03 | Low | Storage unavailable or disabled | Disable browser storage, then open the booking form. | Application remains usable and shows no unhandled JavaScript exception. |

### 8.5 Restaurant, Table, User, and Menu CRUD

| ID | Priority | Test case / preconditions | Steps | Expected result |
|---:|:---|:---|:---|:---|
| CRUD-01 | High | Staff signed in | Create a restaurant with valid name, location, and phone. | Restaurant appears in the staff list and database. |
| CRUD-02 | High | Test restaurant exists | Change its phone number and save. | Updated value appears in the staff list and database. |
| CRUD-03 | High | Test restaurant exists | Delete the test restaurant and confirm. | Restaurant is removed and dependent test tables/reservations follow the configured cascade rules. |
| CRUD-04 | High | Restaurant exists | Add a unique table number from 1 to 99 with capacity 1 to 20. | Table appears under the restaurant in the UI and database. |
| CRUD-05 | High | Test table number exists in restaurant | Add the same table number to the same restaurant. | Duplicate is rejected and no second row is inserted. |
| CRUD-06 | High | Staff signed in | Submit table capacity `0` or `21`, including through direct request mutation. | Server rejects the value with an accessible error. |
| CRUD-07 | Medium | Test table exists | Change capacity or status and save. | Updated values appear in the staff list and database. |
| CRUD-08 | Medium | Test table exists | Delete the test table and confirm. | Table is removed and dependent reservation rows follow the configured cascade. |
| CRUD-09 | High | Staff signed in | Create, edit, and delete a test user. | Each operation updates the user list and database. |
| CRUD-10 | Critical | Staff signed in | Attempt to delete the currently signed-in staff account. | Server prevents self-deletion and the active account remains available. |
| CRUD-11 | High | Staff signed in | Create, edit, and delete a test menu item. | Public and staff menu views reflect every valid change. |
| CRUD-12 | High | Customer signed in | Directly submit menu-item create, update, or delete requests. | Requests are denied and menu data is unchanged. |

### 8.6 Reservation Creation and Modification

| ID | Priority | Test case / preconditions | Steps | Expected result |
|---:|:---|:---|:---|:---|
| RES-01 | Critical | Customer signed in; available table | Choose a restaurant, future date/time, phone, and 1 to 20 guests, then submit. | Reservation is inserted with pending status and associated with the customer. |
| RES-02 | Critical | Customer signed in | Submit a reservation less than 30 minutes in the future. | Booking is rejected and no row is inserted. |
| RES-03 | High | Customer signed in | Submit an impossible date such as `2027-02-31`. | Booking date is rejected and no row is inserted. |
| RES-04 | High | Customer signed in | Submit party size `0` or `21`. | Party size is rejected and no row is inserted. |
| RES-05 | High | Customer signed in; outside 07:00-23:59 | Submit a time outside the accepted booking hours. | Booking is rejected with a clear validation message. |
| RES-06 | High | No table can seat requested party | Request more guests than every available table at the selected restaurant can seat. | System reports no suitable table and inserts no reservation. |
| RES-07 | Critical | One suitable table and no existing overlap | Attempt two overlapping reservations for the same table/customer or separate customers. | Second overlapping reservation is not created or is not assigned a conflicting table. |
| RES-08 | High | Customer's active reservation exists | Edit the customer's own reservation through the UI. | Valid changes are saved and ownership/status remain consistent. |
| RES-09 | Critical | Customer signed in; another customer reservation exists | Modify its reservation ID in the request or URL. | Server denies access and no data changes. |
| RES-10 | High | Customer's active reservation exists | Cancel the reservation. | Status changes to `cancelled` and the table becomes available for eligible future bookings. |
| RES-11 | High | Staff signed in | Change a reservation status to confirmed, cancelled, or completed. | Status badge/list updates and database status matches the UI. |
| RES-12 | Medium | Staff signed in; test reservation exists | Delete the test reservation and confirm. | Reservation is removed and no dependent invalid rows remain. |

### 8.7 Dashboard and Reporting

| ID | Priority | Test case / preconditions | Steps | Expected result |
|---:|:---|:---|:---|:---|
| DASH-01 | Medium | Staff signed in; seed data exists | Open the dashboard. | Restaurant, table, reservation, and user totals reflect the database. |
| DASH-02 | Medium | Seed or test reservation exists | Verify status counts and recent reservation data. | Counts match actual database records and labels are readable. |

### 8.8 CSRF and API Validation

| ID | Priority | Test case / preconditions | Steps | Expected result |
|---:|:---|:---|:---|:---|
| SEC-01 | Critical | State-changing form loaded | Remove or alter the CSRF token and submit. | Server rejects the request and no data changes. |
| API-01 | High | API reachable | Call availability with invalid date, time, restaurant ID, or party size. | API returns JSON with HTTP 422 and a useful error field/message. |
| API-02 | High | Valid API parameters | Call availability with a valid restaurant, future date/time, and party size. | API returns JSON availability data and HTTP 200. |
| API-03 | Critical | Status API reachable | POST a reservation status change without a valid CSRF header. | Request is rejected and reservation status is unchanged. |
| API-04 | Critical | Status API reachable | POST an invalid reservation ID or status value. | API rejects the request and performs no status change. |
| API-05 | High | Menu search API reachable | Call `api.php?action=search&q=steak`. | Matching menu items are returned as JSON or an appropriate 200 response. |

## 9. Regression Execution Summary

| Run date | Build/commit | Browser | Tester | Environment | Result summary |
|---|---|---|---|---|---|
| | | | | | |

## 10. Test Case Execution Log

| Test ID | Status | Actual result / evidence | Defect ID | Tester | Date |
|---|:---|:---|:---|:---|:---|
| | | | | | |

## 11. Defect Reporting

Report defects with:

- Test case ID and severity
- Environment and application URL
- Exact steps and test data
- Observed and expected behavior
- Screenshots or short video evidence
- API request/response details, where applicable
- Database state or SQL evidence

**Severity guidance:**

- **Critical:** unauthorized access, account compromise, data loss/corruption, or duplicate/conflicting confirmed reservations
- **High:** core feature unusable or invalid data accepted
- **Medium:** feature degraded but an alternative workflow exists
- **Low:** minor display or usability issue with no data impact
