<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #DCD0FF;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .container {
            background-color: #C8C4DF;
            padding: 20px 40px;
            border-radius: 10px;
            width: 600px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 5px;
        }

        td {
            padding: 12px 15px;
            border: 1px solid #B09FCA;
            text-align: center;
        }

        th {
            background-color: #967BB6;
            color: white;
            padding: 12px 15px;
            border: 1px solid #B09FCA;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #E6E0F0;
        }

        a {
            color: #5A3D87;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        a.action-btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: bold;
        }

        .update-btn {
            background-color: #967BB6;
            color: white;
        }

        .delete-btn {
            background-color: white;
            color: #5A3D87;
            border: 2px solid #5A3D87;
        }

        .update-btn:hover {
            opacity: 0.7;
        }

        .delete-btn:hover {
            background: #8366a5ff;
            color: white;
        }

        .update-btn:link,
        .delete-btn:link {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Users List</h2>

        <table>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>

            <?php
            // Connect to the database
            $conn = mysqli_connect("localhost", "root", "", "Lab_5b");

            if(!$conn){
                die("Connection failed: " . mysqli_connect_error());
            }

            // Select matric, name, role (Level) from users table
            $sql = "SELECT matric, name, role FROM users";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>";
                    echo "<td>" . $row['matric'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['role'] . "</td>";
                    echo "<td>
                            <a class='action-btn update-btn' href='update_user.php?matric=" . $row['matric'] . "'>Update</a>
                            <a class='action-btn delete-btn' href='delete_user.php?matric=" . $row['matric'] . "' 
                                onclick='return confirm(\"Are you sure you want to delete this user?\");'>Delete</a>
                          </td>";

                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No users found</td></tr>";
            }

            mysqli_close($conn);
            ?>
        </table>
    </div>
</body>
</html>
