<?php
include "converted template/header.php";
include "converted template/menu.php";
echo '<div id="site_content">';
// The sidebar has been removed for the new layout
echo '<div id="content">';
echo '<div class="card">'; 
?>

<h1>Booking Preview Before Deletion</h1>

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
    echo "<h2>Unable to connect to database!</h2>";
    exit;
}

function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Check if bookingID provided
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT b.bookingID, r.roomname, b.checkindate, b.checkoutdate 
              FROM booking b 
              JOIN room r ON b.roomID = r.roomID 
              WHERE b.bookingID = $id";
    $result = mysqli_query($DBC, $query);

    if (mysqli_num_rows($result) == 1) {
        $booking = mysqli_fetch_assoc($result);

        echo "<fieldset>";
        echo "<legend>Booking #{$booking['bookingID']}</legend>";
        echo "<p>Room name:<br> " . htmlspecialchars($booking['roomname']) . "</p>";
        echo "<p>Checkin date:<br> {$booking['checkindate']}</p>";
        echo "<p>Checkout date:<br> {$booking['checkoutdate']}</p>";
        echo "</fieldset>";

        echo "<p><strong>Are you sure you want to delete this booking?</strong></p>";

        echo "<form method='POST' action='Deletebooking.php'>";
        echo "<input type='hidden' name='id' value='$id'>";
        echo "<input type='submit' name='delete' value='Delete'> ";
        echo "<a href='CurrentBookings.php'>[Cancel]</a>";
        echo "</form>";

    } else {
        echo "<h2>Booking not found!</h2>";
    }
}

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['id']);
    $deleteQuery = "DELETE FROM booking WHERE bookingID = $id LIMIT 1";
    mysqli_query($DBC, $deleteQuery);

    echo "<h3>Booking #$id deleted successfully.</h3>";
    echo "<p><a href='CurrentBookings.php'>[Return to Bookings listing]</a></p>";
}

mysqli_close($DBC);
?>

<?php
echo '</div>'; //end card
echo '</div></div>';
include "converted template/footer.php";
?>