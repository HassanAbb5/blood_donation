<?php 
   session_start();
   if (isset($_SESSION['donor_id']) ) {
     
   include 'database/db_conn.php'; 
   $page = 'dashboard';


   $donor_id = $_SESSION['donor_id']; 
 
   $get_donor = mysqli_query($db_conn, "SELECT * FROM donor WHERE donor_id = '$donor_id' ");
   $row = mysqli_fetch_assoc($get_donor);


   $firstname = $row['firstname'];
   $lastname = $row['lastname'];
   $email = $row['email'];
        $gender = $row['gender'];
        $available = $row['available'];
        $blood_type = $row['blood_type'];
        $phone_number = $row['phone_number'];
        $username = $row['username'];
        //$location = $row['location'];
        $dob = $row['dob'];
        $db_password = $row['password'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard</title>
    <style type="text/css">

        
        .fadeInRight, .fadeInLeft, .fadeInDown{animation-duration: ;}
          .dash.bi-people,.dash.bi-clock-history, .dash.bi-check-all, .dash.bi-droplet-half, .dash.bi-x-circle{font-size: 2.4rem;}
          .dash.bi-question-square, .dash.bi-lightbulb-fill, .dash.bi-calendar3{ font-size: 2.2rem; }
          /*i.bi.responded{font-size: 2.8rem;}*/
          a.card-options{text-decoration: none;}
          .card:hover{transform: translateY(3px); transition: 0.2s;}
          .option div h1,h6{font-size: 2rem;}
          .brand-color-blue{color: #0000e6;}
          .text-black{color: black;}
          .text-brown{color: #b35900;}
          td.message{max-width: 15rem; text-overflow: ellipsis; white-space: nowrap; overflow: hidden;}
          td.message::first-letter,.subject::first-letter{text-transform: capitalize;}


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
        include 'nav_style.php';
    ?>

</head>
<body>
    <?php include 'nav.php'; ?>

    <?php 

      if (isset($_POST['accept_request'])) {
                $request_id = $_POST['request_id'];

                if (mysqli_query($db_conn, "INSERT INTO accepted_request (request_id, donor_id, status) VALUES( '$request_id', '$donor_id', '0') ")) {
                  ?>
                  <script type="text/javascript">
                    alert("Blood request accepted"); 
                    //location.href="regd_courses.php";
                  </script>
                  <?php
                }else{
                  ?>
                  <script type="text/javascript">
                    alert("Unable to accept request"); 
                    
                  </script>
                  <?php
                }

              }//end if add/register a course to dept




     ?>
    
   
    <div class="row">
        
        <div class="col-0 col-lg-2 d-none d-lg-block ms-0" id="side-nav-id" style="background-color: #202936; ">
            <?php include 'sidenav.php'; ?>
        </div>
        <!--end sidebar col-->

        <div class="col-12 col-md-9 mx-auto">
           
            <h5 class="my-1 p-2 border border-start-0 border-end-0 text-center">Blood Requests</h5>
            <div class="d-flex justify-content-around flex-wrap">

            <?php 
                $get_req = mysqli_query($db_conn, "SELECT * FROM request WHERE blood_type = '$blood_type'  "); //AND pref_location = '$location'
                
                if(mysqli_num_rows($get_req) > 0){
                  while($req = mysqli_fetch_assoc($get_req)){

                    $request_id = $req['request_id'];
                    $blood_type = $req['blood_type'];
                    //$pref_location = $req['pref_location'];
                              
                        ?>
                        
                 
                                  
                <div class="card shadow mb-5 col-11 col-lg-3 pb-2 mx-3 ">
                    
                    <i class="bi bi-droplet-half text-center mt-2 mx-auto" style="font-size: 8rem;"></i>
                    <h6 class="poppinsSB text-center mt-2 mx-auto"> Blood type: <?php echo $blood_type; ?></h6>
                    <!--<h6 class=" text-center">Location: <?php //echo $pref_location; ?></h6>-->
                    <div class="d-flex justify-content-around">
                        <form method="POST" action="">
                            <input type="hidden" name="request_id" value="<?php echo  $request_id; ?>">
                            <?php 
                              $check_req = mysqli_query($db_conn, "SELECT * FROM accepted_request WHERE request_id = '$request_id' AND donor_id = '$donor_id' ");
                              if(mysqli_num_rows($check_req) > 0){
                             ?>
                             <div class="d-flex justify-content-center my-1"><input type="submit" value="Request accepted" name="accepted_request" class="btn btn-success btn-sm disabled"></div>
                             <?php 
                              }else{
                              ?>
                            <div class="d-flex justify-content-center my-1">
                              <form method="POST">
                                <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                                <input type="submit" value="Accept Request" name="accept_request" class="btn btn-success btn-sm">
                              </form>
                            </div>
                            <?php 
                              }//end else
                             ?>
                        </form>
                        <!--<a href="view_product.php?product_id=<?php //echo $product_id; ?>" class="btn btn-info btn-sm">View</a>-->
                    </div>
                </div>
                
                <?php
                    //}//end while $food = mysqli_fetch_assoc
                    ?>
                    
                    <?php
                    //
                }//end while count
              }else{//end if
                ?>
                  <h3 class="my-1 p-2 text-center">No Blood Requests match your profile preferences</h3>
                <?php
              }
              ?>
            <!--end child row-->
            </div>





        </div>
        <!--end main content col-->


    </div>
    <!--end parent row-->

    


    <?php include 'conns/js_links5.php'; ?>
    <script type="text/javascript">
        let screenWd = window.innerWidth;
        let sidenav = document.getElementById("side-nav-id");
        //let gt_sidenav = sidenav.classList.add('d-none');
        if (screenWd < 769) {
            sidenav.classList.add('d-none');
        }else{
            sidenav.classList.add('d');
        }
    </script>    
</body>
</html>
<?php }else{
  header("Location: index.php");
  exit();
}//end end isset session 
?>