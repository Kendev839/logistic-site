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
 
<form action="logisticupdate.php" method="post">
    <div class="logtrack1">
    <input type="text" name="id" placeholder="id"><br>
      
      <input type="text" name="sender_name" placeholder="sender name" ><br>
      <input type="text" name="sender_email" placeholder="sender email"><br>
      <input type="text" name="sender_address" placeholder="sender address"><br>
      <input type="text" name="receiver_name" placeholder="receiver name"><br>
      <input type="text" name="receiver_email" placeholder="receiver email"><br>
      <input type="text" name="phone" placeholder="phone"><br>
      <input type="text" name="receiver_address" placeholder="receiver address"><br>
      <input type="text" name="package_name" placeholder="package name"><br>
      <input type="text" name="depart_date" placeholder="departure date"><br>
      <input type="text" name="arrival_date" placeholder="arrival date"><br>
      <input type="text" name="package_desc" placeholder="package description"><br>
      <input type="text" name="courier_status" placeholder="courier status"><br>
      <input type="text" name="current_location" placeholder="current location"><br>
      <input type="submit" name="update" value="update" class="sub"><br>
    </div>
</form>
 
</body>
</html>

<?php

if(isset($_POST['update'])){
  $id=$_POST['id'];
 
  $sql="UPDATE logmap SET sender_name='$_POST[sender_name]',
  sender_email='$_POST[sender_email]',sender_address='$_POST[sender_address]',receiver_name='$_POST[receiver_name]', receiver_address='$_POST[receiver_address]',
  receiver_email='$_POST[receiver_email]', phone='$_POST[phone]', package_name='$_POST[package_name]',depart_date='$_POST[depart_date]',arrival_date='$_POST[arrival_date]',
  package_desc='$_POST[package_desc]',courier_status='$_POST[courier_status]', current_location='$_POST[current_location]'
  WHERE id = '$_POST[id]'";

  if(mysqli_query($conn,$sql)){
    header('location: logisticprostatus.php');
  }
  else{
    echo"could not update data";
  }



}



?>