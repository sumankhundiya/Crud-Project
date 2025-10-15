<?php
include("pdo.php");

if(isset($_POST["submit"])){
    $id=$_POST["id"];
    $name=$_POST["name"];
    $DOB=$_POST["dob"];
    $email=$_POST["email"];
    $password=$_POST["password"];

    $update = $conn->prepare("UPDATE `user` set name=:name,DOB=:DOB,email=:email,password=:password where id=:id");
    $update->execute([":name"=>$name,":DOB"=>$DOB,":email"=>$email,":password"=>$password,":id"=>$id]);

    if($update){
        // echo "Data is update";
        header("location:read.php");
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" >
</head>
<body>
      <div class="container" my-5>
    <form method="post" class="my-5 mx-auto p-4 border rounded bg-light" style="max-width: 500px;">
     <h1 class="text-center">Updated User Data</h1>

        <div class="form-group">
    <label for="id">ID</label>
    <input type="number" class="form-control" id="id" name="id" placeholder="ID">
    </div>

      <div class="form-group">
    <label for="username">Username</label>
    <input type="text" class="form-control" id="username" name="name" placeholder="name">
    </div>

    <div class="form-group">
    <label for="DOB">Date of Birth</label>
    <input type="date" class="form-control" id="DOB"name="dob" placeholder="Date of birth">
    </div>

     <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" name="email"  aria-describedby="emailHelp" placeholder="Enter email">
     </div>

     <div class="form-group">
    <label for="exampleInputPassword1">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1"name="password" placeholder="Password">
    </div>
   

    <button type="submit" name="submit" class="btn btn-primary d-block mx-auto">Submit</button>

</form>
</div>
</body>
</html>