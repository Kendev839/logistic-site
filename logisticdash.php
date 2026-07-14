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
 <div class="dash">
 
   <div class="dash-col">
    <div class="dash-row">
    <h2>Transportio</h2>
      <a href="logisticdash.php">Dashboard</a>
      <a href="logmap.php">Add Tracking</a>
      <a href="logisticprostatus.php">goods/product status</a>
      <a href="logmap.php">Driver/Rider</a>
      <a href="logdrivermap.php">Driver/Rider Map</a>
      <a href="logadmin.php">Transportio Admin</a>
      <a href="">Setting</a>
      <a href="">Logout</a>
    </div>
    <div class="eme1">
        <h1>Transportio Admin Panel</h1>
</div>
    <div class="dash-col1">
    <div class="dash-row1">
      <h2>Total Users</h2>
      <?php
        $loguser="SELECT *FROM logistic_table";
        $loguser_query=mysqli_query($conn,$loguser);
        if($loguser_total=mysqli_num_rows($loguser_query)){
          echo '<h2>'.$loguser_total.'</h2>';
        }
        else{
          echo'<h4>No Data</h4>';
        }
      ?>
     
    </div>
    <div class="dash-row1">
      <h2>Total Product Deliever</h2>
      <?php
        $courieruser="SELECT *FROM logistictrack WHERE courier_status='picked'";
        $courieruser_query=mysqli_query($conn,$courieruser);
        if($courieruser_total=mysqli_num_rows($courieruser_query)){
          echo '<h2>'.$courieruser_total.'</h2>';
        }
        else{
          echo'<h4>No Data</h4>';
        }
      ?>
    </div>
    <div class="dash-row1">
      <h2>Total Drivers/Riders</h2>
      <?php
        $courieruser="SELECT *FROM logmap";
        $courieruser_query=mysqli_query($conn,$courieruser);
        if($courieruser_total=mysqli_num_rows($courieruser_query)){
          echo '<h2>'.$courieruser_total.'</h2>';
        }
        else{
          echo'<h4>No Data</h4>';
        }
      ?>
    </div>
    <div class="dash-row1">
      <h2>Total Pending</h2>
      <?php
        $courieruser="SELECT *FROM logistictrack WHERE courier_status='pending'";
        $courieruser_query=mysqli_query($conn,$courieruser);
        if($courieruser_total=mysqli_num_rows($courieruser_query)){
          echo '<h2>'.$courieruser_total.'</h2>';
        }
        else{
          echo'<h4>No Data</h4>';
        }
      ?>
    </div>
    </div>
  
   </div>
   <hr class="hor">
   <div class="hr">
    <div class="hr1">
      <div class="hr2">
      <h1>Driver/Riders</h1>
      <form action='' method='post'>
      <input type="text" name="search" placeholder="Search Driver/Rider">
      <button class="search" name="submit">search</button>
      </form>
      </div>
      
    </div>
   </div>
   <div class="dash1">
  <table style="width: 80%", border="1">
  <?php
  if(isset($_POST['submit'])){
    $search=$_POST['search'];

    $sql="SELECT *FROM logmap where id like '%$search%' or firstname like '%$search%' or lastname like '%$search%' or product like '%$search%'";
    $result=mysqli_query($conn,$sql);
    if($result){
      if(mysqli_num_rows($result)>0){
        echo'
        <tr>
        <th>S/N</th>
        <th>firstname</th>
        <th>lastname</th>
        <th>product</th>
        <th>date</th>
        </tr>
        
        ';

        while($row=mysqli_fetch_assoc($result)){

       
        echo'
        <tr>
        <td>'.$row['id'].'</td>
        <td>'.$row['firstname'].'</td>
        <td>'.$row['lastname'].'</td>
        <td>'.$row['product'].'</td>
        <td>'.$row['date'].'</td>
       
        </tr>
        ';
        };
      }
      
    }
    else{
      echo'<h6>No data found</h6>';
    }
  }
  ?>
 
</table>
</div>
 </div>
</body>
</html>




