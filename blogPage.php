<?php
include('db.php');

// Assuming you have a function to fetch blog data from the database
function getBlogs()
{
    global $conn;
    $sql = "SELECT id, title, field, writes FROM blogs";
    $result = mysqli_query($conn, $sql);

    $blogs = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $blogs[] = $row;
    }

    return $blogs;
}

$blogs = getBlogs();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogPage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="blogPage.css">
</head>

<body>

    <div>
        <?php include('navbar.php'); ?>
    </div>
    <br> <br><br><br><br>

    <div class="container">
        <div class="top">
            <h2>Read A Blog</h2>
        </div>

        <?php
        foreach ($blogs as $blog) {
            $id = $blog['id'];
            $title = $blog['title'];
            $field = $blog['field'];
            $writes = $blog['writes'];

            // Display only the first 50 words in the blog content
            $shortWrites = implode(' ', array_slice(explode(' ', $writes), 0, 50));

            // Output HTML for each blog
            echo '<div class="card">';
            echo '<div class="card__header">';
            echo '<img src="https://source.unsplash.com/600x400/?computer" alt="card__image" class="card__image" width="600">';
            echo '</div>';
            echo '<div class="card__body">';
            echo "<h4>$title</h4>";
            echo "<small style='font-weight: bold;'>$field</small>";
           echo "<p>$shortWrites... <a href='singleBlog.php?id=$id'>Read more</a></p>";

            echo '</div>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
