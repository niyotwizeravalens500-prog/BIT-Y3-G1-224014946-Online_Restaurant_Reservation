# Restaurantly Test Plan

| # | Type | Test | Steps / input | Expected result | Actual result | Status |


| 1 | Happy | Public homepage | Open `http://localhost/restaurant-reservation/public/` | Restaurantly homepage and restaurant photos load | To be completed | Pending |

| 2 | Happy | Public menu | Open Menu | Available menu items, photos and prices display | To be completed | Pending |

| 3 | Happy | Menu live search | Search for `steak` | Matching menu item appears without a full page reload | To be completed | Pending |

| 4 | Failure | Empty search result | Search for `zzzz-no-match` | Friendly no-results message appears | To be completed | Pending |

| 5 | Happy | Category filter | Select the Drinks category | Only matching available drinks appear | To be completed | Pending |

| 6 | Happy | Registration | Register with a new valid username, email and strong password | Account is created and user is sent to login | To be completed | Pending |

| 7 | Failure | Weak password | Register with password `abc` | Server rejects the password and creates no account | To be completed | Pending |

| 8 | Failure | Duplicate email | Register using `amina@example.com` | Duplicate account is rejected | To be completed | Pending |

| 9 | Failure | Password confirmation | Enter different password and confirmation values | Browser/server validation rejects the submission | To be completed | Pending |

| 10 | Happy | Customer login | Sign in as `amina@example.com` / `Customer@123` | Customer session starts and customer pages are accessible | To be completed | Pending |

| 11 | Failure | Invalid login | Enter an incorrect password | Generic login error appears; no session is created | To be completed | Pending |

| 12 | Happy | Staff login | Sign in as `staff@example.com` / `Admin@123` | Staff dashboard and staff navigation are displayed | To be completed | Pending |

| 13 | Failure | Customer opens staff page | Sign in as customer and manually open `index.php?page=menu_items` | Server returns 403; menu management is not accessible | To be completed | Pending |

| 14 | Happy | Local booking draft | Enter restaurant/date/time/party size, refresh the form | Non-sensitive booking preferences are restored from localStorage | To be completed | Pending |

| 15 | Happy | Clear local booking draft | Click Clear saved selection | Saved preferences are removed and fields are cleared | To be completed | Pending |

| 16 | Happy | Create restaurant | Staff adds a restaurant with valid name, location and phone | Restaurant appears in staff restaurant list | To be completed | Pending |

| 17 | Happy | Update restaurant | Change the phone number of a test restaurant | Updated phone is displayed | To be completed | Pending |

| 18 | Happy | Delete restaurant | Delete a test restaurant and confirm | Restaurant and dependent tables/reservations are removed according to foreign-key rules | To be completed | Pending |

| 19 | Happy | Create table | Add a unique table number and capacity from 1 to 20 | Table appears under the selected restaurant | To be completed | Pending |

| 20 | Failure | Duplicate table number | Add a table number already used in the same restaurant | Server rejects the duplicate | To be completed | Pending |
| 21 | Failure | Invalid table capacity | Submit capacity 0 or 21 by editing the request | Server rejects the capacity | To be completed | Pending |

| 22 | Happy | Update table | Change a table's capacity or status | Updated values appear in the table list | To be completed | Pending |

| 23 | Happy | Delete table | Delete a test table | Table and dependent reservation rows follow configured foreign-key cascade | To be completed | Pending |

| 24 | Happy | Create reservation | Customer chooses a restaurant, future date/time, phone and party size | Reservation is created with pending status | To be completed | Pending |

| 25 | Failure | Past reservation | Submit a time less than 30 minutes in the future | Server rejects the booking | To be completed | Pending |

| 26 | Failure | Invalid calendar date | Submit an impossible date such as February 31 | Server rejects the booking date | To be completed | Pending |

| 27 | Failure | Invalid party size | Submit 0 or 21 guests | Server rejects the party size | To be completed | Pending |

| 28 | Failure | Table capacity | Request more guests than any available table can seat | No suitable table message appears; no reservation is inserted | To be completed | Pending |

| 29 | Failure | Double booking | Attempt a second booking that overlaps an active booking on the only suitable table | Conflicting table is not assigned twice | To be completed | Pending |

| 30 | Happy | Customer updates own booking | Edit the customer's own active reservation | Reservation is updated | To be completed | Pending |

| 31 | Failure | Customer edits another booking | Change the reservation ID in the URL to another customer's booking | Server denies access | To be completed | Pending |

| 32 | Happy | Customer cancels own booking | Cancel an active reservation | Reservation status changes to cancelled | To be completed | Pending |

| 33 | Happy | Staff changes reservation status | Change status in the staff reservation list | Fetch request updates the status badge without a full page reload | To be completed | Pending |

| 34 | Happy | Staff deletes reservation | Delete a test reservation | Reservation is removed | To be completed | Pending |

| 35 | Happy | Staff user CRUD | Add, edit and delete a test user | User list reflects each operation | To be completed | Pending |

| 36 | Failure | Staff cannot delete own account | Try deleting the currently signed-in staff account | Server prevents self-deletion | To be completed | Pending |

| 37 | Happy | Staff menu CRUD | Add, update and delete a test menu item | Staff list and public menu reflect the changes | To be completed | Pending |

| 38 | Failure | Customer menu management | Customer manually requests menu add/edit/delete routes | Server returns 403; no menu data changes | To be completed | Pending |

| 39 | Failure | CSRF protection | Remove or alter the CSRF token on a state-changing form | Server rejects the request with HTTP 419 | To be completed | Pending |

| 40 | Failure | API validation | Request availability with invalid date, time, restaurant or party size | JSON error response uses HTTP 422 | To be completed | Pending |



