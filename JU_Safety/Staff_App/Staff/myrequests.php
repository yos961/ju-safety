<?php include 'session_check.php';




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
            
           
            
			
			
			
			<br><br>
			
			
<div class="col-12 col-lg-9 mt-4 mt-lg-0">
                            <div class="card">
                                <div class="card-header">
                                    <h5>My Help Requests</h5>
                                </div>
                                <div class="card-divider"></div>
                                <div class="card-table">
                                    <div class="table-responsive-sm">
                                        <table>
                                           <thead>
                    <tr>
                        <th>ID</th>
                        <th>Staff Name</th>
                        <th>Student Name</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Details</th>
                        <th>Picture</th>
                       
                        <th>Status</th>
                       
                        <th>Add Date / Time</th>
                        <th>Actions</th>


                    </tr>
                    </thead>
                    <tbody>
                    <?php
					$sql1 = mysqli_query($dbConn,"select * from help_requests where Staff_ID='$S_ID' order by ID DESC");
					while ($row1 = mysqli_fetch_array($sql1)){

						$ID = $row1['ID'];
						$Staff_ID = $row1['Staff_ID'];
						$Student_ID  = $row1['Student_ID'];
						$Category  = $row1['Category'];
						$Location  = $row1['Location'];
						$Details  = $row1['Details'];
						$Picture  = $row1['Picture'];
						$Status  = $row1['Status'];
					
					

						$Add_Date_Time  = $row1['Add_Date_Time'];


					$sql2 = mysqli_query($dbConn,"select * from staff where ID='$Staff_ID'");
					$row2 = mysqli_fetch_array($sql2);
					$Staff_Name = $row2['Full_Name'];

					$sql3 = mysqli_query($dbConn,"select * from students where ID='$Student_ID'");
					$row3 = mysqli_fetch_array($sql3);
					$Student_Name = $row3['Full_Name'];					

						?>
                    <tr class="grade">
                        <td><?php echo $ID; ?></td>
                        <td><?php echo $Staff_Name; ?></td>
                        <td><?php echo $Student_Name; ?></td>
                        <td><?php echo $Category; ?></td>
                        <td><?php echo $Location; ?></td>
                        <td><?php echo $Details; ?></td>
                        <td><img src="../../Administrator/<?php echo $Picture; ?>" width="100%"/></td>
                        
                        <td><?php echo $Status; ?></td>
                        <td><?php echo $Add_Date_Time; ?></td>
                       
					<td><center>
 
 

 
 
 <a href="JavaScript:if(confirm('Are You Sure To Update This Request ?')==true)
{location.replace('finish-request.php?ID=<?php echo $ID; ?>')}" class="btn btn-primary btn-sm" role="button">Finish</a></center></td>
 </tr>

                    <?php
					}
					?>

                    </tbody>

                    </table>
                                    </div>
                                </div>
                                <div class="card-divider"></div>
                                
                            </div>
                        </div>













			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
            
          
            
        </div>
        <!-- site__body / end -->
        <!-- site__footer -->
       
        <!-- site__footer / end -->
    </div>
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