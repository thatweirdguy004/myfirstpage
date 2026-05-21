<?php
include "conn.php";
if (!isset($_SESSION['email']) || $_SESSION['bulldog'] != 1) {
    header("Location: index1.php");
    exit();
}
try {
    if (isset($_POST['submit'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (empty($username) || empty($email) || empty($password)) {
            echo "<script> alert('All fields are required.');</script>";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert('Invalid email format.');</script>";
        } else {
            // CHECK IF EMAIL EXISTS
            $stmtEmail = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmtEmail->execute([$email]);
            $emailExists = $stmtEmail->fetch(PDO::FETCH_ASSOC);

            if ($emailExists) {
                echo "<script>alert('Email already exists!');</script>";
            } else {
                // INSERT USER
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO users (username, email, password, bulldog) VALUES (?, ?, ?, 1)";
                $stmtInsert = $conn->prepare($sql);
                $stmtInsert->execute([$username, $email, $hashedPassword]);

                // SUCCESS MESSAGE + REDIRECT
                echo "<script>
                        alert('Registration successful!');
                        window.location.href = 'index1.php';
                      </script>";
                exit();
            }
        }
    }
} catch (PDOException $e) {
    echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
}


$stmt=$conn->prepare("SELECT * FROM users WHERE bulldog = 1");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Create Admin</title>
     <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 200px;
            height: 100vh;
            background-color: #333;
            color: white;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #575757;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 200px;
            padding: 20px;
        }

        .logout {
            color: red;
        }
     </style>
    </head>

<body>
    <!-- SIDEBAR -->
    <?php include 'sidebar.php' ?>
    <!-- MAIN CONTENT -->
    <div class="main">
        <h1>Create New Admin</h1>

        <form method="post">
            Username: <br>
            <input type="text" name="username" required><br><br>

            Email: <br>
            <input type="email" name="email" required><br><br>

            Password: <br>
            <input type="password" name="password" required><br><br>

            Role: <br>
            <select name="bulldog" required>
                <option value="1">Admin</option>
            </select> <br><br>

            <input type="submit" name="submit" value="Create User">
        </form>
    <h2>All admins</h2>
    <table>
        <tr>
            <th>id</th>
            <th>username</th>
            <th>email</th>
                
        </tr>
        <?php
        $counter = 1;
        if (!empty ($students)){
            foreach($students as $row){
            echo "<tr>";
            echo "<td>" . $counter . "</td>";
            echo "<td>" . $row['username'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "</tr>";
             $counter ++;
        }
        } else {
            echo "<tr><td colpan = '10'> no admin found </td></tr>";
        }
        echo "<td>
                        <a href='updateadmin.php?id=".$row['id']."'>Update</a> |
                        <a href='deleteadmin.php?id=".$row['id']."'>Delete</a>
                      </td>";

                echo "</tr>";
                 $counter++;
        ?>
    </table>
</body>