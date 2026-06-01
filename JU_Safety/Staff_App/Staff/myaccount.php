<?php
include 'session_check.php';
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
                                    <li class="account-nav__item  account-nav__item--active ">
                                        <a href="myaccount.php">My Account</a>
                                    </li>
                                    <li class="account-nav__item ">
                                        <a href="edit-account.php">Edit Account</a>
                                    </li>
                                  
                                    <li class="account-nav__item ">
                                        <a href="change-password.php">Change Password</a>
                                    </li>
									
									 
									

                                    
                                </ul>
                            </div>
                        </div>
                        <div class="col-12 col-lg-9 mt-4 mt-lg-0">
                            <div class="dashboard">
                                <div class="dashboard__profile card profile-card">
                                    <div class="card-body profile-card__body">
                                        <div class="profile-card__avatar">
                                            <img src="../images/final/user.png" alt="">
                                        </div>
                                        <div class="profile-card__name"><?php echo $Full_Name; ?></div>
										<br>
                                        <div class="profile-card__edit">
                                            <center><a href="edit-account.php" class="btn btn-primary btn-sm">Edit Account</a>
											
                                        </div>
                                    </div>
                                </div>
                                <div class="dashboard__address card address-card address-card--featured">
                                    <div class="address-card__body">
                                        <div class="address-card__name"><?php echo $Full_Name; ?></div>
                                      
                                      
                                    
                                        <div class="address-card__row">
                                            <div class="address-card__row-title">Username</div>
                                            <div class="address-card__row-content"><?php echo $Username; ?></div>
                                        </div>
										
										
										 <div class="address-card__row">
                                            <div class="address-card__row-title">Category</div>
                                            <div class="address-card__row-content"><?php echo $Category; ?></div>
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
	
	<br><br>
    <!-- site / end -->
    <!-- mobile-menu -->
    <?php
	include 'mobile-menu.php';
	?>
    <!-- mobile-menu / end -->
    <!-- quickview-modal -->
   
  
    
    <!-- scripts -->
    <?php include 'scripts.php'; ?>
	
	
	
	
	
	
  <center>
 <ul class="nav" id="newdata2" style="visibility: <?php echo $nav_show; ?>">
  <a href="index.php"><i class="fa fa-home" style="color:#192836; font-size:20px !important" aria-hidden="true" ><br><font style="font-size:15px;">Home</font></i></a>
  <a href="myaccount.php"><i class="fa fa-user" style="color:#192836; font-size:20px !important" aria-hidden="true"><br><font style="font-size:15px">Profile</font></i></a>
  <a href="index.php"><i class="fa fa-chevron-circle-left" style="color:#192836; font-size:20px !important" aria-hidden="true"><br><font style="font-size:15px">Back</font></i></a>
  </ul>
  </center>


</body>

</html>