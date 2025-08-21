
<?php
include('db.php');
 

// Start the session
session_start();

// Check if the student ID is available in the session
if (isset($_SESSION['id'])) {
    // Retrieve the student ID from the session
    $studentID = $_SESSION['id'];

    // Fetch student data from the database
    $query = "SELECT * FROM students WHERE sid = $studentID";
    $result = mysqli_query($conn, $query);

    // Check if the query was successful
    if ($result) {
        // Check if data was found
        if (mysqli_num_rows($result) > 0) {
            // Fetch the data as an associative array
            $studentData = mysqli_fetch_assoc($result);

            // Extract data from the associative array
            $name = $studentData['name'];
            $email = $studentData['email'];
            $department = $studentData['department'];
            $aboutme = $studentData['aboutme'];
            $completeproj = $studentData['completeproj'];
            $publication = $studentData['publication'];
            $profilePic = $studentData['profilePic'];
        } else {
            // Handle case when no data is found
            $errorMessage = "Student data not found!";
        }

        // Close the result set
        mysqli_free_result($result);
    } else {
        // Handle query error
        $errorMessage = "Error: " . $query . "<br>" . mysqli_error($conn);
    }
} else {
    // Handle case when the student ID is not in the session
    $errorMessage = "Student ID not found in the session!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
          integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        body {
            color: #6F8BA4;
            margin-top: 20px;
        }

        .section {
            padding: 100px 0;
            position: relative;
        }

        .gray-bg {
            background-color: #f5f5f5;
        }

        img {
            max-width: 100%;
        }

        /* About Me 
        ---------------------*/
        .about-text h3 {
            font-size: 45px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        @media (max-width: 767px) {
            .about-text h3 {
                font-size: 35px;
            }
        }

        .about-text h6 {
            font-weight: 600;
            margin-bottom: 15px;
        }

        @media (max-width: 767px) {
            .about-text h6 {
                font-size: 18px;
            }
        }

        .about-text p {
            font-size: 18px;
            max-width: 450px;
        }

        .about-list {
            padding-top: 10px;
        }

        .about-list label {
            color: #20247b;
            font-weight: 600;
            width: 88px;
            margin: 0;
            position: relative;
        }

        .about-list label:after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            right: 11px;
            width: 1px;
            height: 12px;
            background: #20247b;
            -moz-transform: rotate(15deg);
            -o-transform: rotate(15deg);
            -ms-transform: rotate(15deg);
            -webkit-transform: rotate(15deg);
            transform: rotate(15deg);
            margin: auto;
            opacity: 0.5;
        }

        .about-list p {
            margin: 0;
            font-size: 15px;
        }

        @media (max-width: 991px) {
            .about-avatar {
                margin-top: 30px;
            }
        }

        .about-section .counter {
            padding: 22px 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 30px rgba(31, 45, 61, 0.125);
        }

        .about-section .counter .count-data {
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .about-section .counter .count {
            font-weight: 700;
            color: #20247b;
            margin: 0 0 5px;
        }

        .about-section .counter p {
            font-weight: 600;
            margin: 0;
        }

        mark {
            background-image: linear-gradient(rgba(252, 83, 86, 0.6), rgba(252, 83, 86, 0.6));
            background-size: 100% 3px;
            background-repeat: no-repeat;
            background-position: 0 bottom;
            background-color: transparent;
            padding: 0;
            color: currentColor;
        }

        .theme-color {
            color: #fc5356;
        }

        .dark-color {
            color: #20247b;
        }
    </style>
</head>
<body>
    

<section class="section about-section gray-bg" id="about">
    <div class="container">
        <?php if (isset($errorMessage)) { ?>
            <p><?php echo $errorMessage; ?></p>
        <?php } else { ?>
            <div class="row align-items-center flex-row-reverse">
                <div class="col-lg-6">
                    <div class="about-text go-to">
                        <h3 class="dark-color">About Me</h3>
                       
                        <p><?php echo $aboutme; ?></p>
                        <div class="row about-list">
                            <div class="col-md-6">
                                <h5 class="dark-color">Name: <?php echo $name; ?></h5>
                                <h5 class="dark-color">Email: <?php echo $email; ?></h5>
                                <h5 class="dark-color">Department: <?php echo $department; ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-avatar">
                        <img src="<?php echo $profilePic; ?>" title="" alt="">
                    </div>
                </div>
            </div>
            <div class="counter">
                <div class="row">
                    <div class="col-6 col-lg-3">
                        <div class="count-data text-center">
                            <h6 class="count h2" data-to="150" data-speed="150"><?php echo $publication; ?></h6>
                            <p class="m-0px font-w-600">Publication</p>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="count-data text-center">
                            <h6 class="count h2" data-to="190" data-speed="190"><?php echo $completeproj; ?></h6>
                            <p class="m-0px font-w-600">Project Updated</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>
    

</body>
</html>
