<?php
include "config.php";
$DBC = mysqli_connect("127.0.0.1", DBUSER, DBPASSWORD, DBDATABASE);

if (mysqli_connect_errno()) {
    echo json_encode(["error" => "Unable to connect to database!"]);
    exit;
}

function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

header('Content-Type: application/json'); // Set header for JSON response

if (isset($_GET['start']) && isset($_GET['end'])) {
    $start = mysqli_real_escape_string($DBC, cleanInput($_GET['start']));
    $end = mysqli_real_escape_string($DBC, cleanInput($_GET['end']));

    $availabilityQuery = "
        SELECT roomID, roomname, roomtype, beds FROM room WHERE roomID NOT IN (
            SELECT roomID FROM booking
            WHERE ('$start' < checkoutDate) AND ('$end' > checkinDate)
        )
    ";
    $availResult = mysqli_query($DBC, $availabilityQuery);

    $rooms = [];
    if (mysqli_num_rows($availResult) > 0) {
        while ($row = mysqli_fetch_assoc($availResult)) {
            $rooms[] = $row;
        }
    }
    echo json_encode($rooms);
} else {
    echo json_encode(["error" => "Please provide start and end dates."]);
}

mysqli_close($DBC);
?>