<?php
include("cons.php");
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT *FROM users WHERE ID = ?";
    $stmt = $con->prepare($sql);
    $stmt -> bind_param("i", $id);
    $stmt ->execute();
    $result =$stmt->get_result();
    $row = $result->fetch_assoc();
}
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $date = $_POST['date'];
    //sql syntax to update data in database
   $sql = "UPDATE users SET Name =?, Email = ?, Number = ?, Dates = ? WHERE ID =?"; //Name =? ,Email = ? ,Number = ? ,Dates
   $stmt =$con-> prepare($sql);
   $stmt->bind_param("ssssi", $name,$email,$number,$date, $id);

   if(($stmt->execute())){
    header("location: /CrudeSystem/Account/Account.php");
    echo "update successful";
    exit();
   }else{
    echo "failed to delet". $con->error;
   }
   $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <title>Edite</title>
</head>
<body>
    <div class="container-fluid p-5 mt-5">
        <h3>Update User</h3>
        <form action="" method="post">
            <input type="hidden" name="id" value="<?php echo isset($row['ID']) ? $row['ID'] : ''; ?>">
            <div class="row mt-5">
                <label class="col-sm-1" for="name"><strong>Name</strong></label>
                <div class="col-sm-6 ">
                    <input type="text" id="name" name="name" class="form-control" value="<?php echo isset($row['Name']) ? $row['Name'] : ''; ?>">
               </div>
            </div>
                <div class="row mt-1">
                <label class="col-sm-1" for="email"><strong>Email</strong></label>
                <div class="col-sm-6 ">
                    <input type="text" id="email" name="email" class="form-control"
                     value="<?php echo isset($row['Email']) ? $row['Email'] : ''; ?>">
               </div>
            </div>
             <div class="row mt-1">
                <label class="col-sm-1" for="number"><strong>Number</strong></label>
                <div class="col-sm-6 ">
                    <input type="text" id="number" name="number" class="form-control" value="<?php echo isset($row['Number']) ? $row['Number'] : ''; ?>">
               </div>
            </div>
             <div class="row mt-1">
                <label class="col-sm-1" for="date"><strong>Date</strong></label>
                <div class="col-sm-6 ">
                    <input type="text" id="date" name="date" class="form-control" value="<?php echo isset($row['Dates']) ? $row['Dates'] : ''; ?>">
               </div>
            </div>
            <div class="row mt-1">
              <div class="offset-sm-1 col-sm-6 mt-3 d-flex justify-content-end gap-1">
                 <button type="submit" name="submit" class="btn btn-warning btn-sm">Update</button>
                 <button type="text" class="btn btn-dark btn-sm">
                    <a href="Account.php" class="text-decoration-none text-white">Cancel</a></button>
             </div>
            </div>
        </form>
    </div>
</body>
</html>