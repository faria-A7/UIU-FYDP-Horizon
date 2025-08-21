<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the teacher ID from the session
    $teacherID = $_SESSION['id'];

    // Retrieve form data
    $biography = $_POST['teacherName'];
    $education = $_POST['teacherSubject'];
    $activities = $_POST['txt'];
    $publication = $_POST['others'];

    // File upload handling
    if (isset($_FILES["filename"]) && !empty($_FILES["filename"]["name"])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["filename"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["filename"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
        } else {
            $uploadOk = 0;
        }

        // Check file size
        if ($_FILES["filename"]["size"] > 500000) {
            $uploadOk = 0;
        }

        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
            && $imageFileType != "gif") {
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        } else {
            if (move_uploaded_file($_FILES["filename"]["tmp_name"], $target_file)) {
                // Insert data into tprofile table
                $sql = "INSERT INTO tprofile (tid, biography, education, activities, publication, image_path) 
                        VALUES ('$teacherID', '$biography', '$education', '$activities', '$publication', '$target_file')";

                if (mysqli_query($conn, $sql)) {
                    
                    header("Location: tHome.php");
                    exit();
                } else {
                    echo "Error updating record: " . mysqli_error($conn);
                }
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        echo "Please select a file to upload.";
    }

    mysqli_close($conn);
}
?>
