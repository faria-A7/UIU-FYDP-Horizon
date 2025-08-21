<?php
session_start();
include('db.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UIU Fydp Horizon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous">
    <link rel="stylesheet" href="request.css">

    <style>
        .table th, .table td {
            text-align: center;
            background-color: rgba(160, 217, 74, 0.3);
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
            margin-top: 80px; /* Adjusted margin to make space for the fixed navbar */
        }

        .square {
            background-color: rgba(154, 235, 163, 0.5);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            box-sizing: border-box;
            transition: transform 0.3s ease-in-out;
        }

        .button1,
        .button2,
        .button3 {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .button1 {
            background-color: #007bff;
            color: #fff;
        }

        .button2 {
            background-color: #28a745;
            color: #fff;
        }

        .button3 {
            background-color: #dc3545;
            color: #fff;
        }

        .button1:hover,
        .button2:hover,
        .button3:hover {
            background-color: #0056b3;
        }

        /* Style for the navbar brand text with text shadow */
        .navbar-brand h3 {
            margin: 0;
            color: #ffffff;
            font-size: 30px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }

        .navbar-brand img {
            height: 80px;
            width: 100px;
            margin-right: 10px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark navbar-custom fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="#" style="background-color: transparent;">
                <img src="img/uiu_logo.png" alt="hello" height="70" width="100"
                    class="d-inline-block align-text-top">
                <h3 class="d-inline-block">UIU Fydp Horizon</h3>
            </a>
            <!-- Updated search form -->
            <form class="d-flex">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"
                    id="searchInput">
            </form>

            <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar"
                aria-labelledby="offcanvasDarkNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Menu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav flex-grow-1 ps-3">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="homepage.php">Home</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="studentprofile.php">Update
                                information</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="studentprofileshow.php">My
                                Profile</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="Facultylist.php">Mentors</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="chat.php">Group Chat</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="Note.php">Note</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="request.php">Requests</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="members.php">Members</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="apply.php">Apply</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="sGprogress.php">Progress</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="creatBlog.php">Create Blog</a>
                            <hr>
                            <a class="nav-link active" aria-current="page" href="blogPage.php">Blog</a>
                            <hr>
                            <br> <br> <br> <br> <br> <br>
                            <a class="nav-link active" aria-current="page" href="logout.php">Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <br> <br><br><br><br><br> <br><br><br><br>

    <div class="square">
        <table class="table">
            <thead>
                <tr>
                    <th style="background-color:#79A637;">Name</th>
                    <th style="background-color:#79A637;">ID</th>
                    <th style="background-color:#79A637;">View</th>
                    <th style="background-color:#79A637;">Accept</th>
                    <th style="background-color:#79A637;">Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include('db.php');
                $sid = $_SESSION['id'];

                $query_check_group = "SELECT sid FROM groups WHERE sid = ?";
                $stmt_check_group = $conn->prepare($query_check_group);
                $stmt_check_group->bind_param('i', $sid);
                $stmt_check_group->execute();
                $result_check_group = $stmt_check_group->get_result();

                if ($result_check_group->num_rows > 0) {
                    $query_group = "SELECT gid FROM members WHERE memid = ? LIMIT 1";
                    $stmt_group = $conn->prepare($query_group);
                    $stmt_group->bind_param('i', $sid);
                    $stmt_group->execute();
                    $result_group = $stmt_group->get_result();

                    if ($row_group = $result_group->fetch_assoc()) {
                        $group_id = $row_group['gid'];

                        $query_members = "SELECT * FROM members WHERE gid = ? AND status = 'Pending'";
                        $stmt_members = $conn->prepare($query_members);
                        $stmt_members->bind_param('i', $group_id);
                        $stmt_members->execute();
                        $result_members = $stmt_members->get_result();

                        if ($result_members->num_rows > 0) {
                            while ($row = $result_members->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . $row['mname'] . '</td>';
                                echo '<td>' . $row['memid'] . '</td>';
                                echo '<td><button class="button1" type="button" onclick="viewMember(' . $row['memid'] . ')">View</button></td>';
                                echo '<td>';
                                echo '<form action="acceptReq.php" method="post">';
                                echo '<input type="hidden" name="memid" value="' . $row['memid'] . '">';
                                echo '<button class="button2" type="submit">Accept</button>';
                                echo '</form>';
                                echo '</td>';
                                echo '<td>';
                                echo '<form action="removeReq.php" method="post" onsubmit="return confirm(\'Are you sure you want to remove this member?\');">';
                                echo '<input type="hidden" name="memid" value="' . $row['memid'] . '">';
                                echo '<button class="button3" type="submit">Remove</button>';
                                echo '</form>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="5">No members found.</td></tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5">Group ID not found for the user.</td></tr>';
                    }
                } else {
                    echo '<tr><td colspan="5">User does not have the required permissions to view this information.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Modal for viewing member profiles -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="profileModalLabel">Member Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="profileInfo"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Your existing script and Bootstrap include -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
            // Get the table and search input element
            const facultyTable = document.getElementById('facultyTable');

            // Add event listener for the View Profile buttons
            facultyTable.addEventListener('click', function (event) {
                if (event.target.classList.contains('btn-view-profile')) {
                    const memid = event.target.getAttribute('data-memid');

                    // Fetch student data using AJAX
                    fetch('fetchStudent.php?memid=' + memid)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(studentData => {
                            // Display student data in the modal
                            displayStudentData(studentData);
                        })
                        .catch(error => console.error('Error fetching student data:', error));
                }
            });

            function displayStudentData(studentData) {
                const profileModalBody = document.getElementById('profileModalBody');

                // Construct the HTML to display student data
                const html = `
                    <p>Name: ${studentData.name}</p>
                    <p>Email: ${studentData.email}</p>
                    <p>Department: ${studentData.department}</p>
                    <p>About Me: ${studentData.aboutme}</p>
                    <p>Complete Projects: ${studentData.completeproj}</p>
                    <p>Interests: ${studentData.interests}</p>
                    <p>Publication: ${studentData.publication}</p>
                    <img src="${studentData.profilePic}" alt="Profile Picture" style="width: 300px; height: 300px;">
                `;

                // Set the HTML content of the modal body
                profileModalBody.innerHTML = html;

                // Show the modal
                const viewProfileModal = new bootstrap.Modal(document.getElementById('viewProfileModal'));
                viewProfileModal.show();
            }
        });

    </script>
</body>

</html>
