<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['matric'])){
    $matric = $_GET['matric'];
    $conn = mysqli_connect("localhost", "root", "", "Lab_5b");

    if(!$conn){
        die("Connection failed: " . mysqli_connect_error());
    }

    // Delete user
    $sql = "DELETE FROM users WHERE matric='$matric'";
    mysqli_query($conn, $sql);

    mysqli_close($conn);

    header("Location: display_users.php");
    exit();
} else {
    header("Location: display_users.php");
    exit();
}
?>
