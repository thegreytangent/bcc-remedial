<?php
$conn = new mysqli("localhost", "root", "devs", "bsis_remedial");
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Student Management System</title>
</head>

<body>
    <h2>Student Management</h2>
        <div>
        <div>
            <table border="1">
                <thead>
                    <tr>
                        <th>Firstname</th>
                        <th>Lastname</th>
                        <th>Birthdate</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                     if (mysqli_num_rows($result) > 0): 
                        while ($row = mysqli_fetch_array($result)) :
                    ?>
                    <tr>
                        <td><?php echo $row["firstname"]?></td>
                        <td><?php echo $row["lastname"]?></td>
                         <td><?php echo $row["dob"]?></td>
                        <td>
                            <button type="button">Edit</button>
                            <button type="button">Delete</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan='5'>No records found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>