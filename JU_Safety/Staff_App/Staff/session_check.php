<?php

session_start();

include '../includes/config.php';

ini_set('session.gc_maxlifetime', 57600);
session_set_cookie_params(57600);



$S_ID = $_SESSION['S_Log'];



if ($_SESSION['S_Log']==''){
echo '<script language="JavaScript">
 document.location="../signin.php";
</script>';
}





$sql3 = mysqli_query($dbConn,"select * from staff where ID='$S_ID'");
$row3 = mysqli_fetch_array($sql3);
$Full_Name=$row3['Full_Name'];
$Category=$row3['Category'];					
$Password=$row3['Password'];
$Username=$row3['Username'];








?>