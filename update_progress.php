<?php
include('db.php');

$gid = $_POST['gid'];
$valueChange = $_POST['valueChange'];

// Check if the progress record for the group exists
$selectQuery = "SELECT * FROM progress WHERE gid = '$gid'";
$result = mysqli_query($conn, $selectQuery);

if (mysqli_num_rows($result) == 0) {
    // If the progress record doesn't exist, insert with an initial value of 10
    $insertQuery = "INSERT INTO progress (gid, value) VALUES ('$gid', '$valueChange')";
    mysqli_query($conn, $insertQuery);
} else {
    // If the progress record exists, update the value based on the direction of change
    $row = mysqli_fetch_assoc($result);
    $currentProgress = $row['value'];

    $newProgress = $currentProgress + $valueChange;

    $updateQuery = "UPDATE progress SET value = '$newProgress' WHERE gid = '$gid'";
    mysqli_query($conn, $updateQuery);

    echo 'Progress updated successfully';
}
?>
