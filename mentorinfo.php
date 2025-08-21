<?php

include('db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Teacher Information</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        form {
            display: grid;
            gap: 10px;
        }

        label {
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 10px;
            background-color: #4caf50;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
<div>
        <?php include('tnavbar.php'); ?>
    </div>
    <br> <br><br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="container" style="margin-top:20%;height:90%">
        <h2>Update Teacher Information</h2>
        
        <form method="post" action="mentorsinfoUpdate.php" enctype="multipart/form-data">
            <label>Upload your images</label>
            <input type="file" id="myFile" name="filename">
            <label for="teacherName">Biography</label>
            <input type="text" id="teacherName" name="teacherName" required>

            <label for="teacherSubject">Education</label>
            <input type="text" id="teacherSubject" name="teacherSubject" required>

            <label for="teacherEmail">Activities</label>
            <input type="txt" id="txt" name="txt" required>

            <label for="teacherSubject">Publication</label>
            <input type="text" id="Others" name="others" required>

            <button type="submit">Update Information</button>
        </form>
        <br> <br><br>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
