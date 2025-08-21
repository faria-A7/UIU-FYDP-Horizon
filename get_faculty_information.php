<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $facultyId = $_GET['id'];

    // Fetch faculty information
    $facultyQuery = "SELECT * FROM faculty WHERE id = $facultyId";
    $facultyResult = mysqli_query($conn, $facultyQuery);

    if ($facultyResult) {
        $facultyData = mysqli_fetch_assoc($facultyResult);

        // Fetch tprofile information
        $tprofileQuery = "SELECT * FROM tprofile WHERE tid = $facultyId";
        $tprofileResult = mysqli_query($conn, $tprofileQuery);

        if ($tprofileResult) {
            $tprofileData = mysqli_fetch_assoc($tprofileResult);

            // Combine faculty and tprofile data into a single array
            $resultData = array(
                'facultyData' => $facultyData,
                'tprofileData' => $tprofileData
            );

            // Return the result as JSON
            header('Content-Type: application/json');
            echo json_encode($resultData);
        } else {
            $error = mysqli_error($conn);
            echo json_encode(array('error' => "Error fetching tprofile information: $error"));
        }
    } else {
        $error = mysqli_error($conn);
        echo json_encode(array('error' => "Error fetching faculty information: $error"));
    }

    mysqli_close($conn);
} else {
    // Handle invalid request
    echo json_encode(array('error' => 'Invalid request'));
}
?>
