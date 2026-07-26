<?php
include("cons.php");

if (isset($_GET['id'])){
$id = $_GET['id'];


$sql = "DELETE FROM users WHERE ID = ?";
$stmt = $con->prepare($sql);
$stmt-> bind_param("i" , $id);

if($stmt->execute()){
    header("location: /CrudeSystem/Account/index.php");
    exit();
}else {
    echo "error deleting record:", $con->error;
}
$stmt -> close();
}
?>