<?php
include('db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .top {
            display: flex;
            flex-wrap: wrap;
            padding-top: 10px;
            justify-content: center;
            margin-bottom: 20px;
            height: 40px;
            width: 100%;
            overflow: hidden;
            box-shadow: 0 .1rem 1rem rgba(0, 0, 0, 0.1);
            border-radius: 1em;
            background: #56CCF2;
            background: linear-gradient(to bottom, #2F80ED, #56CCF2);
            color: white;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            font-size: 18px;
            color: #333;
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .form-group select {
            cursor: pointer;
        }

        .form-group textarea {
            resize: vertical;
        }

        .form-group input[type="submit"] {
            background-color: #56CCF2;
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            display: inline-block;
        }

        .form-group input[type="submit"]:hover {
            background-color: #2F80ED;
        }
    </style>
</head>
<body>

    <div>
        <?php include('navbar.php'); ?>
    </div>
    <br> <br><br><br><br>

    <div class="container">

        <div class="top"><br><br><br><br><br><br><br><br>
            <h5 style="color: white;">Write a Blog/Article</h5>
        </div>

        <form action="cBlog.php" method="post">
            <div class="form-group">
                <label for="fname">Title</label>
                <input type="text" id="fname" name="firstname" placeholder="Write a Title...">
            </div>

            <div class="form-group">
                <label for="country">Field</label>
                <select id="country" name="country">
                    <option value="choose ">Select a field</option>
                    <option value="machineLearning">Machine Learning</option>
                    <option value="networking">Networking</option>
                    <option value="blockchain">Blockchain</option>
                    <option value="cyberSecurity">Cyber Security</option>
                </select>
            </div>

            <div class="form-group">
                <label for="subject">Write here</label>
                <textarea id="subject" name="subject" placeholder="What do you want to talk about?" style="height:200px"></textarea>
            </div>

            <div class="form-group">
                <input type="submit" value="Post">
            </div>
        </form>
    </div>

</body>
</html>
