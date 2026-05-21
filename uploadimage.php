<?php
include "conn2.php";

// SESSION GUARD
if(!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

try {
    if(isset($_POST['upload'])) {

        // CHECK IF FILE WAS UPLOADED
        if(empty($_FILES['image']['name'])) {
            echo "<script>alert('Please select an image!');</script>";
        } else {

            $file = $_FILES['image'];
            $fileName = $file['name'];
            $fileTmp = $file['tmp_name'];
            $fileSize = $file['size'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            // ALLOWED FILE TYPES
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
             $check = getimagesize($_FILES["image"]["tmp_name"]);
        $allowed = array("jpg", "jpeg", "png", "gif");
        
        $maxsize = 5 * 1024 * 1024; // 5MB
     
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        $allowed = array("jpg", "jpeg", "png", "gif");
        
        $maxsize = 5 * 1024 * 1024; // 5MB
     

            if(!in_array($fileExt, $allowedTypes)) {
                echo "<script>alert('Only JPG, JPEG, PNG and GIF allowed!');</script>";
            }
            elseif($fileSize > 2000000) {
                echo "<script>alert('File size must be under 2MB!');</script>";
            }
            else {
                // CREATE UPLOADS FOLDER IF IT DOESN'T EXIST
                if(!is_dir("uploads")) {
                    mkdir("uploads", 0777, true);
                }

                // CREATE UNIQUE FILE NAME TO AVOID CONFLICTS
                $newFileName = time() . "_" . basename($fileName);
                $uploadPath = "uploads/" . $newFileName;

                // MOVE FILE TO UPLOADS FOLDER
                if(move_uploaded_file($fileTmp, $uploadPath)) {

                    // SAVE PATH TO DATABASE
                    $sql = "UPDATE student_info SET image = ? WHERE email = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$uploadPath, $_SESSION['email']]);

                    echo "<script>
                            alert('Image uploaded successfully!');
                            window.location.href = 'myprofile.php';
                          </script>";
                    exit();
                } else {
                    echo "<script>alert('Upload failed! Check folder permissions.');</script>";
                }
            }
        }
    }
    
} catch(PDOException $e) {
    echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Image</title>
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


</body>
</html>
<!-- SIDEBAR -->
<?php include 'studentsidebar.php'; ?>

<!-- MAIN CONTENT -->
<div class="main">
    <h1>Upload Profile Image</h1>

    <form method="POST" enctype="multipart/form-data">

        <label>Select Image:</label><br>
        <input type="file" name="image" accept="image/*" required><br><br>


        <input type="submit" name="upload" value="Upload Image">

    </form>

    <br>
    <a href="myprofile.php">← Back to Profile</a>
</div>

</body>
</html>