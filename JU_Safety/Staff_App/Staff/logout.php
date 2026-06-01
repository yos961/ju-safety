<?php

session_start();

include "../includes/config.php";




$S_ID = $_SESSION['S_Log'];











$_SESSION['S_Log']=0;






	  
echo '<script language="JavaScript">
            document.location="../index.php";
        </script>';

?>