<?php
$servername='localhost';
$username = 'Jon Bryan';
$password ='TEMMYBRYAN';
$dbname = 'Account';
# database connection to server
$con = new mysqli ($servername, $username, $password, $dbname);
 #condition to validat connection
if($con->connect_error){
    die("connction failed". $con->connect_error);
}
?>