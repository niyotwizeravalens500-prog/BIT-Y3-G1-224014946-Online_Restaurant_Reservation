# Restaurantly Test Plan

| ID | Type | Test Case | Test Steps / Input | Expected Result | Actual Result | Status |
|---:|:---|:---|:---|:---|:---|:---|
| 1 | Happy path | Public homepage | Open `http://localhost/restaurant-reservation/public/` | Restaurantly homepage and restaurant photos load | | Pending |
| 2 | Happy path | Public menu | Open the Menu page | Available menu items, photos, and prices display | | Pending |
| 3 | Happy path | Menu live search | Search for `steak` | Matching menu item appears without a full page reload | | Pending |
| 4 | Failure | Empty search result | Search for `zzzz-no-match` | A friendly no-results message appears | | Pending |
| 5 | Happy path | Category filter | Select the Drinks category | Only matching available drinks appear | | Pending |
| 6 | Happy path | Registration | Register with a new valid username, email, and strong password | Account is created and the user is sent to login | | Pending |
| 7 | Failure | Weak password | Register with password `abc` | Server rejects the password and creates no account | | Pending |
| 8 | Failure | Duplicate email | Register using `amina@example.com` | Duplicate account is rejected | | Pending |
| 9 | Failure | Password confirmation | Enter different password and confirmation values | Browser or server validation rejects the submission | | Pending |
| 10 | Happy path | Customer login | Sign in as `amina@example.com` / `Customer@123` | Customer session starts and customer pages are accessible | | Pending |
| 11 | Failure | Invalid login | Enter an incorrect password | A generic login error appears and no session is created | | Pending |
| 12 | Happy path | Staff login | Sign in as `staff@example.com` / `Admin@123` | Staff dashboard and staff navigation are displayed | | Pending |
| 13 | Failure | Customer opens staff page | Sign in as customer and manually open `index.php?page=menu_items` | Server returns 403 and menu management is inaccessible | | Pending |
| 14 | Happy path | Local booking draft | Enter restaurant, date, time, and party size, then refresh the form | Non-sensitive booking preferences are restored from localStorage | | Pending |
| 15 | Happy path | Clear local booking draft | Click **Clear saved selection** | Saved preferences are removed and fields are cleared | | Pending |
| 16 | Happy path | Create restaurant | Staff adds a restaurant with a valid name, location, and phone | Restaurant appears in the staff restaurant list | | Pending |
| 17 | Happy path | Update restaurant | Change the phone number of a test restaurant | Updated phone is displayed | | Pending |
| 18 | Happy path | Delete restaurant | Delete a test restaurant and confirm | Restaurant and dependent records are removed according to foreign-key rules | | Pending |
| 19 | Happy path | Create table | Add a unique table number and capacity from 1 to 20 | Table appears under the selected restaurant | | Pending |
| 20 | Failure | Duplicate table number | Add a table number already used in the same restaurant | Server rejects the duplicate | | Pending |
| 21 | Failure | Invalid table capacity | Submit capacity `0` or `21` by editing the request | Server rejects the capacity | | Pending |
| 22 | Happy path | Update table | Change a table's capacity or status | Updated values appear in the table list | | Pending |
| 23 | Happy path | Delete table | Delete a test table | Table and dependent reservation rows follow configured foreign-key cascade | | Pending |
| 24 | Happy path | Create reservation | Customer chooses a restaurant, future date/time, phone, and party size | Reservation is created with pending status | | Pending |
| 25 | Failure | Past reservation | Submit a time less than 30 minutes in the future | Server rejects the booking | | Pending |
| 26 | Failure | Invalid calendar date | Submit an impossible date such as February 31 | Server rejects the booking date | | Pending |
| 27 | Failure | Invalid party size | Submit `0` or `21` guests | Server rejects the party size | | Pending |
| 28 | Failure | Table capacity | Request more guests than any available table can seat | A no-suitable-table message appears and no reservation is inserted | | Pending |
| 29 | Failure | Double booking | Attempt a second overlapping booking for the only suitable table | Conflicting table is not assigned twice | | Pending |
| 30 | Happy path | Customer updates own booking | Edit the customer's own active reservation | Reservation is updated | | Pending |
| 31 | Failure | Customer edits another booking | Change the reservation ID in the URL to another customer's booking | Server denies access | | Pending |
| 32 | Happy path | Customer cancels own booking | Cancel an active reservation | Reservation status changes to cancelled | | Pending |
| 33 | Happy path | Staff changes reservation status | Change status in the staff reservation list | Status badge updates through the fetch request without a full page reload | | Pending |
| 34 | Happy path | Staff deletes reservation | Delete a test reservation | Reservation is removed | | Pending |
| 35 | Happy path | Staff user CRUD | Add, edit, and delete a test user | User list reflects each operation | | Pending |
| 36 | Failure | Staff cannot delete own account | Try deleting the currently signed-in staff account | Server prevents self-deletion | | Pending |
| 37 | Happy path | Staff menu CRUD | Add, update, and delete a test menu item | Staff list and public menu reflect the changes | | Pending |
| 38 | Failure | Customer menu management | Customer manually requests menu add, edit, or delete routes | Server returns 403 and no menu data changes | | Pending |
| 39 | Failure | CSRF protection | Remove or alter the CSRF token on a state-changing form | Server rejects the request with HTTP 419 | | Pending |
| 40 | Failure | API validation | Request availability with invalid date, time, restaurant, or party size | JSON error response uses HTTP 422 | | Pending |
