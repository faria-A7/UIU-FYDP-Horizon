<?php
include('db.php');
session_start();

$sid = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'addNote':
                addNote();
                break;
            case 'deleteNote':
                deleteNote();
                break;
            case 'viewNote':
                viewNote();
                break;
        }
        exit; // Avoid rendering HTML after AJAX operations
    }
}

function addNote() {
    $noteTitle = $_POST['noteTitle'];
    $noteDescription = $_POST['noteDescription'];

    include('db.php');

    $sid = $_SESSION['id'];
    $groupId = getGroupId($sid);

    $insertQuery = "INSERT INTO `notes` (`title`, `description`, `group_id`) VALUES ('$noteTitle', '$noteDescription', '$groupId')";
    $result = mysqli_query($conn, $insertQuery);

    if ($result) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false, 'error' => mysqli_error($conn)));
    }

    mysqli_close($conn);
}

function getGroupId($sid) {
    include('db.php');
    $getGroupIdQuery = "SELECT gid FROM members WHERE memid = '$sid'";
    $groupResult = mysqli_query($conn, $getGroupIdQuery);
    $groupData = mysqli_fetch_assoc($groupResult);
    return $groupData['gid'];
}

function viewNote() {
    $noteId = $_POST['noteId'];
    include('db.php');

    $viewNoteQuery = "SELECT * FROM notes WHERE id = '$noteId'";
    $noteResult = mysqli_query($conn, $viewNoteQuery);

    if ($noteResult) {
        $noteData = mysqli_fetch_assoc($noteResult);
        echo json_encode(array('success' => true, 'note' => $noteData));
    } else {
        echo json_encode(array('success' => false, 'error' => mysqli_error($conn)));
    }

    mysqli_close($conn);
}

function deleteNote() {
    $noteId = $_POST['noteId'];
    include('db.php');

    $deleteNoteQuery = "DELETE FROM notes WHERE id = '$noteId'";
    $result = mysqli_query($conn, $deleteNoteQuery);

    if ($result) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false, 'error' => mysqli_error($conn)));
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UIU Fydp Horizon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="./Styles/note.css">
    <style>
    .green-button {
    background-color: blue; /* Green background color */
    color: white; /* White text color */
    border: none; /* Remove borders */
    padding: 10px 20px; /* Add padding */
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
    border-radius: 8px; /* Optional: Add rounded corners */
    width:600px;
}

.green-button:hover {
    background-color: #45a049; /* Darker green on hover */
}
/* Style for the overlay backdrop */
.dialog-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    z-index: 1;
}

/* Style for the dialog container */
.dialog {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    z-index: 2;
}

/* Style for the close button */
.close {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 20px;
    cursor: pointer;
}

/* Style for dialog content */
.dialog-content {
    text-align: center;
    margin-top: 50px;
}

/* Style for labels and input fields */
label {
    display: block;
    margin-top: 10px;
}

input,
textarea {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    margin-bottom: 10px;
    box-sizing: border-box;
}

/* Style for buttons */
.green-button,
.delete-button {
    padding: 10px;
    margin: 5px;
    cursor: pointer;
}

.green-button {
    background-color: #4CAF50;
    color: white;
    border: none;
}

.delete-button {
    background-color: #f44336;
    color: white;
    border: none;
}

/* Centering elements */
.center {
    text-align: center;
}

button.green-button {
    width: 100%;
}


</style>
</head>
<body>
    <div>
        <?php include('navbar.php'); ?>
    </div>
    <br> <br><br>

    <div class="center_div1">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                <h1 style="text-align: center;">Notes</h1>      
                      </div>
                <br><br><br>
                <div class="col-lg-6">
                    <button onclick="openDialog()" class="green-button">Add Note +</button>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div id="noteList">
                        <?php
                        $groupId = getGroupId($sid);
                        $fetchNotesQuery = "SELECT * FROM notes WHERE group_id = '$groupId'";
                        $notesResult = mysqli_query($conn, $fetchNotesQuery);

                        while ($row = mysqli_fetch_assoc($notesResult)) {
                            echo '<div class="note" id="note-' . $row['id'] . '">';
                            echo '<h4>' . $row['title'] . '</h4>';
                            echo '<p>' . $row['description'] . '</p>';
                            echo '<div class="note-buttons">';
                            echo '<button onclick="viewNoteDetail(' . $row['id'] . ')" class="view-button">View</button>';
                            echo '<button onclick="deleteNote(' . $row['id'] . ')" class="delete-button">Delete</button>';
                            echo '</div>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<br><br>


    <!-- Add Note Dialog -->
    <div id="addNoteDialog" class="dialog">
        <span onclick="closeDialog()" class="close">&times;</span>
        <div class="dialog-content">
            <br><br><br><br>
            <h3>Add Note</h3><hr>
            <label for="noteTitle">Note Title:</label>
            <input type="text" id="noteTitle" />
            <label for="noteDescription">Note Description:</label>
            <textarea id="noteDescription" rows="4"></textarea>
            <div class="center">
                <button onclick="addNote()" class="green-button">Add</button>
                <button onclick="closeDialog()" class="delete-button">Close</button>
            </div>
        </div>
    </div>

    <!-- Note Detail Dialog -->
    <div id="noteDetailDialog" class="dialog">
        <span onclick="closeNoteDetail()" class="close">&times;</span>
        <div class="dialog-content">
            <br><br><br>
            <h3>Note Detail</h3>
            <div id="noteDetail"></div>
            <div class="center">
                <button onclick="closeNoteDetailAndRedirect()">Close</button>
            </div>
        </div>
    </div>

    <script>
        function openDialog() {
            document.getElementById("addNoteDialog").style.display = "block";
        }

        function closeDialog() {
            document.getElementById("addNoteDialog").style.display = "none";
        }

        function closeNoteDetail() {
            document.getElementById("noteDetailDialog").style.display = "none";
        }

        function closeNoteDetailAndRedirect() {
            document.getElementById("noteDetailDialog").style.display = "none";
            window.location.href = "Note.php"; // Redirect to Note.php
        }

        function addNote() {
            var noteTitle = document.getElementById("noteTitle").value;
            var noteDescription = document.getElementById("noteDescription").value;

            if (noteTitle.trim() !== "" && noteDescription.trim() !== "") {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "Note.php", true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            // Reload the page to show the updated list of notes
                            location.reload();
                        } else {
                            console.error(response.error);
                            // Handle error scenario here
                        }
                    }
                };
                xhr.send("action=addNote&noteTitle=" + encodeURIComponent(noteTitle) + "&noteDescription=" + encodeURIComponent(noteDescription));
            }
        }

        function viewNoteDetail(noteId) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "Note.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        // Display the note details and update the design (you can customize this part)
                        document.getElementById("noteDetail").innerHTML = "Note Title: " + response.note.title + "<br>Note Description: " + response.note.description;
                        document.getElementById("noteDetailDialog").style.display = "block";
                    } else {
                        console.error(response.error);
                        // Handle error scenario here
                    }
                }
            };
            xhr.send("action=viewNote&noteId=" + noteId);
        }

        function deleteNote(noteId) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "Note.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        // Remove the deleted note from the list
                        var noteDiv = document.getElementById("note-" + noteId);
                        noteDiv.parentNode.removeChild(noteDiv);
                    } else {
                        console.error(response.error);
                        // Handle error scenario here
                    }
                }
            };
            xhr.send("action=deleteNote&noteId=" + noteId);
        }
    </script>
</body>
</html>
