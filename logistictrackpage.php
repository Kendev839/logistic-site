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
<body>
 <section class="trans1">
  <nav>
    <h2>Transportio</h2>
    <div  class="nav-links">
    <ul class="sidebar">
      <li onclick=hideSider()><i class="fa-solid fa-xmark"></i></li>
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
      <li class="menu-button" onclick=showSider()><i class="fa-solid fa-bars"></i></li>
     </ul>
    </div>
    </div>
  </nav>
</section>
<section>
  <div class="tracks">
  <form action="" method="post">
    <input type="text" name="tracking_number" placeholder="Tracking Number" class="trac">
    <input type="submit" name="Track" value="Track" class="sub">
  </form>
  </div>

  <?php
  if(isset($_POST["Track"])){
    $tracking_number=$_POST['tracking_number'];

    $sql="SELECT *FROM logmap WHERE track='$tracking_number'";
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0){
      while($row=mysqli_fetch_assoc($result)){
        ?>
        <div class="ray">
          <div class="ray-row">
          <form action="" method="POST">
           <table  class="ray1" width="500">
             <tr bgcolor="orange">
              <th width="100">Sender</th>
             </tr>
             <tr bgcolor="aqua">
              <td>Name:</td>
              <td><?php echo $row['sender_name']  ?></td>  
             </tr>
             <tr bgcolor="aqua">
              <td>email:</td>
              <td><?php echo $row['sender_email']  ?></td>  
            </tr>
            <tr bgcolor="aqua">
              <td>Address:</td>
              <td><?php echo $row['sender_address']  ?></td>  
            </tr>
            <tr bgcolor="aqua">
              <td>phone:</td>
              <td></td>  
            </tr>
  
           </table>
          </form>
        </div>
        <div class="ray-row">
          <form action="" method="POST">
           <table class="ray2"  width="500">
             <tr bgcolor="orange">
              <th  width="200" >Receiver</th>
             </tr>
             <tr bgcolor="aqua">
              <td>Name:</td>
              <td><?php echo $row['receiver_name']  ?></td>  
             </tr>
             <tr bgcolor="aqua">
              <td>email:</td>
              <td><?php echo $row['receiver_email']  ?></td>  
            </tr>
            <tr bgcolor="aqua">
              <td>Address:</td>
              <td><?php echo $row['receiver_address']  ?></td>  
            </tr>
            <tr bgcolor="aqua">
              <td>phone:</td>
              <td><?php echo $row['phone']  ?></td>  
            </tr>


           </table>
          </form>
        </div>
        
        <div class="ray-row">
          <form action="" method="POST">
           <table class="ray3" width="500">
             <tr >
              <th bgcolor="orange" width="200">Detail</th>
             </tr>
             <tr bgcolor="aqua">
              <td>Package Name:</td>
              <td><?php echo $row['package_name']  ?></td>  
             </tr>
             <tr bgcolor="aqua">
              <td>Depature Date:</td>
              <td><?php echo $row['depart_date']  ?></td>  
            </tr>
            <tr bgcolor="aqua">
              <td>Arrival Date:</td>
              <td><?php echo $row['arrival_date']  ?></td>  
            </tr>
            <tr bgcolor="aqua">
              <td>package Description:</td>
              <td><?php echo $row['package_desc']  ?></td>  
            </tr>
            <tr bgcolor="aqua">
              <td>Tracking Number:</td>
              <td><?php echo $row['track']  ?></td>  
            </tr>

           </table>
          </form>
        </div>
        <div class="ray-row">
          <form action="" method="POST">
           <table class="ray4" width="500">
             <tr bgcolor="orange" >
             <th width="200">Detail</th>
             </tr>
             <tr bgcolor="aqua">
              <td>Courier status:</td>
              <td><?php echo $row['courier_status']  ?></td>  
             </tr>
             <tr bgcolor="aqua">
              <td>Current Location:</td>
              <td class="location"><?php echo $row['current_location']  ?></td>  
            </tr>
            <tr bgcolor="aqua">
              <td>Product Image :</td>
              <td><img src="image/<?php echo $row['image_product'] ?>" width="65px" /></td>  
            </tr>
            <tr bgcolor="aqua">
              <td>Agent Image :</td>
              <td><img src="image/<?php echo $row['image_agent'] ?>" width="65px" /></td>  
            </tr>



           </table>

           
          </form>
        </div> 
         <div class="dash1">
         <table class="map1" border="1"   cellspacing=0 cellpadding>
        <tr>
          <th>Map</th>
        </tr>
        <tr>
          <td style="width: 600px; height:250px; position:relative; right:350px;" ><iframe src="https://www.google.com/maps?q=<?php echo $row["lat"];?>,<?php echo $row["longi"];?>,<?php echo $row["accu"];?> &h1=es;z=14&output=embed" style="width:250%; height:100%;"></iframe> </td>
            </tr>
        </tr>
  
     </table>
       

        </div>
        <?php
      }
    }
    else{
      echo"No result found";
    }
  }
  ?>
    
</section>

</section>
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
 
   const sideBar=document.querySelector(".sidebar");
 
   function showSider(){
    sideBar.style.display='flex';
   }

  function hideSider(){
    sideBar.style.display='none';
  }
  </script>
</body>
</html>

