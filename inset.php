<?php
include 'connect.php';
?>

<div>
    <form action="" method="post">
        <input type="text" name="name" placeholder="Name"><br><br>
        <input type="text" name="course" placeholder="Enter Course"><br><br>
        <input type="text" name="college" placeholder="Enter Your College"><br><br>
        <input type="number" name="enroll" placeholder="Enter Your Enrollment"><br><br>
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

    $query = "INSERT INTO stud (name, course, college, enroll) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $name, $course, $college, $enroll);
    $data = mysqli_stmt_execute($stmt);
    if(data){
        echo "<script> alert('Data Was Insert Successfully!')</script>";
    }else{
        echo "<script>alert('Data Not inserted!')</script>";
        echo "Error: " . mysqli_error($conn);
    }
 }

?>