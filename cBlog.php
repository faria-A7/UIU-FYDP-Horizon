<?php
include('db.php');
$title = mysqli_real_escape_string($conn, $_POST['firstname']);
$field = mysqli_real_escape_string($conn, $_POST['country']);
$post = mysqli_real_escape_string($conn, $_POST['subject']);

$sql = "INSERT INTO `blogs` (`title`, `field`, `writes`) VALUES ('$title', '$field', '$post')";


if (mysqli_query($conn, $sql)) {
    echo "Record inserted successfully";

    header('Location: creatBlog.php');
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
