<?php 
   session_start();
   if (isset($_SESSION['admin_fname']) && isset($_SESSION['admin_lname']) && isset( $_SESSION['admin_email']) && isset($_SESSION['admin_id']) ) {
     
   include 'database/db_conn.php'; 
   $page = 'dashboard';


   $admin_id = $_SESSION['admin_id'];
   $admin_email = $_SESSION['admin_email'];
   //$admin_username = $_SESSION['admin_username'];
   $admin_fname = $_SESSION['admin_fname'];
   $admin_lname = $_SESSION['admin_lname'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style type="text/css">

        
        .fadeInRight, .fadeInLeft, .fadeInDown{animation-duration: ;}
          .dash.bi-people,.dash.bi-building,.dash.bi-people-fill,.dash.bi-journals, .dash.bi-envelope-paper, .dash.bi-droplet-half{font-size: 2.4rem;}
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
           
            <h5 class="my-1 p-2 border border-start-0 border-end-0 text-center">Admin Dashboard</h5>

            <div class="row d-flex flex-row justify-content-around mt-3 mb-5 mx-2 mx-md-0">
      
              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="#" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_stff = mysqli_query($db_conn, " SELECT * FROM recipient ");
                        if ($total_stff = mysqli_num_rows($get_stff)){
                          echo $total_stff;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-people complaints text-center text-success"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Specialists</h6>
                </div>
                </a>
              </div>


              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="#" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_admin = mysqli_query($db_conn, " SELECT * FROM admin ");
                        if ($total_admin = mysqli_num_rows($get_admin)){
                          echo $total_admin;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-people complaints text-center text-success"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Administrators</h6>
                </div>
                </a>
              </div>


              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="#" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_dnrs = mysqli_query($db_conn, " SELECT * FROM donor ");
                        if ($total_dnrs = mysqli_num_rows($get_dnrs)){
                          echo $total_dnrs;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-people-fill complaints text-center text-success"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Donors</h6>
                </div>
                </a>
              </div>


              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="#" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_dec_req = mysqli_query($db_conn, " SELECT * FROM request ");
                        if ($total_dec_req = mysqli_num_rows($get_dec_req)){
                          echo $total_dec_req;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-envelope-paper complaints text-center text-primary"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Blood Requests</h6>
                </div>
                </a>
              </div>

              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="#" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_donatns = mysqli_query($db_conn, " SELECT * FROM donation ");
                        if ($total_donatns = mysqli_num_rows($get_donatns)){
                          echo $total_donatns;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-droplet-half  text-center text-danger"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Blood Donations</h6>
                </div>
                </a>
              </div>

              <div class="col-5 col-md-3 mx-1 mb-5">
                <a href="lab_assistants.php" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        
                        $get_asstnt = mysqli_query($db_conn, " SELECT * FROM lab_assistant ");
                        if ($total_asstnt = mysqli_num_rows($get_asstnt)){
                          echo $total_asstnt;
                        }else{ echo "0"; }
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-people  text-center text-danger"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Lab Assistants</h6>
                </div>
                </a>
              </div>

              <!--<div class="col-5 col-md-3 mx-1 mb-5">
                <a href="#" class="card-options">
                <div class="shadow-sm card wow fadeInDown row bg-white d-flex flex-row option justify-content-center">
                  <div class="col-8 py-4 text-black text-center">
                    <h1 class="font-gotham">
                      <?php 
                        /*
                        $get_donatns = mysqli_query($db_conn, " SELECT * FROM offline_donation ");
                        if ($total_donatns = mysqli_num_rows($get_donatns)){
                          echo $total_donatns;
                        }else{ echo "0"; }
                        */
                      ?>
                    </h1>    
                  </div>
                  <div class="col-4 d-flex justify-content-center align-items-center">
                    <h1 class=""><i class="bi dash bi-droplet-half complaints text-center text-warning"></i></h1>
                  </div>
                  <h6 class="text-muted text-center pb-2">Total Offline Donations</h6>
                </div>
                </a>
              </div>
              -->
              

            </div>
            <!--end child row-->



            <div class="row my-5">
                
                <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Recent Donations</h4>


                <?php 

                  $res_donatns = mysqli_query($db_conn, "SELECT * FROM donation ORDER BY donation_id DESC ");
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
                      <td>
                        <?php 
                        $get_donor_id = mysqli_query($db_conn, "SELECT * FROM donor WHERE donor_id = '$donor_id' ");
                            if (mysqli_num_rows($get_donor_id) > 0) {
                              $dnr = mysqli_fetch_assoc($get_donor_id);  
                              $dnr_username = $dnr['username'];
                              echo '@'.$dnr_username;
                            }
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
            
              echo '<h3 class="my-4 p-2 text-center">No Donations Exist currently</h3>';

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