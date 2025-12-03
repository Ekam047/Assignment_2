<?php
session_start();
include "config.php"; // Include config for DB credentials

$DBC = mysqli_connect("127.0.0.1", DBUSER, DBPASSWORD, DBDATABASE);

if (mysqli_connect_errno()) {
    echo "Error: Unable to connect to MySQL. " . mysqli_connect_error();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['username'] ?? ''; // Assuming username is email
    $password = $_POST['password'] ?? '';

    // Prepare a statement to prevent SQL injection
    $stmt = mysqli_prepare($DBC, "SELECT customerID, password FROM customer WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $customerID, $hashed_password_from_db);
        mysqli_stmt_fetch($stmt);

        if ($password == $hashed_password_from_db) {
            $_SESSION['loggedin'] = true;
            $_SESSION['customerID'] = $customerID; // Store customer ID in session
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($DBC); // Close DB connection after use

include "converted template/header.php";
include "converted template/menu.php";
echo '<div id="site_content">';
// The sidebar has been removed for the new layout
echo '<div id="content">';
echo '<div class="card">';
?>

<h1>Customer Login</h1>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" action="Login.php">
    <label>Username:</label>
    <input type="text" name="username" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Login">
</form>

<?php
echo '</div>'; //end card
echo '</div></div>';
include "converted template/footer.php";
?>