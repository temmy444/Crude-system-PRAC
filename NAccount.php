
<?php
include("cons.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
     <link rel="stylesheet" href="Acc.css">
     <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <title>New Account</title>
</head>
<body >
    <div class=" container p-5 mt-5  acc">
      <div class="row">
        <div class="col-sm-11">
     <form action="sub.php" method="post"  class=" form">
           <div class="row mt-1">
              <label  class=" col-sm-3  form-label"><h3 class="text-danger">New Account</h3></label>
            </div>
           
        <div class="row mt-1">
          <label for="name" class=" col-sm-2  form-label">Name</label>
          <div class="col-sm-6">
              <input type="text" name="name" id="name" class="form-control"  required >
          </div>
        </div>
         <div class="row mt-2">
           <label for="email" class=" col-sm-2 form-label">Email</label>
           <div class="col-sm-6">
              <input type="email" name="email" id="email" class="form-control" required >
           </div>
        </div>
        <div class="row mt-2">
          <label for="number" class="col-sm-2  form-label">Number</label>
          <div class="col-sm-6">
            <input type="number" name="number" id="number" class="form-control "  required>
          </div>
        </div>
        <div class="row mt-2">
          <label for="date" class="col-sm-2  form-label">Date</label>
          <div class="col-sm-6">
            <input type="date" name="date" id="date" class="form-control " required >
          </div>
        </div>
         <div class="row mt-2">
           <div class=" offset-sm-2  col-sm-6">
              <button type="submit" class="btn btn-sm btn-primary t">Submit</button>
              <button type="submit" class="btn btn-sm btn-outline-primary bg-light">
              <a href="Account.php" class="text-decoration-none">Cancel</a></button>
            </div>
            </div>
     </form>
     </div>
    </div>
    </div>
</body>
</html>