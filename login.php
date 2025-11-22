<?php
session_start(); 

$error = ""; 

if(isset($_POST['login'])){
    $conn = mysqli_connect("localhost", "root", "", "Lab_5b");

    if(!$conn){
        die("Connection failed: " . mysqli_connect_error());
    }

    $matric = $_POST['matric'];
    $password = $_POST['password'];

    // Check if matric exists
    $sql = "SELECT * FROM users WHERE matric='$matric'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        // Verify password
        if(password_verify($password, $row['password'])){
            $_SESSION['matric'] = $matric;
            $_SESSION['name'] = $row['name'];
            header("Location: display_users.php");
            exit();
        } else {
            $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
        }
    } else {
        $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #DCD0FF;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80vh;
        }

        .container {
            background-color: #C8C4DF;
            padding: 20px 40px;
            border-radius: 10px;
            width: 400px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border: 1px solid #B09FCA;
            border-radius: 5px;
        }

        input[type="submit"] {
            background-color: #967BB6;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        p.error {
            color: red;
            text-align: center;
            font-weight: bold;
        }

        .register {
            text-align: center;
            margin-top: 15px;
        }

        .error a, .register a {
            color: #9D00FF;
            text-decoration: none;
        }

        .error a:hover, .register a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>

        <form method="post" action="">
            Matric: <input type="text" name="matric" required>
            Password: <input type="password" name="password" required>
            <input type="submit" name="login" value="Login">
        </form>

        <?php if($error != "") echo "<p class='error'>$error</p>"; ?>

        <div class="register">
            <p><a href="registration.php">Register</a> here if you have not.</p>
        </div>
    </div>
</body>
</html>
