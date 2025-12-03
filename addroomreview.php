<?php
include "converted template/header.php";
include "converted template/menu.php";
echo '<div id="site_content">';
// The sidebar has been removed for the new layout
echo '<div id="content">';
echo '<div class="card">'; 
?>

<h1>Edit/Add Room Review</h1>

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

// Validate booking ID
$id = $_GET['id'] ?? 0;
if (empty($id) || !is_numeric($id)) {
    echo "<h2>Invalid Booking ID</h2>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $review = cleanInput($_POST['review']);
    $updateQuery = "UPDATE booking SET roomReview=? WHERE bookingID=?";
    $stmt = mysqli_prepare($DBC, $updateQuery);
    mysqli_stmt_bind_param($stmt, 'si', $review, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<h2>Room review updated!</h2>";
    echo "<p><a href='CurrentBookings.php'>[Return to Bookings listing]</a></p>";
    mysqli_close($DBC);
    exit;
}

// Fetch existing review
$query = "SELECT b.bookingID, b.roomReview, CONCAT(c.firstname, ' ', c.lastname) as customer
          FROM booking b
          JOIN customer c ON b.customerID = c.customerID
          WHERE b.bookingID = $id";
$result = mysqli_query($DBC, $query);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
?>

<p><strong>Booking for: <?php echo $row['customer']; ?></strong></p>

<form method="POST" action="">
    <label for="review">Room review:</label><br>
    <textarea name="review" id="review" rows="5" cols="40"><?php echo htmlspecialchars($row['roomReview']); ?></textarea><br><br>
    <input type="submit" value="Update Review">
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