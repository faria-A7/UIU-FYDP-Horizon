<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UIU Fydp Horizon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="./Styles/apply.css">
    <style>
        body {
    background-color: green; /* Existing background color */
    font-family: 'Arial', sans-serif;
    margin: 0; /* Remove default margin to ensure full-page coverage */
}


        .center_div1 {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .squareS {
            background-color: rgba(154, 235, 163, 0.5); /* Adjusted to use RGBA for transparency */      
            padding: 20px;
            margin: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            width: 70%;
            box-sizing: border-box;
            transition: transform 0.3s ease-in-out;
        }

        .squareS:hover {
            transform: scale(1.05);
        }

        h2 {
            color: #007bff;
            margin-bottom: 10px;
        }

        p {
            color: #555;
            margin-bottom: 8px;
        }

        .button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 15px 40px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: green;
        }

        .cart {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #28a745;
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
        }

        footer {
            text-align: center;
            padding: 10px;
            background-color: #343a40;
            color: #fff;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <div>
        <?php include('navbar.php'); ?>
    </div>
    <br><br><br><br><br>

    <div class="center_div1">
        <?php
        include('db.php');
        $s = "SELECT * FROM groups";
        $result = mysqli_query($conn, $s);

        while ($row = mysqli_fetch_array($result)) {
            $gname = $row['gname'];
            $limit = $row['limits'];
            $field = $row['field'];
            $des = $row['des'];
            
            $gid = $row['id'];
            $mem = "SELECT COUNT(*) AS total_members FROM members WHERE gid = $gid AND status='Accepted'";
            $mem_result = mysqli_query($conn, $mem);
            $mem_row = mysqli_fetch_array($mem_result);
            $total_members = $mem_row['total_members'];
        ?>
        <div class="squareS">
            <span class="cart">FYDP Group</span>
            <h2><?php echo $gname; ?></h2>
            <p>Current members: <?php echo $total_members; ?></p>
            <p>Limit: <?php echo $limit; ?></p>
            <p>Field: <?php echo $field; ?></p>
            <p>Description: <?php echo $des; ?></p>
            <button class="button" type="button" onclick="redirectToAccess('<?php echo $gid; ?>')">Access</button>

            <script>
                function redirectToAccess(gid) {
                    window.location.href = 'access.php?gid=' + gid;
                }
            </script>
        </div>
        <?php
        }
        ?>
    </div>

    <footer>
        &copy; 2023 UIU Fydp Horizon. All rights reserved.
    </footer>
</body>
</html>
