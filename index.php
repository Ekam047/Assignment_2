<?php
session_start();
include "converted template/header.php";
include "converted template/menu.php";
echo '<div id="site_content">';
// The sidebar has been removed for the new layout
echo '<div id="content">';
echo '<div class="card">'; 
?>

<h1>BIT608 Web Programming</h1>
<h2>Assessment case study web application temporary launch page</h2>

<ul>
    <?php if (isset($_SESSION['loggedin'])): ?>
        <li><a href="listcustomers.php">Customer listing</a></li>
        <li><a href="listrooms.php">Rooms listing</a></li>
        <li><a href="CurrentBookings.php">Bookings listing</a></li>
        <li><a href="Logout.php">Logout</a></li>
    <?php else: ?>
        <li><a href="Login.php">Login</a></li>
    <?php endif; ?>
</ul>

<?php
echo '</div>'; //end card
echo '</div></div>';
include "converted template/footer.php";
?>