<?php
include("cons.php");
  $name = "";
  $email = "";
  $number = "";
  $date = "";

  $errormessage="";
  $successsmessage ="";

if (($_SERVER['REQUEST_METHOD']=='POST')){

  $name = $_POST["name"];
  $email = $_POST["email"];
  $number = $_POST["number"];
  $date = $_POST["date"];

 do {
    if( empty($name) || empty($name)|| empty($name) ||empty($name)){
      $errormessage =" All Flieds Must be Field              ";
      break;
    }
    $con = new mysqli ($servername, $username, $password, $dbname);
    $sql = "INSERT INTO users VALUES ('$name','$email','$number','$date')";

    if($con->query($sql)=== TRUE){
      echo "";
    }else{
    
      echo"Failed".$sql."<br>".$conn->error;
    }

    $con ->close();

   //add new user into the database 
    $name = "";
    $email = "";
    $number = "";
    $date = "";

    $successsmessage="All informations are field";
    
  } while(false);
}
 if(!empty($successsmessage)){
          echo"
          <div class='row mt-2'>
          <div class='offset-sm-2 col-sm-6'>
          <div class='alert alert-success alert-dismissable fade show '>
          <strong>$successsmessage</strong>
          <button type='button' class='btn-close btn-sm S' data-bs-dismiss='alert' aria-label='Close'></button>   
          </div>
          </div>
          </div>
          ";
        }
?>