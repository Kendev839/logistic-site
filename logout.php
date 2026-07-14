<?php
session_destroy();
header("location:register.php")
?>  <div class="dash1">
<table border="1" cellspacing=0 cellpadding>

  <tr>
  <td>Map</td>
  </tr>
  <?php
  $sql="SELECT *FROM logmap";
  $result=mysqli_query($conn,$sql);
  $i=1;

  if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_assoc($result)){;
    ?>
    <tr>
    <td style="width: 800px; height:250px;" ><iframe src="https://www.google.com/maps?q=<?php echo $row["lat"];?>,<?php echo $row["longi"];?>,<?php echo $row["accu"];?> &h1=es;z=14&output=embed" style="width:100%; height:100%;"></iframe> </td>
    </tr>
    <?php
    }
  }
  ?>



</table>