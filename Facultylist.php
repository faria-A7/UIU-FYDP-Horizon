<?php
include('db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UIU Fydp Horizon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
   
</head>
<body>
<div>
    <?php include('navbar.php'); ?>
   </div>
                   
    <br> <br><br><br><br>
    <div class="container mt-5">
        <h2 class="text-center">Faculty List</h2> <br><hr>
        <table class="table" id="facultyTable">
            <thead>
                <tr>
                    <th>Faculty Name</th>
                    <th>Interested Field</th>
                    <th>View</th>
                </tr>
            </thead>
            <?php
            include('db.php');
            $s = "SELECT * FROM `faculty`";
            $result = mysqli_query($conn, $s);
            while ($row = mysqli_fetch_array($result)) {
                $id=$row['id'];
                $name=$row['name'];
                $field=$row['field'];
            ?>
            <tbody>
                <tr>
                    <td><?php echo $name ?></td>
                    <td><?php echo $field ?></td>
                    <td>
                        <button class="btn btn-primary view-profile-btn" data-bs-toggle="modal" data-bs-target="#viewProfileModal" data-faculty-id="<?php echo $id; ?>">View Profile</button>
                    </td>
                </tr>
                <!-- Add more faculty rows as needed -->
            </tbody>
            <?php } ?>
        </table>
    </div>

    <!-- Modal for View Profile -->
    <div class="modal fade" id="viewProfileModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Faculty Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="profileContent">
                <!-- Content will be dynamically added here -->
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
    const facultyTable = document.getElementById('facultyTable');
    const modalBody = document.getElementById('profileContent');

    
    facultyTable.addEventListener('click', function (event) {
        const targetButton = event.target.closest('.view-profile-btn');
        if (targetButton) {
            const facultyId = targetButton.getAttribute('data-faculty-id');

            
            fetchFacultyInformation(facultyId);
        }
    });

    function fetchFacultyInformation(facultyId) {
        
        const url = `get_faculty_information.php?id=${facultyId}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
      
                const contentHTML = `
                    <img src="${data.tprofileData.image_path}" alt="Profile Image" style="width: 200px; height: auto;">
                    <p>Name: ${data.facultyData.name}</p>
                    <p>Field: ${data.facultyData.field}</p>
                    <!-- Add more faculty information as needed -->
                    <h4>Biography:</h4>
                    <p>${data.tprofileData.biography}</p>
                    <h4>Education:</h4>
                    <p>${data.tprofileData.education}</p>
                    <h4>Activities:</h4>
                    <p>${data.tprofileData.activities}</p>
                    <h4>Publications:</h4>
                    <p>${data.tprofileData.publication}</p>
                `;
                modalBody.innerHTML = contentHTML;

                // Show the modal
                const viewProfileModal = new bootstrap.Modal(document.getElementById('viewProfileModal'));
                viewProfileModal.show();
            })
            .catch(error => console.error('Error fetching faculty information:', error));
    }
});

</script>

</body>
</html>
