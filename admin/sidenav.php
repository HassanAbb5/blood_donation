
<!DOCTYPE html>
<html lang="en">
<head>
	<link rel="stylesheet" type="text/css" href="">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style type="text/css">


    	/*Extra small devices (portrait phones, less than 576px)
		No media query for `xs` since this is the default in Bootstrap */


    	body{margin: 0; padding: 0; background-color: rgba(0,0,0, 0.008); }
    	*{box-sizing: border-box; font-size: ; }
    	.side-nav{ width: 16.2%;	position: fixed; height: 100%; overflow: auto;	background-color: #1a1a00; opacity: ; z-index: ; }
		.side-nav a{ color: #fff; display: block;	border: 0;	margin: 0;	text-decoration: none; font-family: ; padding: 0.5rem 0.8rem; margin: 0rem 0; }
		.side-nav a i{ padding-right: 0.8rem;}
		.side-nav a:hover{ padding-left: .5rem;	color: orange;	background-color: #; }


		.main-content{	margin-left: 20%; padding: 2%;	}
		.profile{ display: flex;  flex-direction: column; margin-top: 3%; }
		.profile h1{/**text-transform: uppercase;  border-radius: 50%; display: block;  box-shadow: 0px 1px 3px  rgba(0,0,0, 0.1); padding: 0.1 1.1rem; background-color: #202936;*/  font-size: 2.5rem;  color: orange; text-shadow: 0px 1px 12px  rgba(0,0,0, 0.2);}
		.profile h5{text-transform: capitalize; color: white;}
		a.link-active{border-left: 4px solid orange; background-color: #; color: orange;}
		.bi{font-size: 1.2rem;}
		.bi-person, .bi-reply{font-size: 1.3rem;}
		.side-nav{ display: ; }


    	@media (min-width: 576px) { ... }

    	@media (min-width: 768px) { ... }

    	@media (min-width: 992px) { 

    		.side-nav{ display: ; }
    	 }

    	@media (min-width: 1200px) { ... }

    </style>
    
</head>
<body>
	
    		
		<nav class="side-nav mx-0">

			<div class="profile">

				<h1 class="text-center mx-auto mb-0 hshadow-sm bi bi-person-circle"></h1>
				<h5 class=" text-center pt-1 full-name"><?php echo $_SESSION['admin_fname']; ?></h5>
				
			</div>

			<a href="dashboard.php" class="option-links <?php echo(basename($_SERVER['PHP_SELF'])=="dashboard.php")?"link-active":"" ?>" id="defaultopen"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>

			<a href="profile.php" class="<?php echo(basename($_SERVER['PHP_SELF'])=="profile.php")?"link-active":""  ?>" ><i class="bi bi-person-circle"></i><span>Admin Profile</span></a>

			<a href="add_admin.php" class="<?php echo(basename($_SERVER['PHP_SELF'])=="add_admin.php")?"link-active":""  ?>"><i class="bi bi-person-plus"></i><span>Add Administrator</span></a>

			<a href="donations.php" class="<?php echo(basename($_SERVER['PHP_SELF'])=="donations.php")?"link-active":""  ?>"><i class="bi bi-droplet-half"></i><span>Blood donations</span></a>

			<a href="recipients.php" class="<?php echo(basename($_SERVER['PHP_SELF'])=="recipients.php")?"link-active":""  ?>"><i class="bi bi-people"></i><span>Blood Specialists</span></a>		

			<a href="donors.php" class="<?php echo(basename($_SERVER['PHP_SELF'])=="donors.php")?"link-active":""  ?>"><i class="bi bi-people-fill"></i><span>Blood Donors</span></a>			

						
			<a href="logout.php" name="" onclick="return confirm('Are you sure you want to logout?')"><i class="bi bi-box-arrow-left "></i><span>Log Out</span></a>
			
		</nav>
		

	






	

</body>
</html>