<?php
include('db.php');

if (isset($_GET['memid'])) {
    $memid = $_GET['memid'];

    $query = "SELECT * FROM `students` WHERE sid = $memid";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $studentData = mysqli_fetch_assoc($result);

        // Return student data as JSON
        header('Content-Type: application/json');
        echo json_encode($studentData);
    } else {
        // Handle error
        echo json_encode(['error' => 'Unable to fetch student data']);
    }
} else {
    // Handle error if memid is not set in the URL
    echo json_encode(['error' => 'memid not provided']);
}

mysqli_close($conn);
?>
