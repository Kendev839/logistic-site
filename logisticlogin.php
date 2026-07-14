<?php
 include("logisticdb.php");

if(isset($_POST['submit'])){
  $firstname=$_POST['firstname'];
  $lastname=$_POST['lastname'];
  $email=$_POST['email'];
  $password=$_POST['password'];
  $password=md5($password);

  $checkmail="SELECT *FROM logistic_table WHERE email='$email'";
  $sql=mysqli_query($conn,$checkmail);
  if(mysqli_num_rows($sql)>0){
    echo"email already exist!";
  }
  else{
    $result="INSERT INTO logistic_table(firstname,lastname,email,password)
                                   VALUES('$firstname','$lastname','$email','$password')";
                                   mysqli_query($conn,$result);
                                   header('location:logistic.php');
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
<body >
  <section class="high">
    <div class="high-col">
     
       <form action="logisticlogin.php" method="post">
         
       <input type="text" name="firstname" required placeholder="Firstname"><br>
       <input type="text" name="lastname" required placeholder="lastname"><br>
       <input type="text" name="email" required placeholder="email"><br>
       <input type="text" name="password" required placeholder="password"><br>
       <input type="submit" name="submit" value="submit" class="sub">
       
       
       <p>Already have an Account?</p>
       <a href="logisticsignin.php">Sign in</a>
       </form>
       
      
    </div>
  </section>


  

</body>
</html>

