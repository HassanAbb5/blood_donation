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

      .logo, .logo span{ font-weight: ; font-family: gothamB;  }
      .nav-link.active{ color: ; }
      nav.stick{ position: sticky; top: 0; z-index: 1000; }
      
      @media (min-width: 576px) { ... }

      @media (min-width: 768px) { ... }

      @media (min-width: 992px) { 

        
        .nav-link{ color: black; }
        
        a.nav-link:visited { color: #cc0000; }
        a.nav-link:hover { color: #cc0000; font-weight: bold; }
        a.nav-link:active { color: #cc0000; }


        .login, .sign_up { color: #cc0000; }
        a.login:hover, a.sign_up:hover { color: #cc0000; }
        .active{ color: #cc0000; font-weight: bold;}
        
       }

      @media (min-width: 1200px) { ... }

    </style>
    
</head>
<body>
 

    
    <nav class="navbar navbar-dark stick mb-0 bg-white" style="box-shadow: 0 4px 6px 0 rgba(0, 0, 0, 0.2);">
      <div class="container-fluid d-flex justify-content-between mx-2 mx-md-5">
        <a class="logo text-danger" href="index.php"> <span class="" style="color: darkblue;"> <img src="images/buklogo.png"> BUK</span> BLOOD DONATION</a>
        <button class="navbar-toggler d-inline-block d-md-none" style="background-color: #cc0000;" type="button" data-bs-toggle="offcanvas" data-bs-target="#nav-slide" aria-controls="nav-slide" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon " ></span>
        </button>
        
        <nav class="nav d-none d-md-flex">
          <a class="nav-link <?php if($page == 'home'){echo 'active';} ?>  nav-i" href="index.php">Home</a>

          

          <div class="dropdown">
            <a class="nav-link <?php if($page == 'donor_login'){echo 'active';} ?>  nav-i dropdown-toggle" href="#" role="button" id="donor" data-bs-toggle="dropdown" aria-expanded="false">
              Want to donate Blood?
            </a>
            <ul class="dropdown-menu" aria-labelledby="donor">
              <li><a class="dropdown-item login" href="./donor/index.php">Login</a></li>
              <li><a class="dropdown-item sign_up" href="./donor/register.php">Sign Up</a></li>
            </ul>
          </div>


          <div class="dropdown">
            <a class="nav-link <?php if($page == 'recip_login'){echo 'active';} ?>  nav-i dropdown-toggle" href="#" role="button" id="recip" data-bs-toggle="dropdown" aria-expanded="false">
              In need of Blood?
            </a>
            <ul class="dropdown-menu" aria-labelledby="recip">
              <li><a class="dropdown-item login" href="./recip/index.php">Login</a></li>
              <li><a class="dropdown-item sign_up" href="./recip/register.php">Sign Up</a></li>
            </ul>
          </div>


          <div class="dropdown">
            <a class="nav-link <?php if($page == 'recipient_login'){echo 'active';} ?>  nav-i dropdown-toggle" href="#" role="button" id="recipient" data-bs-toggle="dropdown" aria-expanded="false">
              A Blood specialist?
            </a>
            <ul class="dropdown-menu" aria-labelledby="recipient">
              <li><a class="dropdown-item login" href="./recipient/index.php">Login</a></li>
              <!--<li><a class="dropdown-item sign_up" href="./recipient/register.php">Sign Up</a></li>-->
            </ul>
          </div>

          <a class="nav-link <?php if($page == 'about_us'){echo 'active';} ?>  nav-i" href="about_us.php">About Us</a>
        </nav>

      </div>
    </nav>

    


    <div class="offcanvas offcanvas-start  w-75" tabindex="-1" id="nav-slide" aria-labelledby="offcanvasWithBackdropLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasWithBackdropLabel"></h5>
        <button type="button" class="btn-close text-reset bg-light" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body mx-auto">
        <nav class="nav d-block">
          <a class="nav-link <?php if($page == 'home'){echo 'active';} ?>  nav-i" href="index.php">Home</a>

          <div class="dropdown">
            <a class="nav-link <?php if($page == 'recipient_login'){echo 'active';} ?>  nav-i dropdown-toggle" href="#" role="button" id="recipient" data-bs-toggle="dropdown" aria-expanded="false">
              A blood Specialist?
            </a>
            <ul class="dropdown-menu" aria-labelledby="recipient">
              <li><a class="dropdown-item login" href="./recipient/index.php">Login</a></li>
              <li><a class="dropdown-item sign_up" href="./recipient/register.php">Sign Up</a></li>
            </ul>
          </div>

          <div class="dropdown">
            <a class="nav-link <?php if($page == 'donor_login'){echo 'active';} ?>  nav-i dropdown-toggle" href="#" role="button" id="donor" data-bs-toggle="dropdown" aria-expanded="false">
              Want to donate Blood?
            </a>
            <ul class="dropdown-menu" aria-labelledby="donor">
              <li><a class="dropdown-item login" href="./donor/index.php">Login</a></li>
              <li><a class="dropdown-item sign_up" href="./donor/register.php">Sign Up</a></li>
            </ul>
          </div>

          <a class="nav-link <?php if($page == 'about_us'){echo 'active';} ?>  nav-i" href="about_us.php">About Us</a>
        </nav>
      </div>
    </div>

   






</body>
</html>


