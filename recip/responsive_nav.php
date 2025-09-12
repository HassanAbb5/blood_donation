<?php 
   session_start();
   include 'database/db_conn.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style type="text/css">

        .offcanvas{ width: 100px; }


        /* Small devices (landscape phones, 576px and up)*/
        @media (min-width: 576px) { 


        }

        /* Medium devices (tablets, 768px and up)*/
        @media (min-width: 768px) { 

            
           
        }

        /* Large devices (desktops, 992px and up)*/
        @media (min-width: 992px) { 

            

         }

        /* Extra large devices (large desktops, 1200px and up)*/
        @media (min-width: 1200px) { ... }
    </style>
    

    <?php 
        include 'conns/css_links5.php';
        include 'general_styles.php'; 
    ?>

</head>
<body>
    
   <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBackdrop" aria-controls="offcanvasWithBackdrop">Enable backdrop (default)</button>



   <div class="offcanvas offcanvas-start bg-dark w-75" tabindex="-1" id="offcanvasWithBackdrop" aria-labelledby="offcanvasWithBackdropLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasWithBackdropLabel">Offcanvas with backdrop</h5>
        <button type="button" class="btn-close text-reset bg-light" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body text-light">
        <p>
            Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
            quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
            consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
            cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
            proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
      </div>
    </div>





    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvas" aria-labelledby="offcanvasLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasLabel">Offcanvas</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        Content for the offcanvas goes here. You can place just about any Bootstrap component or custom elements here.
      </div>
    </div>





    
    <nav class="navbar navbar-dark ">
      <div class="container-fluid d-flex justify-content-between mx-md-5">
        <a class="logo" href="index.php"><img src="images/tech_club2.png">FOC Past Q</a>
        <button class="navbar-toggler d-inline-block d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#nav-slide" aria-controls="nav-slide" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        
        <nav class="nav d-none d-md-flex">
          <a class="nav-link <?php if($page == 'home'){echo 'active';} ?>  nav-i" href="#">Home</a>
          <a class="nav-link <?php if($page == 'home'){echo 'active';} ?>  nav-i" href="#">About Us</a>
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
          <a class="nav-link <?php if($page == 'home'){echo 'active';} ?>  nav-i" href="#">Home</a>
          <a class="nav-link <?php if($page == 'home'){echo 'active';} ?>  nav-i" href="#">About Us</a>
        </nav>
      </div>
    </div>
    
    


    <?php include 'conns/js_links5.php'; ?>    
</body>
</html>