<?php
include "converted template/header.php";
include "converted template/menu.php";
echo '<div id="site_content">';
// The sidebar has been removed for the new layout
echo '<div id="content">';
echo '<div class="card">'; 
?>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
<script>
    $(function () {
        $("#checkin, #checkout, #start, #end").datepicker({ dateFormat: "yy-mm-dd" });
    });
</script>

<h2><strong>Make a Booking</strong></h2>

<p>
    <h2><a href="CurrentBookings.php">[Return to the Bookings listing]</a>
    <a href="index.php">[Return to the main page]</a></h2>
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

// Handle form submission to add a booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addBooking'])) {
    $roomID = intval($_POST['room']);
    $checkin = cleanInput($_POST['checkin']);
    $checkout = cleanInput($_POST['checkout']);
    $contact = cleanInput($_POST['contact']);
    $extras = cleanInput($_POST['extras']);
    $customerID = 1; // Replace with actual logged-in customer in production

    $insertQuery = "INSERT INTO booking (customerID, roomID, checkinDate, checkoutDate, contactNumber, bookingExtras) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($DBC, $insertQuery);
    mysqli_stmt_bind_param($stmt, 'iissss', $customerID, $roomID, $checkin, $checkout, $contact, $extras);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<h3>Booking added successfully!</h3>";
    echo "<p><a href='bookings.php'>[Return to Bookings listing]</a></p>";
}

// Fetch all rooms for the form dropdown
$roomQuery = "SELECT roomID, roomname, roomtype, beds FROM room";
$result = mysqli_query($DBC, $roomQuery);
?>

<!-- Booking Form -->
<form method="POST" action="makebooking.php">
    <label>Room (name, type, beds): </label>
    <select name="room" required>
        <option value="">-- Select Room --</option>
        <?php while ($room = mysqli_fetch_assoc($result)) {
            echo "<option value='{$room['roomID']}'>" . htmlspecialchars($room['roomname']) . ", " . htmlspecialchars($room['roomtype']) . ", {$room['beds']}</option>";
        } ?>
    </select><br><br>

    <label>Checkin date: </label>
    <input type="text" id="checkin" name="checkin" required><br><br>

    <label>Checkout date: </label>
    <input type="text" id="checkout" name="checkout" required><br><br>

    <label>Contact number: </label>
    <input type="tel" id="contact" name="contact" required>
           <br><br>

    <label>Booking extras:</label>
    <textarea name="extras" rows="5" cols="40" required></textarea><br><br>

    <button type="submit" name="addBooking">Add Booking</button>
    <a href="CurrentBookings.php">[Cancel]</a>
</form>

<hr>

<h3>Search for Room Availability</h3>
<form id="availabilitySearchForm">
    <label>Start date: </label>
    <input type="text" id="start" name="start" required>

    <label>End date: </label>
    <input type="text" id="end" name="end" required>

    <button type="submit">Search Availability</button>
</form>

<div id="searchResults"></div>

<script>
$(document).ready(function() {
    $("#availabilitySearchForm").submit(function(event) {
        event.preventDefault(); // Prevent default form submission

        var startDate = $("#start").val();
        var endDate = $("#end").val();

        $.ajax({
            url: "roomsearch.php",
            type: "GET",
            data: { start: startDate, end: endDate },
            dataType: "json",
            success: function(response) {
                var resultsHtml = "";
                if (response.error) {
                    resultsHtml = "<p style='color:red;'>" + response.error + "</p>";
                } else if (response.length > 0) {
                    resultsHtml = "<h4>Rooms available from <strong>" + startDate + "</strong> to <strong>" + endDate + "</strong>:</h4>";
                    resultsHtml += "<table border='1' cellpadding='5' cellspacing='0'>";
                    resultsHtml += "<tr><th>Room #</th><th>Room Name</th><th>Room Type</th><th>Beds</th></tr>";
                    $.each(response, function(index, room) {
                        resultsHtml += "<tr>";
                        resultsHtml += "<td>" + room.roomID + "</td>";
                        resultsHtml += "<td>" + room.roomname + "</td>";
                        resultsHtml += "<td>" + room.roomtype + "</td>";
                        resultsHtml += "<td>" + room.beds + "</td>";
                        echo "</tr>";
                    });
                    resultsHtml += "</table>";
                } else {
                    resultsHtml = "<p>No rooms available for the selected dates.</p>";
                }
                $("#searchResults").html(resultsHtml);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                $("#searchResults").html("<p style='color:red;'>Error searching for availability: " + textStatus + "</p>");
            }
        });
    });
});
</script>

<?php
// The original PHP code for handling room availability search has been removed
// as it is now handled by AJAX.
mysqli_close($DBC);
?>

<?php
echo '</div>'; //end card
echo '</div></div>';
include "converted template/footer.php";
?>