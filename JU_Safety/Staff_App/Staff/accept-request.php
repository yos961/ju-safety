<?php
session_start();



include '../includes/config.php';



$S_ID = $_SESSION['S_Log'];



$ID=$_GET['ID'];

require_once('../includes/config.php');


mysqli_query($dbConn,"update help_requests set Staff_ID='$S_ID', Status='Accepted' where ID='$ID'");

	  
echo "<script language='JavaScript'>
			  alert ('This Help Request Has Been Accepted Successfully !');
      </script>";
	  

	echo "<script language='JavaScript'>
document.location='myrequests.php';
        </script>";

?>