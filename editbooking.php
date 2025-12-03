<?php
include "converted template/header.php";
include "converted template/menu.php";
echo '<div id="site_content">';
// The sidebar has been removed for the new layout
echo '<div id="content">';
echo '<div class="card">'; 
?>

<h2><strong>Edit a Booking</strong></h2>

<p>
    <h2><a href="CurrentBookings.php">[Return to the Bookings listing]</a>
        <a href="index.php">[Return to the main page]</a></h2>
</p>

<?php
include "config.php";
$DBC = mysqli_connect("127.0.0.1", DBUSER, DBPASSWORD, DBDATABASE);
if (mysqli_connect_errno()) {
    echo "<h2>Error: Unable to connect to MySQL.</h2>";
    exit;
}

function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Check for booking ID
$id = $_GET['id'] ?? 0;
if (empty($id) || !is_numeric($id)) {
    echo "<h2>Invalid Booking ID</h2>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $roomID = cleanInput($_POST['roomID']);
    $checkin = cleanInput($_POST['checkin']);
    $checkout = cleanInput($_POST['checkout']);
    $contact = cleanInput($_POST['contact']);
    $extras = cleanInput($_POST['extras']);
    $review = cleanInput($_POST['review']);

    $updateQuery = "UPDATE booking SET roomID=?, checkindate=?, checkoutdate=?, contactNumber=?, bookingExtras=?, roomReview=? WHERE bookingID=?";
    $stmt = mysqli_prepare($DBC, $updateQuery);
    mysqli_stmt_bind_param($stmt, 'isssssi', $roomID, $checkin, $checkout, $contact, $extras, $review, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<h2>Booking updated successfully!</h2>";
    echo "<p><a href='CurrentBookings.php'>[Return to Bookings listing]</a></p>";
    mysqli_close($DBC);
    exit;
}

// Get booking details for display
$query = "SELECT b.*, CONCAT(r.roomname, ', ', r.roomtype, ', ', r.beds) as roominfo, r.roomID, c.firstname, c.lastname
          FROM booking b
          JOIN room r ON b.roomID = r.roomID
          JOIN customer c ON b.customerID = c.customerID
          WHERE b.bookingID = $id";
$result = mysqli_query($DBC, $query);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
?>

<p><strong>Booking made for <?php echo "{$row['firstname']} {$row['lastname']}"; ?></strong></p>

<form method="POST" action="">
    <label>Room (name, type, beds):</label>
    <select name="roomID" required>
        <?php
        $roomsQuery = "SELECT roomID, CONCAT(roomname, ', ', roomtype, ', ', beds) as roominfo FROM room";
        $roomsResult = mysqli_query($DBC, $roomsQuery);
        while ($room = mysqli_fetch_assoc($roomsResult)) {
            $selected = ($room['roomID'] == $row['roomID']) ? "selected" : "";
            echo "<option value='{$room['roomID']}' $selected>{$room['roominfo']}</option>";
        }
        ?>
    </select><br><br>

    <label>Check-in date:</label>
    <input type="text" id="checkin" name="checkin" required value="<?php echo $row['checkindate']; ?>"><br><br>

    <label>Check-out date:</label>
    <input type="text" id="checkout" name="checkout" required value="<?php echo $row['checkoutdate']; ?>"><br><br>

    <label for="contact">Contact number:</label>
    <input type="tel" id="contact" name="contact" required
           placeholder="(123) 456-7890"
           title="Enter phone number in this format: (123) 456-7890"
           value="<?php echo $row['contactNumber']; ?>"><br><br>

    <label>Booking extras:</label><br>
    <textarea name="extras" rows="5" cols="30"><?php echo htmlspecialchars($row['bookingExtras']); ?></textarea><br><br>

    <label>Room review:</label><br>
    <textarea name="review" rows="5" cols="30"><?php echo htmlspecialchars($row['roomReview']); ?></textarea><br><br>

    <input type="submit" value="Update">
    <a href="CurrentBookings.php">[Cancel]</a>
</form>

<?php
} else {
    echo "<h2>Booking not found.</h2>";
}
mysqli_close($DBC);
?>

<?php
echo '</div>'; //end card
echo '</div></div>';
include "converted template/footer.php";
?>