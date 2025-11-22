<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "Lab_5b");

$matric = $_GET['matric'];

$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>

    <style>
        body {
            font-family: sans-serif;
            background-color: #DCD0FF;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0;
        }

        .container {
            background-color: #C8C4DF;
            padding: 30px 40px;
            border-radius: 10px;
            width: 450px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input[type=text] {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #967BB6;
            border-radius: 5px;
        }

        .btn-container {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 20px; 
        }

        input[type=submit] {
            background-color: #967BB6;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
        }

        input[type=submit]:hover {
            opacity: 0.7;
        }

        .cancel-btn {
            padding: 8px 16px;
            border: 2px solid #5A3D87;
            background: white;
            color: #5A3D87;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .cancel-btn:hover {
            background: #8366a5ff;
            color: white;
        }

        .cancel-btn:link {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update User</h2>

        <form method="post" action="">
            <label>Matric</label>
            <input type="text" name="matric" value="<?php echo $row['matric']; ?>" readonly>

            <label>Name</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>">

            <label>Access Level</label>
            <input type="text" name="accessLevel" value="<?php echo $row['role']; ?>">

            <div class="btn-container">
                <input type="submit" name="update" value="Update">
                <a href="display_users.php" class="cancel-btn">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>

<?php
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $level = $_POST['accessLevel'];

    $update = "UPDATE users SET name='$name', role='$level' WHERE matric='$matric'";
    mysqli_query($conn, $update);

    header("Location: display_users.php");
    exit();
}
?>
