<?php
include 'connect.php';
$id = $_GET['id'];  
$select = "SELECT * FROM stud WHERE id ='$id'";
$data = mysqli_query($conn, $select);
$row = mysqli_fetch_array($data);

?>
<div>
    <form action="" method="post">
        <input type="text" name="name" placeholder="Name"
            value="<?php echo $row['name']; ?>"><br><br>
        <input type="text" name="course" placeholder="Enter Course"
            value="<?php echo $row['course']; ?>"><br><br>
        <input type="text" name="college" placeholder="Enter Your College"
            value="<?php echo $row['college']; ?>"><br><br>
        <input type="number" name="enroll" placeholder="Enter Your Enrollment" 
            value="<?php echo $row['enroll']; ?>"><br><br>
        <input type="submit" name="save">
        <button><a href="view.php">View</a></button>
    </form>
</div>
<?php
 if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $course = $_POST['course'];
    $college = $_POST['college'];
    $enroll = $_POST['enroll'];

    $update = "UPDATE stud SET
                        name = '$name', 
                        course = '$course',
                        college = '$college',
                        enroll = '$enroll'
                        WHERE id='$id'";
    $data = mysqli_query($conn, $update);
    if($data){
        echo "<script> alert('Data Was Update Successfully!')
        window.open('http://localhost/PHP/practice/view.php', '_self')</script>";
    }else{
        echo "<script>alert('Data Not Update!')</script>";
        echo "Error: " . mysqli_error($conn);
    }
 }

?>
