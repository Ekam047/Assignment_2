# IT7537 Assignment 2 Report

## Part 1: Requirements and Development

### A. Requirements analysis with interpretation (SQL CREATE statements)

The `bnb-db_2025-06-17.sql` file contains the SQL Data Definition Language (DDL) for creating the `booking` table, along with the `customer` and `room` tables. The `booking` table is correctly defined with the following structure:

```sql
CREATE TABLE `booking` (
  `bookingID` int UNSIGNED NOT NULL,
  `customerID` int UNSIGNED NOT NULL,
  `roomID` int UNSIGNED NOT NULL,
  `checkindate` date NOT NULL,
  `checkoutdate` date NOT NULL,
  `contactNumber` varchar(15) NOT NULL,
  `bookingExtras` varchar(250) NOT NULL,
  `roomReview` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

Crucially, the `booking` table establishes relationships with the `customer` and `room` tables through foreign keys:
- `customerID` is a foreign key referencing `customer(customerID)`.
- `roomID` is a foreign key referencing `room(roomID)`.

These relationships are vital for performing SQL joins to retrieve comprehensive booking information, linking bookings to specific customers and rooms.

### B. Describe security with certificates and password protection

**Digital Certificates (HTTPS/SSL):**
Digital certificates are essential for securing web applications by enabling HTTPS (Hypertext Transfer Protocol Secure). When a user accesses a website over HTTPS, a digital certificate issued by a trusted Certificate Authority (CA) verifies the website's identity. This initiates an SSL/TLS handshake, establishing an encrypted connection between the user's browser and the web server.

In the context of the Ongaonga Bed & Breakfast web application, implementing HTTPS would:
- **Encrypt Data in Transit:** Protect sensitive information like login credentials, personal details, and payment information (if implemented) from eavesdropping during transmission between the client and the server.
- **Authenticate the Server:** Assure users that they are connecting to the legitimate Ongaonga B&B website and not a malicious imposter.
- **Improve SEO:** Search engines favor HTTPS websites, potentially boosting search rankings.

To implement, a digital certificate would be obtained from a CA and installed on the web server (e.g., Apache, Nginx). The application would then be configured to serve content over HTTPS, typically redirecting all HTTP traffic to HTTPS.

**Password Protection:**
Effective password protection involves several layers of security:

1.  **Password Hashing:** Instead of storing passwords in plain text, they must be hashed. Hashing is a one-way cryptographic function that transforms a password into a fixed-length string of characters (a hash). If the database is compromised, attackers only get hashes, not actual passwords.
    -   **Implementation:** PHP's `password_hash()` function should be used when a user registers or changes their password. This function automatically handles salting (adding random data to the password before hashing) and uses a strong, up-to-date hashing algorithm.
    -   **Verification:** When a user attempts to log in, the provided password is hashed using the same algorithm and then compared to the stored hash using `password_verify()`. This function safely compares the provided password against the stored hash without re-hashing the stored value.

2.  **Strong Password Policies:** Encourage users to create strong, unique passwords by enforcing minimum length, complexity requirements (uppercase, lowercase, numbers, symbols), and disallowing common or easily guessable passwords.

3.  **Rate Limiting:** Implement measures to prevent brute-force attacks by limiting the number of failed login attempts from a single IP address or user account within a certain timeframe.

4.  **Session Management:** Securely manage user sessions after successful authentication. This includes:
    -   Using secure, HTTP-only cookies for session IDs.
    -   Regenerating session IDs after login to prevent session fixation attacks.
    -   Setting appropriate session timeouts.

### C. RESTful API Design for the Rooms Subsystem

**Rationale for choosing the Rooms Subsystem:**
The **Rooms subsystem** would benefit the most from a RESTful API due to its potential for external integration and diverse client applications. Room availability and details are core information that could be consumed by:
-   **Mobile Applications:** A dedicated B&B mobile app could use the API to display rooms, check availability, and potentially initiate bookings.
-   **Third-Party Booking Platforms:** Integration with travel agencies or online booking sites would be streamlined, allowing them to query room data directly.
-   **Internal Tools:** Future internal management tools could leverage the API for room inventory management without direct database access.
-   **Scalability:** A well-designed RESTful API separates the frontend from the backend, allowing independent scaling and development of each.

**Four API Examples for the Rooms Subsystem:**

Assuming a base URL of `http://mywebapp.co.nz/api/v1/rooms`:

1.  **`GET /api/v1/rooms`**
    *   **Purpose:** Retrieves a list of all available rooms. This endpoint would typically return a collection of room objects, each containing details like `roomID`, `roomname`, `roomtype`, `beds`, and `description`. It could also support query parameters for filtering (e.g., by `roomtype`, `beds`, or availability dates).
    *   **Example Response (JSON):**
        ```json
        [
            {
                "roomID": 1,
                "roomname": "Kellie",
                "roomtype": "S",
                "beds": 5,
                "description": "..."
            },
            {
                "roomID": 2,
                "roomname": "Herman",
                "roomtype": "D",
                "beds": 1,
                "description": "..."
            }
        ]
        ```

2.  **`GET /api/v1/rooms/{id}`**
    *   **Purpose:** Retrieves the detailed information for a single room identified by its unique `roomID`. This allows clients to fetch all specifics about a particular room.
    *   **Example URL:** `http://mywebapp.co.nz/api/v1/rooms/1`
    *   **Example Response (JSON):**
        ```json
        {
            "roomID": 1,
            "roomname": "Kellie",
            "roomtype": "S",
            "beds": 5,
            "description": "Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Curabitur sed tortor. Integer aliquam adipiscing"
        }
        ```

3.  **`POST /api/v1/rooms`**
    *   **Purpose:** Creates a new room. This endpoint would typically require authentication (e.g., admin access) and expect a JSON payload in the request body containing the new room's details (`roomname`, `description`, `roomtype`, `beds`).
    *   **Example Request (JSON Body):**
        ```json
        {
            "roomname": "New Suite",
            "description": "A luxurious new suite with a view.",
            "roomtype": "D",
            "beds": 2
        }
        ```
    *   **Example Response (JSON):**
        ```json
        {
            "message": "Room created successfully",
            "roomID": 15
        }
        ```

4.  **`PUT /api/v1/rooms/{id}`**
    *   **Purpose:** Updates the details of an existing room identified by its `roomID`. This also typically requires authentication and expects a JSON payload with the updated room information.
    *   **Example URL:** `http://mywebapp.co.nz/api/v1/rooms/1`
    *   **Example Request (JSON Body):**
        ```json
        {
            "roomname": "Kellie Deluxe",
            "description": "Updated description for Kellie room.",
            "roomtype": "S",
            "beds": 6
        }
        ```
    *   **Example Response (JSON):**
        ```json
        {
            "message": "Room updated successfully",
            "roomID": 1
        }
        ```

## Part 2: Testing, Performances and Issues

### A. Detailed test plan for each of the Bookings and Customers set of CRUD interfaces.

A detailed test plan would be structured as a document, including sections for Test Objectives, Scope, Test Environment, Test Cases, and Defect Management. Below are example test cases for the Customer CRUD interface. A similar set would be developed for the Bookings CRUD interface.

**Test Plan Excerpt: Customer CRUD Interface**

| Test Case ID | Feature Under Test | Test Steps | Expected Behavior | Observed Behavior | Comments |
| :----------- | :----------------- | :--------- | :---------------- | :---------------- | :------- |
| **C-001** | **Create Customer (Valid Data)** | 1. Navigate to `registercustomer.php`.<br>2. Fill in all fields (`firstname`, `lastname`, `email`, `password`) with valid, unique data.<br>3. Click "Register". | A success message ("customer saved") is displayed. The new customer record is successfully inserted into the `customer` table with the password hashed. | | |
| **C-002** | **Create Customer (Duplicate Email)** | 1. Navigate to `registercustomer.php`.<br>2. Fill in all fields with valid data, but use an `email` that already exists in the database.<br>3. Click "Register". | An error message indicating duplicate email is displayed (or a database error if not handled). The customer record is NOT inserted. | | |
| **C-003** | **Create Customer (Missing Required Fields)** | 1. Navigate to `registercustomer.php`.<br>2. Attempt to submit the form with one or more required fields (e.g., `firstname`) left blank.<br>3. Click "Register". | Client-side validation prevents submission, or server-side validation displays an error message. The customer record is NOT inserted. | | |
| **R-001** | **Read Customer (Search Existing)** | 1. Navigate to `listcustomers.php`.<br>2. Enter an existing `lastname` in the search box.<br>3. Observe the results table. | The table dynamically updates to show customer(s) matching the search query. Links for "view", "edit", "delete" are present and functional. | | |
| **R-002** | **Read Customer (Search Non-Existent)** | 1. Navigate to `listcustomers.php`.<br>2. Enter a `lastname` that does not exist in the database.<br>3. Observe the results table. | A message indicating "No Customers found!" is displayed. The table is empty or shows no matching results. | | |
| **V-001** | **View Customer Details** | 1. Navigate to `listcustomers.php` and search for a customer.<br>2. Click the "[view]" link next to an existing customer. | The `viewcustomer.php` page loads, displaying all details for the selected customer. | | |
| **U-001** | **Update Customer Details (Valid Data)** | 1. Navigate to `listcustomers.php` and search for a customer.<br>2. Click the "[edit]" link next to an existing customer.<br>3. On `editcustomer.php`, modify one or more fields (e.g., `firstname`, `email`) with valid data.<br>4. Click "Update". | A success message ("customer details updated") is displayed. The customer's details in the database are updated. | | |
| **D-001** | **Delete Customer (Confirm)** | 1. Navigate to `listcustomers.php` and search for a customer.<br>2. Click the "[delete]" link next to an existing customer.<br>3. On `deletecustomer.php`, confirm the details and click "Delete". | A success message ("Customer details deleted") is displayed. The customer record is removed from the `customer` table. | | |
| **D-002** | **Delete Customer (Cancel)** | 1. Navigate to `listcustomers.php` and search for a customer.<br>2. Click the "[delete]" link next to an existing customer.<br>3. On `deletecustomer.php`, click "[Cancel]". | The user is redirected back to `listcustomers.php`. The customer record is NOT deleted from the database. | | |

### B. Five comments on common causes of slow site loading

Here are five common causes of slow site loading, with comments relevant to the Ongaonga B&B web application:

1.  **No Content Delivery Network (CDN):**
    *   **Comment:** The current application serves all static assets (images, CSS, JavaScript) directly from the web server. Without a CDN, users geographically distant from the server will experience higher latency, as requests have to travel further. For a B&B targeting a potentially wide audience, a CDN would significantly speed up asset delivery by caching content closer to the end-users.

2.  **Unoptimized Images:**
    *   **Comment:** While the current `style.css` no longer uses background images, the original template included images like `background.png`, `search.png`, etc. If these or any other images used in the application (e.g., room photos) are not properly compressed, resized, and served in modern formats (like WebP), they can be very large and drastically increase page load times.

3.  **Lack of Code Minification:**
    *   **Comment:** The CSS and JavaScript files (e.g., `style.css`, jQuery libraries) are not minified. Minification involves removing unnecessary characters (whitespace, comments) from code without changing its functionality. This reduces file size, leading to faster download and parsing times for the browser.

4.  **Insufficient Browser Caching:**
    *   **Comment:** The application does not explicitly set HTTP caching headers for static assets. Without proper caching headers (e.g., `Cache-Control`, `Expires`), browsers may re-download assets on every page visit or refresh. Implementing effective browser caching would allow static files to be stored locally by the user's browser, significantly speeding up subsequent page loads.

5.  **Too Many HTTP Requests:**
    *   **Comment:** Although the application is relatively simple, each included CSS file, JavaScript file, and image requires a separate HTTP request. While modern browsers handle multiple requests concurrently, an excessive number can still introduce overhead. Techniques like CSS sprites (for small images), concatenating CSS/JS files, or using HTTP/2 can reduce the number of requests.

### C. GitHub screenshots with evidence of empty repository, issue tracking and issue template.

This section requires screenshots of a GitHub repository, demonstrating:
1.  An empty repository creation.
2.  Navigation to the Issues tab.
3.  Creation of a new issue using a modified issue template (based on Syncthing's template).

As an AI, I cannot directly interact with GitHub or take screenshots. This task must be performed by the student and included in their assignment document.

## Part 3: Back-end Development from Requirements

### A. CRUD for Bookings. R, D, U of the CRUD.

*   **R (Read) of the CRUD:**
    *   **Fulfillment:** **Fulfilled.** The `CurrentBookings.php` page successfully retrieves and displays a list of all current bookings from the database. It uses SQL joins to fetch related room and customer information, and provides action links (view, edit, manage reviews, delete) for each booking.

*   **D (Delete) of the CRUD:**
    *   **Fulfillment:** **Fulfilled.** The `Deletebooking.php` page allows an administrator to preview a specific booking before confirming its deletion. It includes a confirmation prompt and, upon confirmation, safely removes the booking record from the database.

*   **U (Update) of the CRUD:**
    *   **Fulfillment:** **Fulfilled.** The application provides two distinct pages for updating booking information:
        1.  `editbooking.php`: Allows comprehensive editing of all booking details, including room, dates, contact, extras, and room review.
        2.  `addroomreview.php`: Specifically designed for editing only the `roomReview` field, catering to the scenario where a customer adds a review after checkout.
    *   Both pages utilize prepared statements (`mysqli_prepare`, `mysqli_stmt_bind_param`, `mysqli_stmt_execute`) to prevent SQL injection and employ the `cleanInput` function for basic input sanitization.

### B. Make a booking. AJAX handler, C of the CRUD, R of the CRUD.

*   **AJAX handler:**
    *   **Fulfillment:** **Fulfilled.** The room availability search functionality in `Makebooking.php` has been converted to use an AJAX handler.
        *   A new file, `roomsearch.php`, was created to handle the asynchronous requests. This file performs the SQL query for available rooms based on provided dates and returns the results in JSON format.
        *   The `Makebooking.php` page now uses JavaScript (jQuery AJAX) to send the start and end dates to `roomsearch.php` without a full page reload. The results are dynamically displayed on the page.

*   **C (Create) of the CRUD:**
    *   **Fulfillment:** **Fulfilled.** The `Makebooking.php` page provides a form for creating new bookings. It dynamically populates a dropdown list of available rooms from the database. Upon submission, the booking details (including `roomID` and `customerID`) are securely inserted into the `booking` table using prepared statements.

*   **R (Read) of the CRUD (Room Availability):**
    *   **Fulfillment:** **Fulfilled.** The room availability search, now powered by AJAX, correctly queries the database to identify and list rooms that are not booked within a specified check-in and check-out date range. The SQL query `SELECT * FROM room WHERE roomID NOT IN (SELECT roomID FROM booking WHERE ('$start' < checkoutDate) AND ('$end' > checkinDate))` effectively identifies available rooms.

### C. Log-in form with sessions implemented.

*   **Fulfillment:** **Fulfilled.** The `Login.php` page now implements a secure login mechanism:
    *   It authenticates users against the `customer` table in the database.
    *   It retrieves the stored hashed password for the provided email.
    *   It uses `password_verify()` to securely compare the submitted password with the stored hash.
    *   Upon successful login, PHP sessions are used (`$_SESSION['loggedin'] = true;` and `$_SESSION['customerID']`) to track the current logged-in user.
    *   The `index.php` page dynamically displays different navigation links based on the `$_SESSION['loggedin']` status.
    *   The `Logout.php` script correctly destroys the user's session.
