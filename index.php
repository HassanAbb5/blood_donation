<?php 
   session_start();
   include 'database/db_conn.php'; 
   $page = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style type="text/css">
        /*.get-ques:hover .fa-arrow-circle-right{ margin-left: 3px; animation-name: move-r; animation-duration: .2s;}
        @keyframes move-r{ 
            from{ margin-left:0px; } to{ margin-left: 3px; }
         } */

         img.homepage-img{ width: 100%; height: auto; }
         .home-row{ padding-top: 8rem; }
         
        /*.home-page{background-image: url(images/homepic.pn);}*/

        .get-ques:hover{  }
        a.card-options{text-decoration: none;}
        .large-icon{ font-size: 5rem; }
        .card-img{ width: auto; height:auto; }

        .main-txt{ margin-bottom:5rem; }
        .sub-txt{ margin-bottom: 1rem; }


        .diaplay_img{ width: 100%; }


        /* Small devices (landscape phones, 576px and up)*/
        @media (min-width: 576px) { 


        }

        /* Medium devices (tablets, 768px and up)*/
        @media (min-width: 768px) { 

            
            img.homepage-img{ width: 100%; height: auto; }
            .home-row div{ padding-top: 3rem; }

            .main-txt{ margin-bottom: 4rem; }
            .sub-txt{ margin-bottom: 0.5rem; }
        }

        /* Large devices (desktops, 992px and up)*/
        @media (min-width: 992px) { 

            .home-row div{ padding-top: 0rem; }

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
    <?php include 'nav.php'; ?>
    
   
    <div class="container-fluid home-page" style="background-color: ;">
         


        <div class="row home-row justify-content-center">

            <div class="d-block justify-content-center d-flex">
                <img src="images/buklogo.png" class="mx-auto">

            </div>
            <h1 class="text-center mb-5 fw-bold" style="color: darkblue;" >BUK <span class="text-danger">BLOOD DONATION</span> MANAGEMENT SYSTEM</h1>

            <img src="images/donationFact.jpg" class="d-block d-lg-none diaplay_img">
            <img src="images/giveblood.png" class="d-none d-lg-block diaplay_img">

        </div>
        <!--end row-->


        <br><br><br>
        <h2 class="text-center  p-1 mb-5"><span class="border border-dark border-end-0 border-start-0">Features</span></h2>
        <div class="row justify-content-around px-5">


            <div class="col-8 col-md-4 col-lg-3 pb-5 mx-md-2">
                <a href="#" class="card-options">
                <div class="shadow-sm card wow fadeInDown row p-2" data-wow-delay="0.1s">
                  <div class="col text-black text-center">
                    <img src="images/responsive.png" class="card-img">
                  </div>
                  <h3 class="text-dark text-center">Responsive</h3>
                </div>
                </a>
            </div>

            <div class="col-8 col-md-4 col-lg-3 pb-5 mx-md-2">
                <a href="#" class="card-options">
                <div class="shadow-sm card wow fadeInDown row p-2" data-wow-delay="0.1s">
                  <div class="col text-black text-center">
                    <img src="images/offline_.png" class="card-img">
                  </div>
                  <h3 class="text-dark text-center">Offline Donation</h3>
                </div>
                </a>
            </div>

            <div class="col-8 col-md-4 col-lg-3 pb-5 mx-md-2">
                <a href="#" class="card-options">
                <div class="shadow-sm card wow fadeInDown row p-2" data-wow-delay="0.1s">
                  <div class="col text-black text-center">
                    <img src="images/uir.png" class="card-img">
                  </div>
                  <h3 class="text-dark text-center">User Friendly</h3>
                </div>
                </a>
            </div>

        </div>
        <!--end row-->


    </div>

    

    <?php include 'footer.php'; ?>

    <?php include 'conns/js_links5.php'; ?>    
</body>
</html>