<?php 
   session_start();
   if (isset($_SESSION['recipient_id']) && isset($_GET['request_id']) ) {
   include 'database/db_conn.php'; 
   $page = 'view_request';


   $recipient_id = $_SESSION['recipient_id']; 
 
   $get_recipient = mysqli_query($db_conn, "SELECT * FROM recipient WHERE recipient_id = '$recipient_id' ");
   $row = mysqli_fetch_assoc($get_recipient);


   $firstname = $row['firstname'];
   $lastname = $row['lastname'];
   $email = $row['email'];


  $request_id = $_GET['request_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Request</title>
    <style type="text/css">

        
        .fadeInRight, .fadeInLeft, .fadeInDown{animation-duration: ;}
          .dash.bi-people,.dash.bi-building,.dash.bi-people-fill{font-size: 2.4rem;}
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
          .session-drop{ text-decoration: none; }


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
           
          <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Request Accepted Donors</h4>

          

          <h5 class="text-left"><a href="blood_requests.php" class="btn btn-primary"><i class="fa fa-chevron-left"></i>Back</a></h5>
          <br>
      


              <?php
                //}//end if mysqli session
              
              $get_accp_req = mysqli_query($db_conn, "SELECT * FROM accepted_request WHERE request_id = '$request_id' ");
              if (mysqli_num_rows($get_accp_req) > 0):                             

          ?>
          <div class="table-responsive" id="">
            
            <table class="table align-middle">
                    <thead style="">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Firstname</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone number</th>
                        <!--<th scope="col">Preferred L.G.A</th>-->
                        <th scope="col">Blood type</th>
                        
                        <th scope="col">Proceed/Donation</th>
                      </tr>
                    </thead>
                    <tbody>

                      <?php 
                        $count = 0;
                        while($count < mysqli_num_rows($get_accp_req)){
                        while($bld_req = mysqli_fetch_assoc($get_accp_req)){
                          $count++;

                          $accepted_request_id = $bld_req['accepted_request_id'];
                          $request_id = $bld_req['request_id'];
                          $donor_id = $bld_req['donor_id'];
                          $status = $bld_req['status'];
                          
                          $get_the_dnr = mysqli_query($db_conn, "SELECT * FROM donor WHERE donor_id = '$donor_id' ");
                          $the_dnr = mysqli_fetch_assoc($get_the_dnr);
                          $dnr_id = $the_dnr['donor_id'];
                          $dnr_fname = $the_dnr['firstname'];
                          $dnr_fullname = $the_dnr['firstname']. ' '.$the_dnr['lastname'];
                          $dnr_email = $the_dnr['email'];
                          $dnr_phone = $the_dnr['phone_number'];


                          $get_the_req = mysqli_query($db_conn, "SELECT * FROM request WHERE request_id = '$request_id' ");
                          $the_req = mysqli_fetch_assoc($get_the_req);
                          $d_blood_type = $the_req['blood_type'];
                          //$d_location = $the_req['pref_location'];
                      ?>
                      
                      <tr>
                        <th scope="row"><?php echo $count; ?></th>
                        <td><?php echo $dnr_fname; ?></td>
                        <td><?php echo $dnr_email; ?></td>
                        <td><?php echo $dnr_phone; ?></td>
                        <td><?php echo $d_blood_type; ?></td>
                        <!--<td><?php //echo $d_location; ?></td>-->
                        
                        <td>
                          <?php //echo $status;
                            if($status == '0'){
                           ?>
                          <a href="add_donation.php?request_id=<?php echo $request_id; ?>&accepted_request_id=<?php echo $accepted_request_id; ?>&donor_id=<?php echo $dnr_id; ?>&donor_fullname=<?php echo $dnr_fullname; ?>" class="btn btn-sm btn-primary">Proceed with donation</a>
                          <?php 
                            }else{
                           ?>
                           <a href="#" class="btn btn-sm btn-primary disabled">Completed</a>
                           <?php 
                            }//end else
                            ?>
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
            <h2 class="text-center p-5 fw-bold">No blood donors have accepted the request</h2>
            <?php
          endif;








          /*
            }else{//else if isset $_GET
              ?>
              <script type="text/javascript">
                location.href='courses.php';
              </script>
              <?php
            }//else isset $_GET
            */
           ?>

          
          <!--end child div-->

            


        </div>
        <!--end main col-->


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