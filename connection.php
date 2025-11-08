<?php
$con=mysqli_connect("localhost","root","","pratik");
if(mysqli_connect_error()){
    echo"<script>Cannot connect to database</script>";
    exit();
}
?>