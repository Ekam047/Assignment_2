<?php
include "converted template/header.php";
include "converted template/menu.php";
echo '<div id="site_content">';
// The sidebar has been removed for the new layout
echo '<div id="content">';
echo '<div class="card">'; 
?>

<h1>Booking Details View</h1>

<p>
    <h2>
        <a href="CurrentBookings.php">[Return to the Bookings listing]</a>
        <a href="index.php">[Return to the main page]</a>
    </h2>
</p>

<?php
include "config.php";
$DBC = mysqli_connect("127.0.0.1", DBUSER, DBPASSWORD, DBDATABASE);

if (mysqli_connect_errno()) {
    echo "<h2>Error: Unable to connect to MySQL.</h2>";
    exit;
}

// Clean function
function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Check for booking ID
$id = $_GET['id'] ?? 0;
if (empty($id) || !is_numeric($id)) {
    echo "<h2>Invalid Booking ID</h2>";
    exit;
}

// ✅ Query with correct column names
$query = "SELECT b.bookingID, r.roomname, b.checkindate, b.checkoutdate, c.firstname, c.lastname, b.contactNumber, b.bookingExtras, b.roomReview
          FROM booking b
          JOIN room r ON b.roomID = r.roomID
          JOIN customer c ON b.customerID = c.customerID
          WHERE b.bookingID = $id";

$result = mysqli_query($DBC, $query);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo "<fieldset>";
    echo "<legend>Booking detail #{$row['bookingID']}</legend>";
    echo "<p>Room name:<br> {$row['roomname']}</p>";
    echo "<p>Check-in date:<br> {$row['checkindate']}</p>";
    echo "<p>Check-out date:<br> {$row['checkoutdate']}</p>";
    echo "<p>Customer name:<br> {$row['firstname']} {$row['lastname']}</p>";
    echo "<p>Contact number:<br> {$row['contactNumber']}</p>";
    echo "<p>Extras:<br> ".(!empty($row['bookingExtras']) ? $row['bookingExtras'] : "None")."</p>";
    echo "<p>Room review:<br> ".(!empty($row['roomReview']) ? $row['roomReview'] : "None")."</p>";
    echo "</fieldset>";
} else {
    echo "<h2>Booking not found</h2>";
}

mysqli_close($DBC);
?>

<?php
echo '</div>'; //end card
echo '</div></div>';
include "converted template/footer.php";
?>