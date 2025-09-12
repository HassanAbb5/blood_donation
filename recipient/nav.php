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

      nav.stick{ position: sticky; top: 0; z-index: 1000; }
      
      @media (min-width: 576px) { ... }

      @media (min-width: 768px) { ... }

      @media (min-width: 992px) { 

        .nav-padd{ padding-left: 8rem; padding-right: 8rem; }
        
       }

      @media (min-width: 1200px) { ... }

    </style>
    
</head>
<body>

    <nav class="navbar navbar-dark stick" style="z-index: 1000; box-shadow: 0 4px 6px 0 rgba(0, 0, 0, 0.2);">
      <div class="container-fluid d-flex justify-content-between mx-md-5 nav-padd" style="">
        <a class="logo" href="#">Blood specialist: <?php echo $firstname; ?></a>
        
        
        <nav class="dropdown d-none d-lg-flex">
          <a class="dropdown-toggle nav-d" href="#" id="nav-drop" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-person-circle"></i></a>
          <ul class="dropdown-menu" aria-labelledby="nav-drop">
            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
            <li><a class="dropdown-item" href="logout.php" onclick="return confirm('Are you sure you want to logout?')">Logout</a></li>
          </ul>
        </nav>

        <button class="navbar-toggler d-inline-block d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#nav-slide" aria-controls="nav-slide" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

      </div>
    </nav>

    <div class="offcanvas offcanvas-start  w-75" style="background-color: #202936; padding-left: 0; padding-right: 0;" tabindex="-1" id="nav-slide" aria-labelledby="offcanvasWithBackdropLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasWithBackdropLabel"></h5>
        <button type="button" class="btn-close text-reset bg-light mb-0 pb-0" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body mx-auto">
        


        <nav class="off-nav">

          <div class="off-profile">

            <h1 class="text-center mx-auto mb-0 hshadow-sm bi bi-person-circle"><?php //str_split($firstname); echo $firstname[0];  ?></h1>
            <h5 class=" text-center pt-2 full-name"><?php echo $firstname; ?></h5>
            
          </div>

          <a href="dashboard.php" class="offlinks <?php echo(basename($_SERVER['PHP_SELF'])=="dashboard.php")?"offlink-active":""     //if($page='user_dashboard'){echo 'link-active';}else{echo '';} ?>" id="defaultopen"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>

          <a href="profile.php" class="offlinks <?php echo(basename($_SERVER['PHP_SELF'])=="profile.php")?"offlink-active":""  ?>" ><i class="bi bi-person-circle"></i><span>Profile</span></a>

          <a href="add_staff.php" class="offlinks <?php echo(basename($_SERVER['PHP_SELF'])=="add_staff.php")?"offlink-active":""  ?>"><i class="bi bi-clock-history"></i><span>Add Blood specialist</span></a>

          <a href="donations.php" class="offlinks <?php echo(basename($_SERVER['PHP_SELF'])=="donations.php")?"offlink-active":""  ?>"><i class="bi "></i><span>Donations</span></a>     

          <a href="blood_inventory.php" class="offlinks <?php echo(basename($_SERVER['PHP_SELF'])=="blood_inventory.php")?"offlink-active":""  ?>"><i class="bi bi-droplet-half"></i><span>Blood Inventory</span></a>

                              
          <a href="logout.php" name=""><i class="bi bi-box-arrow-left" onclick="return confirm('Are you sure you want to logout?')"></i><span>Log Out</span></a>
          
        </nav>


      </div>
    </div>

<!--
<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
  <div class="container-fluid px-md-5 mx-md-5">
    <a class="logo" href="index.php"><img src="images/tech_club2.png">FOC Past Q</a>
    <button class="navbar-toggler" style="color: white;" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header" style="background-color: var(--brand-color);">
        
        <button type="button" class="btn-close text-reset" style="background-color: white;" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body" style="background-color: var(--brand-color);">
        <div class="d-flex flex-column ">
          <div  class="text-center mx-auto">
            <a class="" href="index.php">Home</a>
          </div>
          <div  class="">
            <a class="" href="about_us.php">About Us</a>
          </div>
         
        </div>
        
      </div>
    </div>
  </div>
</nav>
-->



</body>
</html>

