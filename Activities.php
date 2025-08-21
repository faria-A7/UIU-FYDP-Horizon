<?php
session_start();
include('db.php');

// Assuming $_SESSION['id'] contains the user's ID
if (isset($_SESSION['id'])) {
    $userId = $_SESSION['id'];

    // Fetch faculty information
    $facultyQuery = "SELECT * FROM faculty WHERE id = $userId";
    $facultyResult = mysqli_query($conn, $facultyQuery);

    if ($facultyResult) {
        $facultyData = mysqli_fetch_assoc($facultyResult);

        // Fetch tprofile information
        $tprofileQuery = "SELECT * FROM tprofile WHERE tid = $userId";
        $tprofileResult = mysqli_query($conn, $tprofileQuery);

        if ($tprofileResult) {
            $tprofileData = mysqli_fetch_assoc($tprofileResult);
        } else {
            echo "Error fetching tprofile information: " . mysqli_error($conn);
        }
    } else {
        echo "Error fetching faculty information: " . mysqli_error($conn);
    }

    // Fetch activities from tprofile
    $activitiesQuery = "SELECT * FROM tprofile WHERE tid = $userId";
    $activitiesResult = mysqli_query($conn, $activitiesQuery);

    if ($activitiesResult) {
        $activitiesData = mysqli_fetch_assoc($activitiesResult);
    } else {
        echo "Error fetching activities information: " . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    // Handle the case where the session ID is not set
    header("Location: login.php"); // Redirect to login page or another appropriate page
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UIU Fydp Horizon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        /* Custom CSS for table design */
        .table th, .table td {
            text-align: center;
        }
        .navbar-custom {
            background-color: #3498db; /* Change this color to your desired navbar color */
        }
        .navbar-brand {
            text-align: center;
            width: 100%;
            color: #ffffff; /* Change this color to your desired text color */
        }
        body {
            background-color: #D6D7D7;
            margin: 0;
            padding: 0;
        }
        .container {
            background-color: #ffffff; /* Change this color to your desired container background color */
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .box {
            height: 1100px;
            width: 1000px;
            background-color: white;
            margin-left: 250px;
        }

        .box1 {
            display: flex;
            margin-left: 50px;
            margin-top: 50px;
        }

        .fimg {
            margin-top: 50px;
            width: 200px; /* Set the desired width for the image */
            height: auto;
        }

        .info {
            margin-top: 100px;
            margin-left: 100px;
        }

        .navvButton {
            flex: 1;
            padding: 15px;
            border: none;
            cursor: pointer;
            background-color: #d8dadb;
            color: black;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s;
            width: 235px;
            margin-left: 10px;
        }

        .navvButton:hover {
            background-color: orange;
        }

        .part2 {
            margin-top: 50px;
            margin-left: 50px;
            margin-right: 50px;
        }

        .linebox {
            height: 10px;
            width: 100%;
            background-color: #3498db;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark navbar-custom fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="#"><h3>UIU Fydp Horizon</h3></a>
            <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Menu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav flex-grow-1 ps-3">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Home</a>
                            <a class="nav-link active" aria-current="page" href="#">Publish Paper</a>
                            <a class="nav-link active" aria-current="page" href="#">Mentors</a>
                            <a class="nav-link active" aria-current="page" href="#">Notifications</a>
                            <a class="nav-link active" aria-current="page" href="#">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <br><br><br><br>

    <div class="box">
        <div class="box1">
            <?php if (!empty($tprofileData['image_path'])) : ?>
                <img class="fimg" src="<?php echo $tprofileData['image_path']; ?>" alt="Profile Image">
            <?php endif; ?>
            <div class="info">
                <h4><?php echo $facultyData['name']; ?></h4>
                <p><?php echo $facultyData['field']; ?></p>
                <p>Email: <?php echo $facultyData['email']; ?></p>
            </div>
        </div>
        <br>
        <div class="linebox"></div>
        <nav class="navbarb">
            <a href="viewprofile.php">
                <button id="nazmulBtn" class="navvButton active">Biography</button>
            </a>
            <a href="Education.php?id=<?php echo $userId; ?>">
                <button class="navvButton active">Education</button>
            </a>
            <a href="Activities.php?id=<?php echo $userId; ?>">
                <button class="navvButton active">Activities</button>
            </a>
            <a href="Publications.php?id=<?php echo $userId; ?>">
                <button class="navvButton active">Publications</button>
            </a>
        </nav>
        <div class="part2">
            <p><?php echo $tprofileData['activities']; ?></p>
        </div>
    </div>
    <br><br><br><br><br><br>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
