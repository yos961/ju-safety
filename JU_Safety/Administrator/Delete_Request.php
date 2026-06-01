<?php
session_start();

$ID=$_GET['ID'];

require_once('../includes/config.php');


mysqli_query($dbConn,"delete from help_requests where ID='$ID'");



	  
echo "<script language='JavaScript'>
			  alert ('This Request Has Been Deleted Successfully !');
      </script>";
	  

	echo "<script language='JavaScript'>
document.location='View_Help_Requests_List.php';
        </script>";

?>