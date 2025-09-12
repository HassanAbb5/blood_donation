<?php 
   session_start();
   if (isset($_SESSION['recipient_id']) ) {
   include 'database/db_conn.php'; 
   $page = 'blood_requests';


   $recipient_id = $_SESSION['recipient_id']; 
 
   $get_recipient = mysqli_query($db_conn, "SELECT * FROM recipient WHERE recipient_id = '$recipient_id' ");
   $row = mysqli_fetch_assoc($get_recipient);


   $firstname = $row['firstname'];
   $lastname = $row['lastname'];
   $email = $row['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Requests</title>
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

      <?php 
      /*
        if (isset($_GET['dept']) && isset($_GET['level']) && isset($_GET['semester'])) {
              
              $dept = $_GET['dept'];
              //$session_id = $_GET['session'];
              $level = $_GET['level'];
              $semester = $_GET['semester'];
  */
      ?>
        
        <div class="col-0 col-lg-2 d-none d-lg-block ms-0" id="side-nav-id" style="background-color: #202936; ">
            <?php include 'sidenav.php'; ?>
        </div>
        <!--end sidebar col-->

        <div class="col-12 col-md-9 mx-auto">
           
          <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Recipient Blood Requests</h4>

          <div class="d-flex justify-content-end">
                  
            <a class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#make_request" aria-expanded="false" aria-controls="make_request">
              <i class="fa fa-plus"></i> Make Request
            </a>
          </div>

          
          <br>
          <?php 

            if ($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['accept_request'])) {
              $request_id = $_POST['request_id'];

              if( mysqli_query($db_conn, "UPDATE rcpblood_request SET status = 'Accepted'  WHERE rblood_request_id = '$request_id' ")){
                ?>
                <script type="text/javascript">
                  alert("Blood Request Accepted"); 
                </script>

                <?php 
              }else{
                ?>
                <script type="text/javascript">
                  alert("Unable to accept blood request"); 
                </script>

                <?php 
              }
            }//end if isset





            if ($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['reject_request'])) {
              $request_id = $_POST['request_id'];

              if( mysqli_query($db_conn, "UPDATE rcpblood_request SET status = 'Rejected'  WHERE rblood_request_id = '$request_id' ")){
                ?>
                <script type="text/javascript">
                  alert("Blood Request Rejected"); 
                </script>

                <?php 
              }else{
                ?>
                <script type="text/javascript">
                  alert("Unable to reject blood request"); 
                </script>

                <?php 
              }
            }//end if isset




            if ($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['release_blood'])) {
              $request_id = $_POST['request_id'];

              if( mysqli_query($db_conn, "UPDATE rcpblood_request SET blood_release_state = 'Released' ")){
                ?>
                <script type="text/javascript">
                  alert("Blood Bags Released"); 
                  //location.href="blood_inventory.php";
                </script>

                <?php 
              }else{
                ?>
                <script type="text/javascript">
                  alert("Unable to release blood bags"); 
                </script>

                <?php 
              }
            }//end if isset




          ?>



            






              <?php
                //}//end if mysqli session
              
              $get_pndn_req = mysqli_query($db_conn, "SELECT * FROM rcpblood_request ");
              if (mysqli_num_rows($get_pndn_req) > 0):                             

          ?>
          <div class="table-responsive>>>>>" id="">
            
            <table class="table align-middle">
                    <thead style="">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Blood type</th>
                        <th scope="col">Quantity (ML)</th>
                        <th scope="col">Actual recipient's name</th>
                        <th scope="col">Medical Center name</th>
                        <th scope="col">Urgency Level</th>
                        <th scope="col">Contact number</th>
                        <!--<th scope="col">Status</th>-->
                        <th scope="col">Accept/Reject</th>
                        <th scope="col">Blood Release</th>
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
                        <!--<td><?php //echo $status; ?></td>-->
                        
                          <?php 
                            if ($status == 'Pending' ) {
                              ?>
                              <td>
                                <form method="POST">
                                  <input type="hidden" name="request_id" value="<?php echo $rblood_request_id; ?>">
                                  <input type="submit" name="accept_request" value="Accept" class="btn btn-primary btn-sm m-1">
                                </form>
                                <form method="POST">
                                  <input type="hidden" name="request_id" value="<?php echo $rblood_request_id; ?>">
                                  <input type="submit" name="reject_request" value="Reject" class="btn btn-danger btn-sm">
                                </form>
                              </td>
                              
                                
                              
                              <?php
                            }elseif ($status == 'Accepted' ) {
                              ?>
                              <td>
                                <form method="POST">
                                  <input type="hidden" name="request_id" value="<?php echo $rblood_request_id; ?>">
                                  <input type="submit" name="" value="Accepted" class="btn btn-primary btn-sm disabled" >
                                </form>
                              </td>
                              
                              <?php
                            }else {
                              ?>
                              <td>
                                <form method="POST">
                                  <input type="hidden" name="request_id" value="<?php echo $rblood_request_id; ?>">
                                  <input type="submit" name="" value="Rejected" class="btn btn-danger btn-sm disabled" >
                                </form>
                              </td>
                              
                              <?php
                            }
                           ?>
                            
                           <?php 
                            if ($blood_release_state == 'Pending' && $status == 'Accepted') {
                              ?>
                              <td>
                                <div class="dropdown">
                                  <a class="btn btn-primary btn-sm dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                    Release Blood
                                  </a>

                                  <ul class="dropdown-menu" style="z-index: 10000;" aria-labelledby="dropdownMenuLink">
                                    <li><a class="dropdown-item" href="blood_inventory.php">Step 1: Click to Release Blood</a></li>
                                    
                                    <form method="POST">
                                      <input type="hidden" name="request_id" value="<?php echo $rblood_request_id; ?>">
                                      <input type="submit" name="release_blood" value="Step 2: Complete Blood Release process" class="dropdown-item" >
                                    </form>
                                  </ul>
                                </div>
                                
                              </td>
                              
                              <?php
                            }elseif($blood_release_state == 'Released' && $status == 'Accepted') {
                              ?>
                              <td>
                                <form method="POST">
                                  <input type="hidden" name="request_id" value="<?php echo $rblood_request_id; ?>">
                                  <input type="submit" name="" value="Released" class="btn btn-primary btn-sm disabled" >
                                </form>
                              </td>
                              
                              <?php
                            }else {
                              ?>
                              <td>
                                <form method="POST">
                                  <input type="hidden" name="request_id" value="<?php echo $rblood_request_id; ?>">
                                  <input type="submit" name="" value="Released Blood" class="btn btn-primary btn-sm disabled" >
                                </form>
                              </td>
                              
                              <?php
                            }//end else

                            ?>





                        <td><?php echo date("j | m | Y", $created_at); ?></td>
                        
                        <!--<td><a href="view_request.php?request_id=<?php //echo $rblood_request_id; ?>" class="btn btn-sm btn-primary">View</a></td>-->
                        
                        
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