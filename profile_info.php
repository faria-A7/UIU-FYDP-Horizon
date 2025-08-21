<?php
include('db.php');

if (isset($_GET['memid'])) {
    $memid = $_GET['memid'];

    // Use prepared statement to prevent SQL injection
    $query = "SELECT * FROM `students` WHERE sid = ?";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $memid); // 's' indicates a string type
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result) {
            $studentData = mysqli_fetch_assoc($result);

            if ($studentData !== null) {
                // Display the profile information as HTML
                echo '<div>';
                echo '<h5>Member Profile</h5>';
                echo '<p><strong>Name:</strong> ' . $studentData['name'] . '</p>';
                echo '<p><strong>Email:</strong> ' . $studentData['email'] . '</p>';
                echo '<p><strong>Department:</strong> ' . $studentData['department'] . '</p>';
                echo '<p><strong>About Me:</strong> ' . $studentData['aboutme'] . '</p>';
                echo '<p><strong>Complete Projects:</strong> ' . $studentData['completeproj'] . '</p>';
                echo '<p><strong>Interests:</strong> ' . $studentData['interests'] . '</p>';
                echo '<p><strong>Publication:</strong> ' . $studentData['publication'] . '</p>';
                echo '<img src="' . $studentData['profilePic'] . '" alt="Profile Picture" style="width: 300px; height: 300px;">';
                echo '</div>';
            } else {
                // Handle case where no data is found for the given memid
                echo 'No data found for the given memid';
            }
        } else {
            // Handle error
            echo 'Unable to fetch student data: ' . mysqli_error($conn);
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        // Handle error in preparing the statement
        echo 'Error preparing the SQL statement: ' . mysqli_error($conn);
    }
} else {
    // Handle error if memid is not set in the URL
    echo 'memid not provided';
}

// Close the database connection
mysqli_close($conn);
?>
