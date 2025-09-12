<?php 
   session_start();
   if (isset($_SESSION['recip_id']) ) {
     
   include 'database/db_conn.php'; 
   $page = 'dashboard';


   $recip_id = $_SESSION['recip_id']; 
 
   $get_recip = mysqli_query($db_conn, "SELECT * FROM recip WHERE recip_id = '$recip_id' ");
   $row = mysqli_fetch_assoc($get_recip);


   $email = $row['email'];
        
        $phone_number = $row['phone_number'];
        $name = $row['name'];
       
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

        
   
    <div class="row">
        
        <div class="col-0 col-lg-2 d-none d-lg-block ms-0" id="side-nav-id" style="background-color: #202936; ">
            <?php include 'sidenav.php'; ?>
        </div>
        <!--end sidebar col-->

        <div class="col-12 col-md-9 mx-auto">
           
            <h5 class="my-1 p-2 border border-start-0 border-end-0 text-center">Completed Blood Requests</h5>
            



              <?php
                //}//end if mysqli session
              
              $get_pndn_req = mysqli_query($db_conn, "SELECT * FROM rcpblood_request WHERE recip_id = '$recip_id' AND status = 'Accepted' ");
              if (mysqli_num_rows($get_pndn_req) > 0):                             

          ?>
          <div class="table-responsive" id="">
            
            <table class="table align-middle">
                    <thead style="">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Blood type</th>
                        <th scope="col">Quantity(ML)</th>

                        <th scope="col">Actual recipient's name</th>
                        <th scope="col">Medical Center name</th>
                        <th scope="col">Urgency Level</th>
                        <th scope="col">Contact number</th>
                        <th scope="col">Status</th>
                        <th scope="col">Release State</th>
                        <th scope="col">Date</th>
                        
                      </tr>
                    </thead>
                    <tbody>

                      <?php 
                        $count = 0;
                        while($count < mysqli_num_rows($get_pndn_req)){
                        while($bld_req = mysqli_fetch_assoc($get_pndn_req)){
                          $count++;
                          $rblood_request_id = $bld_req['rblood_request_id'];
                          $blood_type = $bld_req['blood_type'];
                          $quantity = $bld_req['quantity'];

                          $actual_name = $bld_req['actual_name'];
                          $hospital_name = $bld_req['hospital_name'];
                          $urgency_level = $bld_req['urgency_level'];
                          $contact_number = $bld_req['contact_number'];
                          
                          $status = $bld_req['status'];
                          $blood_release_state = $bld_req['blood_release_state'];
                          $created_at = strtotime($bld_req['created_at']);
                      ?>
                      
                      <tr>
                        <th scope="row"><?php echo $count; ?></th>
                        <td><?php echo $blood_type; ?></td>
                        <td><?php echo $quantity; ?> ML</td>
                        <td><?php echo $actual_name; ?></td>
                        <td><?php echo $hospital_name; ?></td>
                        <td><?php echo $urgency_level; ?></td>
                        <td><?php echo $contact_number; ?></td>
                        <td><?php echo $status; ?></td>
                        <td><?php echo $blood_release_state; ?></td>
                        <td><?php echo date("j | m | Y", $created_at); ?></td>
                        
                        
                        
                      </tr>

                    
          <?php 

                      }//end while mysqli fetch assoc
                    }//end while count



            ?>

                </tbody>
                </table>

            </div>


            <?php

          else:
            ?>
            <h2 class="text-center p-5 fw-bold">No completed blood requests blood requests yet</h2>
            <?php
          endif;

          ?>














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