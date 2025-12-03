<?php
include "converted template/header.php";
include "converted template/menu.php";
echo '<div id="site_content">';
// The sidebar has been removed for the new layout
echo '<div id="content">';
echo '<div class="card">'; 
?>

<h2><strong>Current Bookings</strong></h2>

<p>
    <h2>
        <a href="Makebooking.php">[Make a booking]</a>
        <a href="index.php">[Return to the main page]</a>
    </h2>
</p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Booking (Room, Dates)</th>
        <th>Customer</th>
        <th>Action</th>
    </tr>

<?php
include "config.php"; // DBUSER, DBPASSWORD, DBDATABASE
$DBC = mysqli_connect("127.0.0.1", DBUSER, DBPASSWORD, DBDATABASE);

if (mysqli_connect_errno()) {
    echo "<tr><td colspan='3'>Error: Unable to connect to MySQL. ".mysqli_connect_error()."</td></tr>";
    exit;
}

// Query: join booking, room, customer tables
$query = "SELECT booking.bookingID, room.roomname, booking.checkindate, booking.checkoutdate, customer.firstname, customer.lastname
          FROM booking
          JOIN room ON booking.roomID = room.roomID
          JOIN customer ON booking.customerID = customer.customerID
          ORDER BY booking.checkinDate";

$result = mysqli_query($DBC, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['roomname']}, {$row['checkindate']}, {$row['checkoutdate']}</td>";
        echo "<td>{$row['lastname']}, {$row['firstname']}</td>";
        echo "<td>";
        echo "<a href='Bookingview.php?id={$row['bookingID']}'>[view]</a> ";
        echo "<a href='editbooking.php?id={$row['bookingID']}'>[edit]</a> ";
        echo "<a href='addroomreview.php?id={$row['bookingID']}'>[manage reviews]</a> ";
        echo "<a href='deletebooking.php?id={$row['bookingID']}'>[delete]</a>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No bookings found.</td></tr>";
}

mysqli_close($DBC);
?>
</table>

<?php
echo '</div>'; //end card
echo '</div></div>';
include "converted template/footer.php";
?>