<?php
 include("logisticdb.php");

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="logistic.css">
</head>
<body class="logtrack" >
 <h1>Delete Data</h1>
<form action="logisticdel.php" method="post">
    <div class="logtrack1">
    <input type=text name="id"><br>
     <input type="submit" name="delete" value="delete" class="sub"><br>
    </div>
</form>
 
</body>
</html>

<?php
if(isset($_POST['delete'])){
  $id=$_POST['id'];

  $sql="DELETE FROM logmap where id='$id'";
  if(mysqli_query($conn,$sql)){
    header('location: logisticprostatus.php');
  }
  else{
    echo"could not delete data";
  }
}



?>