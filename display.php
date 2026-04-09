<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<h2>Student Records</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Roll No</th>
    <th>Contact</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['first_name']." ".$row['last_name']; ?></td>
    <td><?php echo $row['roll_no']; ?></td>
    <td><?php echo $row['contact']; ?></td>
    <td>
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a> |
        <a href="update.php?id=<?php echo $row['id']; ?>">Update</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php">Add New Student</a>