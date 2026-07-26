<?php
include("cons.php");

if (($_SERVER['REQUEST_METHOD']=='POST')){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $number = $_POST['number'];
  $date = $_POST['date'];

  $con = new mysqli ($servername, $username, $password, $dbname);
 $sql = "INSERT INTO users (Name, Email, Number, Dates) 
        VALUES ('$name', '$email', '$number', '$date')";

  $result = $con->query($sql);
  if(!$result){
    die("Failed".$con->error);
  }else{
   header("location: /CrudeSystem/Account/index.php");
    exit();
  }
  $con ->close();
}
?>