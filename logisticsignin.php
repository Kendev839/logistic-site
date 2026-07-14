<?php
include("logisticdb.php");

if(isset($_POST["submit"])){
  $email=$_POST["email"];
  $password=$_POST["password"];
  $password=md5($password);


  $sql="SELECT *FROM logistic_table where email='$email' and password='$password'";
  $result=mysqli_query($conn, $sql);
  if(mysqli_num_rows($result)>0){
    header("location: logistic.php");
  }
}
else{
  echo"wrong password try again";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="logistic.css">
</head>
<body>
 

  <section class="high">
    <div class="high-col">
     
        <form action="logisticlogin.php" method="post">
       <input type="text" name="email" placeholder="email"><br>
       <input type="text" name="password" placeholder="password"><br>
       <input type="submit" name="submit" value="submit" class="sub">
       <p>Already have an Account?</p><a href="logisticlogin.php">SignUp</a>
     
    </div>
  </section>
</form>
</body>
</html>

