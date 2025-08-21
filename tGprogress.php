<?php
include('db.php');

$gid = $_GET['gid'];


session_start();


$teacherName = $_SESSION['name'];


if (isset($_POST['sendButton'])) {
    
    $message = $_POST['message'];

    
    $insertQuery = "INSERT INTO msg (gid, mentor, msg) VALUES ('$gid', '$teacherName', '$message')";
    
    
    mysqli_query($conn, $insertQuery);

    
     header("Location: tGprogress.php");
}


$selectProgressQuery = "SELECT * FROM progress WHERE gid = '$gid'";
$resultProgress = mysqli_query($conn, $selectProgressQuery);

if (mysqli_num_rows($resultProgress) > 0) {
    $rowProgress = mysqli_fetch_assoc($resultProgress);
    $initialProgress = $rowProgress['value'];
} else {
    // If the progress record doesn't exist, set an initial value
    $initialProgress = 0;
}




?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UIU Fydp Horizon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="teacherGroup.css">
    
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

        <div class="center_div1">
    
             <div class="squareS">
               <div class="upperdiv">
    <div class="progress" style="width: 70%; float: left;">
        <div class="progress-bar" id="progressBar" role="progressbar" style="width:" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    <div class="button-container" style="width: 27%;">
        <button class="button button1" style="background-color: rgb(47, 189, 47);" onclick="updateProgress(10)">Agree</button>
        <button class="button button1" style="background-color: rgb(29, 29, 231);" onclick="updateProgress(-10)">Disagree</button>
    </div>
</div>

         <!-- Progress Bar -->
       
         <!-- Agree and Disagree Buttons on the same line -->
         
         <!-- Readonly Textbox with border and shadow -->
         <div class="middlediv" style="height: 250px;  border: 1px solid #dddddd80;
         box-shadow: 3px 3px 18px rgba(0, 0, 0, 0.3); ">
         
             <?php
include('db.php');


    $query = "SELECT * FROM `smsg` WHERE gid='$gid'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $serial = 1; 

        while ($row = mysqli_fetch_assoc($result)) {
            
            $msgs = $row['msgs'];

            
            echo '<p>' . $serial . '.'. ' Message:<br>'  . $msgs . '</p>';
            
            
            $serial++;
        }
    } else {
        echo 'Error fetching messages: ' . mysqli_error($conn);
    }
 

mysqli_close($conn);
?>
      
         </div>
         
         <!-- Scrollable Text Input Box and Send Button -->
         <div class="lowerdiv">
    <form method="post" action="">
        <div style="width: 85%;float: left;">
            <!-- Corrected the name attribute to match what's used in the PHP code -->
            <textarea class="scrollable-textbox" style="height: 80px;" name="message" placeholder="Type your message..."></textarea>
        </div>
        <div style="width: 5%;float: left;">
            <button class="button button2" style="background-color:blue" name="sendButton" type="submit">Send</button>
        </div>
    </form>
</div>
         
      </div>
           
        </div>
    </div>



<style>

 


div#progressBar {
    background-color: green;
}



    input#searchInput {
  height: 40px;
  margin-top: -48px;
  margin-left: 250px;
}


.table th, .table td {
            text-align: center;
        }
        /* .navbar-custom {
            background-color: #42b1fa;
        }
        .navbar-brand {
            text-align: center;
            width: 100%;
            color: #ffffff; 
        } */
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Get the table and search input element
            const facultyTable = document.getElementById('facultyTable');
            const searchInput = document.getElementById('searchInput');





            const initialProgress = <?php echo $initialProgress; ?>;

            // Get the progress bar and set its initial width
            const progressBar = document.getElementById('progressBar');
            progressBar.style.width = initialProgress + '%';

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



function updateProgress(valueChange) {
    // Get the current progress value from the progress bar
    var progressBar = document.getElementById('progressBar');
    var currentValue = parseFloat(progressBar.style.width);

    // Calculate the new progress value
    var newValue = currentValue + valueChange;

    // Ensure the new value stays within the bounds of 0% to 100%
    newValue = Math.min(100, Math.max(0, newValue));

    // Update the progress bar width
    progressBar.style.width = newValue + '%';

    // Make an AJAX request to insert data into the progress table
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'update_progress.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            // Handle the response if needed
            console.log(xhr.responseText);
        }
    };

    // Send the data to the server
    xhr.send('gid=' + <?php echo $gid; ?> + '&valueChange=' + valueChange);
}




    </script>

</body>

</html>