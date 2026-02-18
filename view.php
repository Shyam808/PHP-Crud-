<?php
include 'connect.php';
$result = mysqli_query($conn,"SELECT * FROM stud");

?>

<table border="2px solid black;">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>college</th>
        <th>Enroll</th>
        <th colspan="2">Actions</th>
    </tr>

<?php
while ($row = mysqli_fetch_array($result)){

?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['course']; ?></td>
    <td><?php echo $row['college']; ?></td>
    <td><?php echo $row['enroll']; ?></td>
    <td><a href="edit.php?id=<?php echo $row ['id']; ?>">Edit</a></td>
    <td><a onclick="return confirm('Are you sure, you want to delete data')" 
        href="delete.php?id=<?php echo $row ['id']; ?>">Delete</a></td>
</tr>
<?php
}
?>
</table>
<button><a href="inset.php">Home</a></button>