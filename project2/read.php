<?php
include("pdo.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" >
</head>
<body >
      <div class="container  bg-light border mt-5">
    <h1 class="text-center mt-4">Student Data</h1>
    
        <button class="btn btn-primary my-4">
            <a href="insert.php" class="text-light">Add Users</a>
        </button>


    <table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Name</th>
      <th scope="col">DOB</th>
      <th scope="col">Email</th>
      <th scope="col">Password</th>
    </tr>
  </thead>
  <tbody>
  <?php
    $read= $conn->prepare("SELECT * from `user`");
    $read->execute();

    while($row=$read->fetch(PDO::FETCH_ASSOC)){
            $id=$row["id"];
            $name=$row["name"];
            $DOB=$row["DOB"];
            $email=$row["email"];
            $password=$row["password"];

        echo '<tr>
        <th scope="row">'.$id.'</th>
        <td>'.$name.'</td>
        <td>'.$DOB.'</td>
        <td>'.$email.'</td>
        <td>'.$password.'</td>
    </tr>';
       
    }
    ?>

  
  </tbody>
</table>
 <button class="btn btn-primary my-4">
            <a href="update.php?updateid='.$id.'" class="text-light" target=_blank>Update</a>
        </button>

         <button class="btn btn-danger my-4">
        <a href="delete.php?deleteid='.$id.'" class="text-light" target=_blank>Delete</a>
      </button>
</div>
</body>
</html>