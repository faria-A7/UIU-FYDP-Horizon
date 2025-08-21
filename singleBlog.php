<?php
include('db.php');

// Retrieve blog id from the URL
if (isset($_GET['id'])) {
    $blogId = $_GET['id'];

    // Assuming you have a function to fetch a single blog by id from the database
    function getBlogById($id)
    {
        global $conn;
        $sql = "SELECT title, field, writes FROM blogs WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        $blog = mysqli_fetch_assoc($result);
        return $blog;
    }

    $blog = getBlogById($blogId);
} else {
    // Handle the case where no id is provided
    // Redirect to the main page or show an error message
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="singleBlog.css">
    <title><?php echo $blog['title']; ?></title>
</head>
<body>

    <div>
        <?php include('navbar.php'); ?>
    </div>
    <br> <br><br><br><br>

    <div class="container">
        <div class="top">
            <h2 style=" font-weight: 200; line-height: 1.5;"><?php echo $blog['title']; ?></h2>
        </div>

        <div class="card">
          <div class="card__header">
            <img src="https://source.unsplash.com/600x400/?computer" alt="card__image" class="card__image" width="600">
          </div>
          <div class="card__body">
            <!-- Display blog information dynamically -->
            <h4><?php echo $blog['title']; ?></h4>
            <small style="font-weight: bold;"><?php echo $blog['field']; ?></small>
            <p><?php echo $blog['writes']; ?></p>
          </div>
          <div class="card__footer">
            <!-- Your card footer content -->
          </div>
        </div>

        <div class="bottom">
            <a href="blogPage.php" class="button_prev">Go back to Blog Section</a>
        </div>
    </div>
</body>
</html>
