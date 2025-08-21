<?php
include('db.php');
session_start();
$errors = [];
$sid = $_SESSION['id'];
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assuming you have a function to validate and sanitize inputs
    function validate_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    // Validate and sanitize form data
    $name = validate_input($_POST['name']);
    $email = validate_input($_POST['email']);
    $department = validate_input($_POST['department']);
    $aboutme = validate_input($_POST['aboutme']);
    $completeproj = validate_input($_POST['completeproj']);
    $interests = validate_input($_POST['interests']);
    $publication = validate_input($_POST['publication']);
    // You may want to add additional validation for other fields

    // File upload handling
    $profilePicPath = ''; // Default value
    if ($_FILES['profilePic']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/'; // Change this to your desired upload directory
        $uploadFile = $uploadDir . basename($_FILES['profilePic']['name']);
        if (move_uploaded_file($_FILES['profilePic']['tmp_name'], $uploadFile)) {
            $profilePicPath = $uploadFile;
        } else {
            // Handle file upload error
            $errors[] = "Error uploading file.";
        }
    }

    // If there are no errors, proceed with database insertion
    if (empty($errors)) {
        // Insert data into the database
        $query = "INSERT INTO students (name,sid, email, department, aboutme, completeproj, interests, publication, profilePic) 
                  VALUES ('$name', '$sid', '$email', '$department', '$aboutme', '$completeproj', '$interests', '$publication', '$profilePicPath')";

        if (mysqli_query($conn, $query)) {
            // Insertion successful, you can redirect or display a success message
            echo "Insertion successful!";
        } else {
            // Insertion failed, handle the error
            echo "Error: " . $query . "<br>" . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            /* max-width: 800px; */
            margin: auto;
            flex-grow: 1;
            margin-top: 120px;
        }

        form {
            display: grid;
            gap: 20px;
        }

        label {
            font-weight: bold;
        }

        input, textarea {
            width: 60%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        button {
            padding: 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #007bff;
        }

        .alert {
            margin-top: 20px;
        }

        nav {
            background-color: #007bff;
            padding: 10px 0;
        }

        nav a {
            color: #fff;
            margin-right: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        input#name {
             width: 70%;
        }
    input#id {
    width: 70%;
    }
        input#email {
    width: 70%;
        }
        input#department {
    width: 70%;
        }
        textarea#aboutme {
    width: 70%;
    height: 80px;
        }
        input#completeproj {
    width: 70%;
        }
        textarea#interests {
    width: 70%;
    height: 80px;
        }
        input#publication {
    width: 70%;
        }

    </style>
</head>
<body>

      
<body>

<div class="container">
    <form method="post" action="" enctype="multipart/form-data">
     
        <h2>Create Student Profile</h2>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" class="form-control" required>

        <label for="id">ID:</label>
        <input type="text" id="id" name="id" class="form-control" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" required>

        <label for="department">Department:</label>
        <input type="text" id="department" name="department" class="form-control" required>

        <label for="aboutme">About me:</label>
        <textarea id="aboutme" name="aboutme" class="form-control" required></textarea>

        <label for="completeproj">Completed Project:</label>
        <input type="text" id="completeproj" name="completeproj" class="form-control" required>

        <label for="interests">Interests:</label>
        <textarea id="interests" name="interests" rows="4" class="form-control" required></textarea>
       
        <label for="publication">Publication:</label>
        <input type="text" id="publication" name="publication" class="form-control" required>

        <label for="profilePic">Profile Picture:</label>
        <input type="file" id="profilePic" name="profilePic" accept="image/*" class="form-control-file" required>

        <button type="submit" class="btn btn-primary">Create Profile</button>
    </form>
   
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>

   
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
<?php include('navbar.php'); ?>


</body>
</html>
