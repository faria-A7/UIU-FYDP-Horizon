<?php

session_start();
include('db.php');
$sid = $_SESSION['id'];

$sql="SELECT * FROM `members` WHERE memid=$sid ";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $gid = $row['gid'];

 }





if (isset($_POST['sendButton'])) {
    
    $message = $_POST['message'];

    
    $insertQuery = "INSERT INTO smsg (gid, msgs) VALUES ('$gid', '$message')";
    
    
    mysqli_query($conn, $insertQuery);

    
     header("Location: sGprogress.php");
}


$selectProgressQuery = "SELECT * FROM progress WHERE gid = '$gid'";
$resultProgress = mysqli_query($conn, $selectProgressQuery);

if (mysqli_num_rows($resultProgress) > 0) {
    $rowProgress = mysqli_fetch_assoc($resultProgress);
    $initialProgress = $rowProgress['value'];
} else {
    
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
    <link rel="stylesheet" href="studentGroup.css">
    
</head>
<body>
    
   <div>
    <?php include('navbar.php'); ?>
   </div>
    <br> <br><br><br><br><br>

        <div class="center_div1">
    
             <div class="squareS">
               <div class="upperdiv">
              <div class="progress" style="width: <?php echo $currentProgress; ?>%;">
                    <div class="progress-bar" role="progressbar" style="width: <?php echo $initialProgress; ?>%;" aria-valuenow="<?php echo $currentProgress; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
        
               </div>
         <!-- Progress Bar -->
       
         <!-- Agree and Disagree Buttons on the same line -->
         
         <!-- Readonly Textbox with border and shadow -->
         <div class="middlediv" style="height: 320px;  border: 1px solid #dddddd80;
         box-shadow: 3px 3px 18px rgba(0, 0, 0, 0.3); ">
         
           <?php
include('db.php');



$sid = $_SESSION['id'];

$sid = mysqli_real_escape_string($conn, $sid);

$sql = "SELECT * FROM `members` WHERE memid='$sid'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $gid = $row['gid'];

    $query = "SELECT * FROM `msg` WHERE gid='$gid'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $serial = 1; 

        while ($row = mysqli_fetch_assoc($result)) {
            $mentor = $row['mentor'];
            $msg = $row['msg'];

            
            echo '<p>' . $serial . '.' . $mentor . '<br> Message: <br>'  . $msg . '</p>';
            
            
            $serial++;
        }
    } else {
        echo 'Error fetching messages: ' . mysqli_error($conn);
    }
} else {
    echo 'No results for the given session ID.';
}

mysqli_close($conn);
?>


      
         </div>
         
         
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

<script>
        document.addEventListener('DOMContentLoaded', function () {
            // Get the progress bar and set its initial width
            const progressBar = document.querySelector('.progress .progress-bar');
            progressBar.style.width = '<?php echo $currentProgress; ?>%';
        });

        function updateProgress(valueChange) {
            // Get the current progress value from the progress bar
            var progressBar = document.querySelector('.progress .progress-bar');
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
    <style>
        .progress-bar {
    background-color: green;
}
    </style>
</body>

</html>