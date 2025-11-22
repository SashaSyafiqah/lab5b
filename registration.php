<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>

    <style>
        body {
            font-family: sans-serif;
            background-color: #DCD0FF;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #C8C4DF;
            padding: 20px 40px;
            border-radius: 10px;
            width: 400px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border: 1px solid #B09FCA;
            border-radius: 5px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        p { text-align: center; 
            color: green; 
            font-weight: bold; 
        }

        input[type="submit"] {
            background-color: #967BB6;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
        }

        .login {
            text-align: center;
            margin-top: 15px;
        }

        .login a {
            color: #9D00FF;
            text-decoration: none;
        }

        .login a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">

        <h2>User Registration</h2>

        <form method="post" action="">

            Matric: <input type="text" name="matric" required><br><br>
            Name: <input type="text" name="name" required><br><br>
            Password: <input type="password" name="password" required><br><br>
            Role: 
            <select name="role" required>
                <option value="">Please select</option>
                <option value="lecturer">lecturer</option>
                <option value="student">student</option>
            </select><br><br>
            <input type="submit" name="submit" value="Submit">
        </form>

        <h5 class="login">
            Already have an account? <a href="login.php">Login here</a>
        </h5>

        <?php
        if(isset($_POST['submit'])){
            // Database connection
            $conn = mysqli_connect("localhost", "root", "", "Lab_5b");

            if(!$conn){
                die("Connection failed: " . mysqli_connect_error());
            }

            // Get form data
            $matric = $_POST['matric'];
            $name = $_POST['name'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
            $role = $_POST['role'];

            // Insert into database
            $sql = "INSERT INTO users (matric, name, password, role) VALUES ('$matric', '$name', '$password', '$role')";

            if(mysqli_query($conn, $sql)){
                echo "<p>Registration successful!</p>";
            }

            mysqli_close($conn);
        }
        ?>
    </div>
</body>
</html>
