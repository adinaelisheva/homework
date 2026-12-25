<?php
  include("common.php"); 
  date_default_timezone_set('America/New_York');
  $nowdate = time();
  $nowdatestr = date("Y-m-d 00:00:00.000", $nowdate);

  $query = "SELECT * FROM `items` WHERE ((done IS NULL) OR (daily = 1 AND done < '$nowdatestr')) ORDER BY due asc;";

  $res = mysqli_query($con, $query) or die(mysqli_error($con));
  if(!$res) {
    exit();
  }

  $now = 0;
  $soon = 0;
  $nowtime = time();
  $twodays = 2*60*60*24;
  while($row = mysqli_fetch_array($res)){
    $duestr = $row['due'];
    if ($row['daily']) {
      $duedate = time();
    } else {
      $duedate = strtotime($duestr);
    }
    if ($duedate - $nowtime <= 0) {
      $now += 1;
    } else if (($duedate - $nowtime) < $twodays) {
      $soon += 1;
    }
  }
  echo("{\"now\": $now, \"soon\": $soon}")  

?>
