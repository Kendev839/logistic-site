<?php
 include("logisticdb.php");

 if(isset($_POST["sub"])){

  $track=$_POST["track"];
  $sname=$_POST["sender_name"];
  $semail=$_POST["sender_email"];
  $sadress=$_POST["sender_address"];
  $rname=$_POST["receiver_name"];
  $remail=$_POST["receiver_email"];
  $radress=$_POST["receiver_adddress"];
  $phone=$_POST["phone"];
  $package_name=$_POST["package_name"];
  $depart_date =$_POST["depart_date"];
  $arrival_date=$_POST["arrival_date"];
  $package_desc=$_POST["package_desc"];
  $courier_status=$_POST["courier_status"];
  $current_location=$_POST["current_location"];
  $image_product=$_FILES["image_product"]["name"];
  $image_agent=$_FILES["image_agent"]["name"];
  $tempname=$_FILES["image_product"]["tmp_name"];
  $tempnames=$_FILES["image_agent"]["tmp_name"];
  $folder= "image/".$image_product;
  $folders= "image/".$image_agent;
  $latitude=$_POST["latitude"];
  $longitude=$_POST["longitude"];
  $accuracy=$_POST["accuracy"];
 
 
  $sql="INSERT INTO logistictrack (tracking_number,sender_name,email,address,
            receiver_name,receiver_address,receiver_email,phone,package_name,
            departure_time,arrival_time,package_description,courier_status,
            current_location,image_product,image_agent,lat,longi,accu)
          VALUES('$track','$sname','$semail','$sadress','$rname','$remail','$phone','$radress','$package_name',
           '$depart_date','$arrival_date','$package_desc','$courier_status','$current_location',
          '$image_product','$image_agent','$latitude','$longitude','$accuracy')";
 
          mysqli_query($conn,$sql);

      if(move_uploaded_file($tempname,$folder)){
        echo"<p>file uploaded successfully</p>";
      }
      else{
       echo"<p>file not uploaded successfully</p>";
      } 
      if(move_uploaded_file($tempnames,$folders)){
        echo"<p>file uploaded successfully</p>";
      }
      else{
       echo"<p>file not uploaded successfully</p>";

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
<body onload="getLocation();">
 
<form action="logistictrack.php" method="post" enctype="multipart/form-data" autocomplete="off">
    <div class="logtrack1">
      <input type="text" name="track" placeholder="tracking number"><br>
      <input type="text" name="sender_name" placeholder="sender name" ><br>
      <input type="text" name="sender_email" placeholder="sender email"><br>
      <input type="text" name="sender_address" placeholder="sender address"><br>
      <input type="text" name="receiver_name" placeholder="receiver name"><br>
      <input type="text" name="receiver_email" placeholder="receiver email"><br>
      <input type="text" name="phone"   placeholder="phone"><br>
      <input type="text" name="receiver_adddress" placeholder="receiver address"><br>
      <input type="text" name="package_name" placeholder="package name"><br>
      <input type="text" name="depart_date" placeholder="departure date"><br>
      <input type="text" name="arrival_date" placeholder="arrival date"><br>
      <input type="text" name="package_desc" placeholder="package description"><br>
      <input type="text" name="courier_status" placeholder="courier status"><br>
      <input type="text" name="current_location" placeholder="current location"><br>
      <input type="file" name="image_product"><br>
      <input type="file" name="image_agent"><br>
      <input type="text" name="latitude"><br>
      <input type="text" name="longitude"><br>
      <input type="text" name="accuracy"><br>
      <input type="submit" name="sub" value="sub" class="sub"><br>
    </div>
</form>

<section class="footer1">
    <div class="footer-col1">
      <div class="footer-row">
        <h1>Transportio</h1>
        <p>Many desktop publishing<br>Packages and web page editors<br>now use are</p>
      </div>
      <div class="footer-row1">
        <h1>Quick Links</h1>
        <a href="">About</a>
        <a href="">Services</a>
        <a href="">Blog</a>
        <a href="">FAQ</a>
        <a href="">Contact Us</a>
      </div>
      <div class="footer-row2">
        <h1>Services</h1>
        <a href="">About</a>
        <a href="">Services</a>
        <a href="">Blog</a>
        <a href="">FAQ</a>
        <a href="">Contact Us</a>
      </div>
      <div class="footer-row3">
        <h1>Community</h1>
        <a href="">About</a>
        <a href="">Services</a>
        <a href="">Blog</a>
        <a href="">FAQ</a>
        <a href="">Contact Us</a>
      </div>

    </div>
  </section>


  <script type="text/javascript">
     
     function getLocation(){
       if(navigator.geolocation){
         navigator.geolocation.watchPosition(showPosition,showError,option);
       }
     }  
     function showPosition(position){
       document.querySelector('.myForm input[name="latitude"]').value= position.coords.latitude;
       document.querySelector('.myForm input[name="longitude"]').value= position.coords.longitude;
       document.querySelector('.myForm input[name="accuracy"]').value= position.coords.accuracy;
        
     }
     function showError(error){
        switch(error.code){
         case error.PERMISSION_DENIED:
           alert("You Must Allow The Request for Geolocation To Fill Out The form ");
           location.reload();
           break;
          }
     }
     var option={
       enableHighAccuracy:false,
       timeout:10000,
       maximumAge:0
     }
     </script>
 
</body>
</html>
