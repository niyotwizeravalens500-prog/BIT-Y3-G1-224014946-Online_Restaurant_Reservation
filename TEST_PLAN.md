# Restaurantly Test Plan

Restaurantly is a restaurant reservation system that allows customers to view restaurant information, explore the menu, register, log in, and reserve tables. It also allows staff to manage restaurant tables and customer reservations.

<table border="1" cellpadding="8" cellspacing="0">
  <thead>
    <tr>
      <th>#</th>
      <th>Type</th>
      <th>Test</th>
      <th>Steps / input</th>
      <th>Expected result</th>
      <th>Actual result</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <tr><td>1</td><td>Happy</td><td>Public homepage</td><td>Open <code>http://localhost/restaurant-reservation/public/</code></td><td>Restaurantly homepage and restaurant photos load</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>2</td><td>Happy</td><td>Public menu</td><td>Open Menu</td><td>Available menu items, photos and prices display</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>3</td><td>Happy</td><td>Menu live search</td><td>Search for <code>steak</code></td><td>Matching menu item appears without a full page reload</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>4</td><td>Failure</td><td>Empty search result</td><td>Search for <code>zzzz-no-match</code></td><td>Friendly no-results message appears</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>5</td><td>Happy</td><td>Category filter</td><td>Select the Drinks category</td><td>Only matching available drinks appear</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>6</td><td>Happy</td><td>Registration</td><td>Register with a new valid username, email and strong password</td><td>Account is created and user is sent to login</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>7</td><td>Failure</td><td>Weak password</td><td>Register with password <code>abc</code></td><td>Server rejects the password and creates no account</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>8</td><td>Failure</td><td>Duplicate email</td><td>Register using <code>amina@example.com</code></td><td>Duplicate account is rejected</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>9</td><td>Failure</td><td>Password confirmation</td><td>Enter different password and confirmation values</td><td>Browser/server validation rejects the submission</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>10</td><td>Happy</td><td>Customer login</td><td>Sign in as <code>amina@example.com</code> / <code>Customer@123</code></td><td>Customer session starts and customer pages are accessible</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>11</td><td>Failure</td><td>Invalid login</td><td>Enter an incorrect password</td><td>Generic login error appears; no session is created</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>12</td><td>Happy</td><td>Staff login</td><td>Sign in as <code>staff@example.com</code> / <code>Admin@123</code></td><td>Staff dashboard and staff navigation are displayed</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>13</td><td>Failure</td><td>Customer opens staff page</td><td>Sign in as customer and manually open <code>index.php?page=menu_items</code></td><td>Server returns 403; menu management is not accessible</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>14</td><td>Happy</td><td>Local booking draft</td><td>Enter restaurant/date/time/party size, refresh the form</td><td>Non-sensitive booking preferences are restored from localStorage</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>15</td><td>Happy</td><td>Clear local booking draft</td><td>Click Clear saved selection</td><td>Saved preferences are removed and fields are cleared</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>16</td><td>Happy</td><td>Create restaurant</td><td>Staff adds a restaurant with valid name, location and phone</td><td>Restaurant appears in staff restaurant list</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>17</td><td>Happy</td><td>Update restaurant</td><td>Change the phone number of a test restaurant</td><td>Updated phone is displayed</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>18</td><td>Happy</td><td>Delete restaurant</td><td>Delete a test restaurant and confirm</td><td>Restaurant and dependent tables/reservations are removed according to foreign-key rules</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>19</td><td>Happy</td><td>Create table</td><td>Add a unique table number and capacity from 1 to 20</td><td>Table appears under the selected restaurant</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>20</td><td>Failure</td><td>Duplicate table number</td><td>Add a table number already used in the same restaurant</td><td>Server rejects the duplicate</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>21</td><td>Failure</td><td>Invalid table capacity</td><td>Submit capacity 0 or 21 by editing the request</td><td>Server rejects the capacity</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>22</td><td>Happy</td><td>Update table</td><td>Change a table's capacity or status</td><td>Updated values appear in the table list</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>23</td><td>Happy</td><td>Delete table</td><td>Delete a test table</td><td>Table and dependent reservation rows follow configured foreign-key cascade</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>24</td><td>Happy</td><td>Create reservation</td><td>Customer chooses a restaurant, future date/time, phone and party size</td><td>Reservation is created with pending status</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>25</td><td>Failure</td><td>Past reservation</td><td>Submit a time less than 30 minutes in the future</td><td>Server rejects the booking</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>26</td><td>Failure</td><td>Invalid calendar date</td><td>Submit an impossible date such as February 31</td><td>Server rejects the booking date</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>27</td><td>Failure</td><td>Invalid party size</td><td>Submit 0 or 21 guests</td><td>Server rejects the party size</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>28</td><td>Failure</td><td>Table capacity</td><td>Request more guests than any available table can seat</td><td>No suitable table message appears; no reservation is inserted</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>29</td><td>Failure</td><td>Double booking</td><td>Attempt a second booking that overlaps an active booking on the only suitable table</td><td>Conflicting table is not assigned twice</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>30</td><td>Happy</td><td>Customer updates own booking</td><td>Edit the customer's own active reservation</td><td>Reservation is updated</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>31</td><td>Failure</td><td>Customer edits another booking</td><td>Change the reservation ID in the URL to another customer's booking</td><td>Server denies access</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>32</td><td>Happy</td><td>Customer cancels own booking</td><td>Cancel an active reservation</td><td>Reservation status changes to cancelled</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>33</td><td>Happy</td><td>Staff changes reservation status</td><td>Change status in the staff reservation list</td><td>Fetch request updates the status badge without a full page reload</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>34</td><td>Happy</td><td>Staff deletes reservation</td><td>Delete a test reservation</td><td>Reservation is removed</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>35</td><td>Happy</td><td>Staff user CRUD</td><td>Add, edit and delete a test user</td><td>User list reflects each operation</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>36</td><td>Failure</td><td>Staff cannot delete own account</td><td>Try deleting the currently signed-in staff account</td><td>Server prevents self-deletion</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>37</td><td>Happy</td><td>Staff menu CRUD</td><td>Add, update and delete a test menu item</td><td>Staff list and public menu reflect the changes</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>38</td><td>Failure</td><td>Customer menu management</td><td>Customer manually requests menu add/edit/delete routes</td><td>Server returns 403; no menu data changes</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>39</td><td>Failure</td><td>CSRF protection</td><td>Remove or alter the CSRF token on a state-changing form</td><td>Server rejects the request with HTTP 419</td><td>To be completed</td><td>Pending</td></tr>
    <tr><td>40</td><td>Failure</td><td>API validation</td><td>Request availability with invalid date, time, restaurant or party size</td><td>JSON error response uses HTTP 422</td><td>To be completed</td><td>Pending</td></tr>
  </tbody>
</table>
