<?php include 'session_check.php';














if(isset($_POST['Submit']))
{
	
	
	
	
	
$S_ID=mysqli_real_escape_string($dbConn,$_POST['S_ID']);
$Full_Name=mysqli_real_escape_string($dbConn,$_POST['Full_Name']);
$Username=mysqli_real_escape_string($dbConn,$_POST['Username']);








$query = mysqli_query($dbConn,"SELECT * FROM staff WHERE Username='$Username' AND ID!='$S_ID'"); 
		

if (mysqli_num_rows($query)>0)
{

$Error = 'Sorry ! This Username Is Already Exist !';




	
}
else
{





	



	$insert = mysqli_query($dbConn,"update staff set Username='$Username' where ID='$S_ID'");

	
	
	

	





$Error = 'Profile Information Updated !';






}
}





?>
<html lang="en" dir="ltr">

<head>
    <?php include 'styles.php'; ?>
	
	
	
	
	




</head>

<body>
    <!-- site -->
    <div class="site">
        <!-- site__mobile-header -->
        <header class="site__mobile-header" style="width: 100%; position: fixed; z-index: 1;">
            <div class="mobile-header" >
                <div class="container">
                    <div class="mobile-header__body">
                        <button class="mobile-header__menu-button" type="button">
                            <i class="fa fa-bars" aria-hidden="true" style="font-size:20px; color:#fff"></i>
                        </button>
                          
                               <h4 class="mobile-header__logo" style="color:#fff; margin-top:7px; margin-left:85px">JU Safety</h4>

                       
                       
                    </div>
                </div>
            </div>
        </header>
   
		
        <div class="site__body">
            
           
            
			
			<br>
			
			
			
            <div class="block-space block-space--layout--after-header"></div>
            <div class="block">
                <div class="container container--max--xl">
                    <div class="row">
                        <div class="col-12 col-lg-3 d-flex">
                            <div class="account-nav flex-grow-1">
                                <h4 class="account-nav__title">Navigation</h4>
                                <ul class="account-nav__list">
                                    <li class="account-nav__item   ">
                                        <a href="myaccount.php">My Account</a>
                                    </li>
                                    <li class="account-nav__item account-nav__item--active">
                                        <a href="edit-account.php">Edit Account</a>
                                    </li>
                                  
                                    <li class="account-nav__item ">
                                        <a href="change-password.php">Change Password</a>
                                    </li>
									
									
									
									
									
                                    
                                </ul>
                            </div>
                        </div>
                         <div class="col-12 col-lg-9 mt-4 mt-lg-0">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Edit Account</h5>
                                </div>
                                <div class="card-divider"></div>
                                <div class="card-body card-body--padding--2">
                                    <div class="row no-gutters">
									
									
									
				
				

				
				
                                        <div class="col-12 col-lg-7 col-xl-6">
										                <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>

										<form method="post" action="edit-account.php" enctype="multipart/form-data">
										
										<input type="hidden" name="S_ID" value="<?php echo $S_ID; ?>"/>
				
				
				
                                            <div class="form-group">
                                                <label >Username</label>
                                                <input type="text" class="form-control" name="Username" required value="<?php echo $Username; ?>" placeholder="Username">
                                            </div>
											
											
											
											
											
											
										
					
					
					
					
					
					
									
										   
										   
										   
										   
										   
                                            <div class="form-group mb-0">
                                               <center> <button class="btn btn-primary mt-3" type="submit" id="btnFetch" name="Submit">Change</button>
											   
											   
											   <script type="text/javascript">$(document).ready(function() {
$("#btnFetch").click(function() {
// disable button
$(this).prop("", true);
// add spinner to button
$(this).html(
'<i class="fa fa-circle-o-notch fa-spin"></i> loading'
);
});
}); </script>
											   
											   </center>
												
												
                                            </div>
											<br><br>
																<center><font style='color:red'><?php echo $Error; ?></font></center>

											
											</form>
											
                                        </div>
										
										
										
										
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       	
			
			
			
            
          
            
        </div>
        <!-- site__body / end -->
        <!-- site__footer -->
       
        <!-- site__footer / end -->
    </div>
    <!-- site / end -->
    <!-- mobile-menu -->
												<br><br>

   <?php
	include 'mobile-menu.php';
	?>    <!-- mobile-menu / end -->
    <!-- quickview-modal -->
   
  
    
    <!-- scripts -->
    <?php include 'scripts.php'; ?>
	
	
	
	
	
	
  <center>
 <ul class="nav" id="newdata2" style="visibility: <?php echo $nav_show; ?>">
  <a href="index.php"><i class="fa fa-home" style="color:#192836; font-size:20px !important" aria-hidden="true" ><br><font style="font-size:15px;">Home</font></i></a>
  <a href="myaccount.php"><i class="fa fa-user" style="color:#192836; font-size:20px !important" aria-hidden="true"><br><font style="font-size:15px">Profile</font></i></a>
  <a href="myaccount.php"><i class="fa fa-chevron-circle-left" style="color:#192836; font-size:20px !important" aria-hidden="true"><br><font style="font-size:15px">Back</font></i></a>
  </ul>
  </center>


</body>

</html>