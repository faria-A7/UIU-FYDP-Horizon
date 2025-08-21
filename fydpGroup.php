<?php
include('db.php');
$id = $_GET['id'];
$gid = $_GET['gid'];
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
            font-size: 14px;
            padding: 10px;
        }

        .table th {
            background-color: #007bff;
            color: #fff;
        }

        .table tbody tr:hover {
            background-color: green;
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
        .navbar-custom {
            background-color: #42b1fa; 
        }
        .navbar-brand {
            text-align: center;
            width: 100%;
            color: #ffffff; 
        }
        body {
            background-color: #f8f9fa; 
        }
        .container {
            background-color: #ffffff; 
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .d-flex{
            margin-left: 850px;
        }
    </style>
</head>
<body>
    <!-- <nav class="navbar navbar-dark navbar-custom fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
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
                             <a class="nav-link active" aria-current="page" href="tHome.php">Home</a><hr>
                            <a class="nav-link active" aria-current="page" href="#">Group Progress</a><hr>
                            
                           
                      
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav> -->
    <div>
        <?php include 'tnavbar.php';?>
    </div>
    <br> <br><br><br><br>
   



    <div class="container mt-5">
    <h2 class="text-center">Student List</h2> <br><hr>
    <table class="table" id="facultyTable">
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Student ID</th>
                <th>View Profile</th>
            </tr>
        </thead>
        <?php
   
    $gid = $_GET['gid'];

   
    include('db.php');


    $studentQuery = "SELECT * FROM `members` WHERE gid = $gid AND status='Accepted'";
    $studentResult = mysqli_query($conn, $studentQuery);

    
    if ($studentResult) {
        while ($studentRow = mysqli_fetch_assoc($studentResult)) {
            $studentName = $studentRow['mname'];
            $studentID = $studentRow['memid'];
          
            ?>
            <tbody>
                <tr>
                    <td><?php echo $studentName ?></td>
                    <td><?php echo $studentID ?></td>
                    <td>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewProfileModal">View Profile</button>
                    </td>
                </tr>
            </tbody>
            <?php
        }
    } else {
      
        ?>
        <tbody>
            <tr>
                <td colspan="3">No members found for the specified group.</td>
            </tr>
        </tbody>
        <?php
    }
?>

    </table>
</div>
<br>
<br>






<style>
    .containers {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 10vh; 
    }

    .center-content {
        text-align: center;
    }
</style>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var supervisorSelect = document.getElementById("supervisorSelect");
        var selectedSupervisor = document.getElementById("selectedSupervisor");

        supervisorSelect.addEventListener("change", function () {
            // Set the selected faculty name and id to the input field
            var selectedOption = supervisorSelect.options[supervisorSelect.selectedIndex];
            var selectedValues = selectedOption.value.split('|');
            selectedSupervisor.value = selectedValues[0];
        });
    });
</script>




    <div class="modal fade" id="viewProfileModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    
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
