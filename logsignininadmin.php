<?php
include('logisticdb.php');

if(isset($_POST['submit'])){
  $email=$_POST['email'];
  $password=$_POST['password'];
  $password=md5($password);

  $log="SELECT *FROM logadmin where email='$email' and password='$password'";
  $result=mysqli_query($conn, $log);
  if(mysqli_num_rows($result)>0){
    header('location:logisticdash.php');
  }else{
    echo'Wrong email and password';
  }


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
<body class="login" >
 
<form action="logsignininadmin.php" method="post">
  <section class="reg"  id="signin_form">
    <div class="reg-col2">
      <div class="reg-row2">

       <input type="text" name="email" required placeholder="email"><br>
       <input type="text" name="password" required placeholder="password"><br>
       <input type="submit" name="submit" value="submit" class="sub">

       <p>----------------------------OR------------------------------</p>
       <div class="in2">
       <p>Already have an Account?</p><a href=""class="signup">SignUp</a>
       </div>
      </div>
    </div>
  </section>
</form>
 
</body>
</html>

