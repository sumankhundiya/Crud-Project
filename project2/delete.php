<?php
include("pdo.php");

if(isset($_POST["btn"])){
    $id=$_POST["id"];

    $delete=$conn->prepare("DELETE from `user` where id=:id");
    $delete->execute([":id"=>$id]);

    if($delete){
        // echo "data delete";
        header("location:read.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Data</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" >
</head>
<body>
    <div class="container">
    <form method="post" class="my-5 mx-auto p-4 border rounded bg-light" style="max-width: 500px;">
  <div class="form-group">
    <label for="id">Enter ID</label>
    <input type="number" class="form-control" id="id" name="id" placeholder="Enter ID">
 </div>
 
  <div class="form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Confirm</label>
  </div>
  <button type="submit" name="btn" class="btn btn-primary d-block mx-auto">Submit</button>
</form>
</div>
</body>
</html>