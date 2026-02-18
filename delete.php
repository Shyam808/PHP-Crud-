<?php
include 'connect.php';
$id = $_GET['id'];
$delete = "DELETE FROM stud WHERE id='$id'";
$data = mysqli_query($conn, $delete);

if($data){
        echo "<script> alert('Data Was Deleted Successfully!')
        window.open('http://localhost/PHP/practice/view.php', '_self')</script>";
    }else{
        echo "<script>alert('Data Not Deleted!')</script>";
        echo "Error: " . mysqli_error($conn);
    }
?>



