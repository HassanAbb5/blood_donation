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
    <title>Recipient Dashboard</title>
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
           
            <h5 class="my-1 p-2 border border-start-0 border-end-0 text-center">Dashboard</h5>

            <div class="row d-flex flex-row justify-content-around mt-3 mb-5 mx-2 mx-md-0">
      
              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="blood_requests.php" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_pend_req = mysqli_query($db_conn, " SELECT * FROM rcpblood_request WHERE recip_id = '$recip_id' AND status = '0' ");
                        if ($total_pend_req = mysqli_num_rows($get_pend_req)){
                          echo $total_pend_req;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="dash bi bi-clock-history complaints text-center text-warning"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Pending Blood Requests</h6>
                </div>
                </a>
              </div>


              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="blood_requests.php" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_accp_req = mysqli_query($db_conn, " SELECT * FROM rcpblood_request WHERE recip_id = '$recip_id' AND status = '1' ");
                        if ($total_accp_req = mysqli_num_rows($get_accp_req)){
                          echo $total_accp_req;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-check-all complaints text-center text-success"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Completed Blood Requests</h6>
                </div>
                </a>
              </div>

              
              
                        

            </div>
            <!--end child row-->









             <h4 class="text-center">Recent Pending Blood Requests</h4>

              <?php
                //}//end if mysqli session
              
              $get_pndn_req = mysqli_query($db_conn, "SELECT * FROM rcpblood_request WHERE recip_id = '$recip_id' AND status = '0' ");
              if (mysqli_num_rows($get_pndn_req) > 0):                             

          ?>
          <div class="table-responsive" id="">
            
            <table class="table align-middle">
                    <thead style="">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Blood type</th>
                        <th scope="col">Actual recipient's name</th>
                        <th scope="col">Medical Center name</th>
                        <th scope="col">Urgency Level</th>
                        <th scope="col">Contact number</th>

                        <th scope="col">View</th>
                        <th scope="col">Delete</th>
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
                          $actual_name = $bld_req['actual_name'];
                          $hospital_name = $bld_req['hospital_name'];
                          $urgency_level = $bld_req['urgency_level'];
                          $contact_number = $bld_req['contact_number'];
                          $actual_name = $bld_req['actual_name'];
                      ?>
                      
                      <tr>
                        <th scope="row"><?php echo $count; ?></th>
                        <td><?php echo $blood_type; ?></td>
                        <td><?php echo $actual_name; ?></td>
                        <td><?php echo $hospital_name; ?></td>
                        <td><?php echo $urgency_level; ?></td>
                        <td><?php echo $contact_number; ?></td>
                        <td><a href="view_request.php?request_id=<?php echo $rblood_request_id; ?>" class="btn btn-sm btn-primary">View</a></td>
                        <td>
                          <form method="POST" action="">
                            <input type="hidden" name="request_id" value="<?php echo $rblood_request_id; ?>">
                            <input class="ml-auto btn btn-danger btn-sm" type="submit" name="delete_request" value="Delete request">
                          </form>
                        </td>
                        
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
            <h2 class="text-center p-5 fw-bold">You've not made any blood requests yet</h2>
            <?php
          endif;

          ?>













            

            <!--<div class="row my-5">
                
                <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">My Recent Blood Donations</h4>


                <?php /*

                  $res_donatns = mysqli_query($db_conn, "SELECT * FROM donation WHERE donor_id = '$donor_id' ORDER BY donation_id DESC ");
                  if (mysqli_num_rows($res_donatns) > 0){

                ?>

                <div class="table-responsive px-2 py-2">
         
                <table class="table align-middle">
                  <thead style="">
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Blood type</th>
                      <th scope="col">Quantity(ML)</th>
                      <th scope="col">Donor</th>
                      <th scope="col">Status</th>
                      <th scope="col">Date</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php /*
                        $count = 0;
                        while($count < mysqli_num_rows($res_donatns)){
                          while($donatn = mysqli_fetch_assoc($res_donatns)){
                            $count++;
                            $donation_id = $donatn['donation_id'];
                            //$recipient_id = $donatn['recipient_id'];
                            $donor_id = $donatn['donor_id'];
                            $quantity = $donatn['quantity'];
                            $status = $donatn['status'];
                            $blood_type = $donatn['blood_type'];
                            //$donation_date = $donatn['donation_date'];

                            $donation_date = strtotime($donatn['donation_date']);                              
                    ?>

                    <tr>
                      <th scope="row"><?php //echo $count; ?></th>
                      <td><?php //echo $blood_type; ?></td>
                      <td><?php //echo $quantity; ?>ML</td>
                      <td>Me
                        <?php /*
                        $get_donor_id = mysqli_query($db_conn, "SELECT * FROM donor WHERE donor_id = '$donor_id' ");
                            if (mysqli_num_rows($get_donor_id) > 0) {
                              $dnr = mysqli_fetch_assoc($get_donor_id);  
                              $dnr_username = $dnr['username'];
                              echo '@'.$dnr_username;
                            }*/
                         ?>
                      </td>
                      <td><?php //if($status == 1){ echo 'Successful'; }else{ echo 'Unsuccessful'; } ?></td>
                      <td><?php //echo date("j | m | Y", $donation_date); ?></td>
                      
                    </tr>
                    
                    <?php/*
                          //}//end if
                        }//end while
                      }//end while
                      */
                    ?>  

                  </tbody>
                </table>

            </div>
            end table responsive-->

            <?php /*
            }else{//end mysqli row > 0
            
              echo "<h3 class='my-4 p-2 text-center'>You've not made any Donations yet</h3>";

            }*/

             ?>

            <!--</div>-->
            <!--end second child row-->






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