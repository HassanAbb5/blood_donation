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
        $location = $row['location'];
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
                        
                        $get_pend_req = mysqli_query($db_conn, " SELECT * FROM request WHERE blood_type = '$blood_type' ");
                        if ($total_pend_req = mysqli_num_rows($get_pend_req)){
                          echo $total_pend_req;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="dash bi bi-clock-history complaints text-center text-warning"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Fitting Blood Requests</h6>
                </div>
                </a>
              </div>


              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="blood_requests.php" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_accp_req = mysqli_query($db_conn, " SELECT * FROM accepted_request WHERE donor_id = '$donor_id' ");
                        if ($total_accp_req = mysqli_num_rows($get_accp_req)){
                          echo $total_accp_req;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-check-all complaints text-center text-success"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Accepted Blood Requests</h6>
                </div>
                </a>
              </div>

              
              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="my_donations.php" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_donatns = mysqli_query($db_conn, " SELECT * FROM donation WHERE donor_id = '$donor_id' ");
                        if ($total_donatns = mysqli_num_rows($get_donatns)){
                          echo $total_donatns;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-droplet-half complaints text-center text-danger"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">My Total Blood Donations</h6>
                </div>
                </a>
              </div>

                        

              

              

              

            </div>
            <!--end child row-->



            

            <div class="row my-5">
                
                <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">My Recent Blood Donations</h4>


                <?php 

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

                    <?php 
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
                      <th scope="row"><?php echo $count; ?></th>
                      <td><?php echo $blood_type; ?></td>
                      <td><?php echo $quantity; ?>ML</td>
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
                      <td><?php if($status == 1){ echo 'Successful'; }else{ echo 'Unsuccessful'; } ?></td>
                      <td><?php echo date("j | m | Y", $donation_date); ?></td>
                      
                    </tr>
                    
                    <?php
                          //}//end if
                        }//end while
                      }//end while
                    ?>  

                  </tbody>
                </table>

            </div>
            <!--end table responsive-->

            <?php 
            }else{//end mysqli row > 0
            
              echo "<h3 class='my-4 p-2 text-center'>You've not made any Donations yet</h3>";

            }

             ?>

            </div>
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