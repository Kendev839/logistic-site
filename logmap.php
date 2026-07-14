<?php
include('logisticdb.php');

if(isset($_POST['submit'])){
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
  $firstname=$_POST['firstname'];
  $lastname=$_POST['lastname'];
  $email=$_POST['email'];
  $latitude=$_POST['latitude'];
  $longitude=$_POST['longitude'];
  $accuracy=$_POST['accuracy'];
  $product=$_POST['product'];
  $image_product=$_FILES["image_product"]["name"];
  $image_agent=$_FILES["image_agent"]["name"];
  $tempname=$_FILES["image_product"]["tmp_name"];
  $tempnames=$_FILES["image_agent"]["tmp_name"];
  $folder= "image/".$image_product;
  $folders= "image/".$image_agent; 
  
  $sql="INSERT INTO logmap(track,sender_name,sender_email,sender_address,receiver_name,
                 receiver_email,receiver_address,phone,package_name, depart_date,arrival_date,
                 package_desc,courier_status,current_location,firstname,lastname,email,lat,longi,accu,product,image_product,image_agent)
                    VALUES('$track','$sname','$semail','$sadress','$rname','$remail','$phone','$radress','$package_name',
                     '$depart_date','$arrival_date','$package_desc','$courier_status','$current_location','$firstname','$lastname','$email','$latitude','$longitude','$accuracy','$product',
                     '$image_product','$image_agent')";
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

      echo"
      <script>
      alert('Data Added Successfully');
      document.location.href='logisticdash.php';
      </script>
      "    
      ;  
    }    


         


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="logistic.css">
  <title>Document</title>
</head>
<body onload="getLocation();">
<section class="trans1">
  <nav>
    <h2>Transportio</h2>
    <div  class="nav-links">
    <ul class="sidebar">
      <li class="sidebar2"> <img src="crypto_img/closebar.jpg"></li>
      <li><a href="logistic.php">Home</a></li>
      <li><a href="">About</a></li>
      <li><a href="">Service</a></li>
      <li><a href="">Blog</a></li>
      <li><a href="logistictrackpage.php">Tracking</a></li>
     </ul>
     <ul class="homeon">
      <li class="hideOnmobile"><a href="logistic.php">Home</a></li>
      <li class="hideOnmobile"><a href="">About</a></li>
      <li class="hideOnmobile"><a href="">Service</a></li>
      <li class="hideOnmobile"><a href="">Blog</a></li>
      <li class="hideOnmobile"><a href="logistictrackpage.php">Tracking</a></li>
      <li  class="hideon"> <img src="crypto_img/sidebar.jpg"></li> 
     </ul>
    </div>
    </section>
  <div class="dorime">
    <form class="myForm" action="logmap.php" enctype="multipart/form-data" method="post" autocomplete="off">
      <div class="dorime1">
        <h1>Riders/Drivers</h1>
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
      <input type="text" name="firstname" placeholder="firstname"><br>
      <input type="text" name="lastname" placeholder="lastname"><br>
      <input type="text" name="email" placeholder="email"><br>
      <input type="text" name="latitude"><br>
      <input type="text" name="longitude"><br>
      <input type="text" name="accuracy"><br>
      <input type="text" name="product" placeholder="product"><br>
      <input type="file" name="image_product"><br>
      <input type="file" name="image_agent"><br>
      <button name="submit" value="submit"  class="sub">submit</button>
      </div>
    </form>
  </div>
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
    var option=   {
      enableHighAccuracy:false,
      timeout:10000,
      maximumAge:0
    }

    
    const closeBar=document.querySelector(".sidebar2");
    const sideBar=document.querySelector(".sidebar")
    const hideOn=document.querySelector(".hideon")

     closeBar.addEventListener("click", event => {
     sideBar.style.display="none";
})
    hideOn.addEventListener("click", event => {
    sideBar.style.display="flex";
})
  
  </script>
</body>
</html>