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
        $courieruser="SELECT *FROM logmap WHERE courier_status='picked'";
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
      <h2>Total Number 
        On Transit</h2>
      <?php
        $courieruser="SELECT *FROM logistictrack WHERE courier_status='On Transit'";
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
      <h1>Tracking Product</h1>
      
      
    </div>
   </div>
   <div class="dash1">
<table style="width: 80%", border="1" >
  <tr>
    <th>S/N</th>
    <th>Tracking Number</th>
    <th>Status</th>
    <th>Date Added</th>
    <th>Edit</th>
    <th>Delete</th>
  </tr>
  <?php
  $i=1;
  $sql="SELECT *FROM logmap";
  $result=mysqli_query($conn,$sql);
  if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_assoc($result)){
      $id=$row['id'];
  ?>
  <tr>
    <td><?php  echo $i++; ?></td>
    <td><?php echo $row['track'] ?></td>
    <td><?php echo $row['courier_status'] ?></td>
    <td><?php echo $row['depart_date'] ?></td>
    

    <td>
        <a href="logisticupdate.php?id=<?php echo $id;?>">update</a>
    </td>
    <td>
      <a href="logisticdel.php?id=<?php echo $id;?>">Delete</a>
    </td>
  </tr>

  <?php
 
    }
  }
  ?> 

</table>
</div>
 </div>
</body>
</html>




