<?php
include('db.php');

session_start();
include('db.php');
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
     
        .navbar-custom {
            background-color: #42b1fa; /* Change this color to your desired navbar color */
        }
        .navbar-brand {
            text-align: center;
            width: 100%;
            color: #ffffff; /* Change this color to your desired text color */
        }
        body {
            background-color: #f8f9fa; /* Change this color to your desired background color */
        }
        .container {
            background-color: #ffffff; /* Change this color to your desired container background color */
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .d-flex{
            margin-left: 850px;
        }
        .table th, .table td {
            text-align: center;
            font-size: 14px;
            padding: 10px;
        }

        .table th {
            background-color: #007bff;
            color: #fff;
        }

        .table tbody tr:hover {
            background-color: #f0f0f0;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table-wrapper {
            max-height: 400px;
            overflow-y: auto;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        /* Additional style for modal content */
        .modal-body {
            font-size: 16px;
        }

   

    h3 {
        margin: 0;
        font-size: 2rem;
        font-weight: bold;
        color: #ffffff;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        letter-spacing: 2px;
    }
    .navbar-brand img {
    height: 80px; /* Adjust the height of the logo */
    width: 100px; /* Adjust the width of the logo */
    margin-right: 10px; /* Adjust the margin between the logo and text */
}
/* img.d-inline-block.align-text-top {
    margin-right: 65%;
    margin-top: 10px;
}
a.navbar-brand {
    margin-top: -50px;
    
} */

    </style>
</head>
<body>
    <!-- <nav class="navbar navbar-dark navbar-custom fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <img src="img/uiu_logo.png" alt="hello" height="70" width="100" class="d-inline-block align-text-top">

            <a class="navbar-brand" href="#"><h3>UIU Fydp Horizon</h3></a> -->

            <!-- Updated search form -->
            <!-- <form class="d-flex">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" id="searchInput">
            </form>

            <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Menu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav flex-grow-1 ps-3">
                      
                             <li class="nav-item">
                             <a class="nav-link active" aria-current="page" href="tHome.php">Home</a>
                             <a class="nav-link active" aria-current="page" href="mentorinfo.php">Update Profile</a>
                             <a class="nav-link active" aria-current="page" href="viewprofile.php">View Profile</a>
                            <br> <br><br><br><br><br> <br><br><br><br><br> <br><br><br>
                      <a class="nav-link active" aria-current="page" href="logout.php">Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav> -->
    <div>
        <?php include('tnavbar.php'); ?>
    </div>
    <br> <br><br><br><br>
    <div class="container mt-5">
        <h2 class="text-center">Group Request</h2> <br><hr>
        <table class="table" id="facultyTable">
            <thead>
                <tr>
                    <th>Group No.</th>
                    <th>Interested Field</th>
                    <th>View</th>
                    <th>Progress</th>
                </tr>
            </thead>
            
<tbody>
   <?php
include('db.php');

$supervisorId = $_SESSION['id']; 

$sql = "SELECT assign.gid, members.topic, members.mname
        FROM assign
        INNER JOIN members ON assign.gid = members.gid
        WHERE assign.supervisorid = $supervisorId";

$result = mysqli_query($conn, $sql);

if ($result) {
    $displayedGroups = array(); // To track displayed groups

    while ($row = mysqli_fetch_assoc($result)) {
        $gid = $row['gid'];
        $topic = $row['topic'];
        $mname = $row['mname'];

        // Check if the group has already been displayed
        if (!isset($displayedGroups[$gid])) {
?>
            <tr>
                <td><?php echo $gid; ?></td>
                <td><?php echo $topic; ?></td>
                
                <td>
                    <a href="fydpGroup.php?gid=<?php echo $gid ?>" class="btn btn-primary">View</a>

                </td>
                <td>
                    <a href="tGprogress.php?gid=<?php echo $gid ?>" class="btn btn-primary">Progress</a>

                </td>
            </tr>
<?php
            $displayedGroups[$gid] = true; // Mark the group as displayed
        }
    }

    mysqli_free_result($result);
}
?>
</tbody>




</table>
</div>


    <!-- Modal for View Profile -->
    <div class="modal fade" id="viewProfileModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Faculty Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Add content for the profile here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <!-- Add additional buttons if needed -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Get the table and search input element
            const facultyTable = document.getElementById('facultyTable');
            const searchInput = document.getElementById('searchInput');

            // Add event listener for the search input
            searchInput.addEventListener('input', function () {
                const searchText = searchInput.value.toLowerCase();

                // Loop through each row in the table body
                const rows = facultyTable.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
                for (let i = 0; i < rows.length; i++) {
                    const row = rows[i];
                    const facultyName = row.getElementsByTagName('td')[0].innerText.toLowerCase();
                    const facultyField = row.getElementsByTagName('td')[1].innerText.toLowerCase();

                    // Show or hide the row based on the search text in name or field
                    if (facultyName.includes(searchText) || facultyField.includes(searchText)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    </script>
</body>
</html>




