<?php
include("cons.php");

$search_item = "";
//database connection
$sql = "SELECT * FROM users";

if (isset($_GET['search']) && $_GET['search'] !== "") {
    $search_item = $_GET['search'];
    $sql = "SELECT * FROM users WHERE CONCAT(Name, Email) LIKE ?";
    $stmt = $con->prepare($sql);
    $likeSearch = "%" . $search_item . "%";
    $stmt->bind_param("s", $likeSearch);// bind search term to a string9
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $con->query($sql);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="Ass.css">
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <title>Account</title>
</head>
<body>
    <div class="container-fluid text-light p-3 bg-secondary">
    <h2 class="d-flex justify-content-center">CRUDE DATABASE FOR USERS ACCOUNT</h2>
    </div>
    <div class="container-fluid p-5 mt-3 cont">
        <div class="row">
        <div class="col-sm-6">
        <a href="NAccount.php" class="  btn btn-sm btn-primary">New Account</a>
        </div>
        <div class="col-sm-6 d-flex justify-content-end ">
            <form action="" method="GET">
                <div class="input-group">
                   <input type="text" placeholder="search" name="search" 
                   class=" form-control " aria-label="close" value="<?php echo $search_item ?>">
                    <button type="submit"  class="btn btn-light">
                        <img src="images/search.png" alt="" width=25 height=25>
                    </button>
                </div>
           </form>
        </div>
        </div>
        <table class="table table-sm table-reponsive-sm table-bordereless table-hover mt-2 cont rounded">
            <thead>
                <tr class="text-center">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Number</th>
                    <th>Date</th>
                    <th>Operations</th>

                </tr>
                <tbody>
                    <?php
                       /* #displaying database information
                        $sql = "SELECT*FROM users";
                        $result = $con -> query($sql);
                        #condition to carry out information dispaly
                        if(!$result){
                            die("invalid query".$con->error);
                        }*/
                          // Crude database implementation for  a system
                        while($row = $result->fetch_assoc()){
                            echo"
                            <tr class='text-center'>
                               <td>$row[ID]</td>
                               <td>$row[Name]</td>
                               <td>$row[Email]</td>
                               <td>$row[Number]</td>
                               <td>$row[Dates]</td>
                               <td>
                                  <a class='btn  btn-sm btn-warning'  href='edite.php?id=$row[ID]'>Edite</a>
                                  <a class='btn btn-sm btn-danger'  href='delete.php?id=$row[ID]'>Delete</a>
                              </td>
                            </tr>
                            ";
                        }
                    ?>
                    
                </tbody>
            </thead>
        </table>
    </div>
</body>
</html>