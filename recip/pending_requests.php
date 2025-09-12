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
           
            <h5 class="my-1 p-2 border border-start-0 border-end-0 text-center">Pending Blood Requests</h5>
            


            <div class="d-flex justify-content-end">
                  
            <a class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#make_request" aria-expanded="false" aria-controls="make_request">
              <i class="fa fa-plus"></i> Request for Blood
            </a>
          </div>




            <div class=" collapse col-11 col-md-9 col-lg-9 mx-auto border rounded p-3" id="make_request">
            
            <div class=" p-2">



            <?php 

             

              if (isset($_POST['delete_request'])) {
                $request_id = $_POST['request_id'];

                if (mysqli_query($db_conn, "DELETE FROM rcpblood_request WHERE rblood_request_id = '$request_id' ")) {
                  ?>
                  <script type="text/javascript">
                    alert("Request deleted"); 
                  </script>
                  <?php
                }else{
                  ?>
                  <script type="text/javascript">
                    alert("Unable to delete request"); 
                  </script>
                  <?php
                }

              }//end if add/register a course to dept


            ?>

          <?php 
            $errors = array( 'blood_type' => '', 'medical_facility_name' => '', 'actual_name' => '', 'urgency_level' => '', 'contact_number' => '', 'quantity' => '');

            if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['request_blood'])) {


              //if($verified == 1){

              if (empty($_POST['medical_facility_name'])) {
                $errors['medical_facility_name'] = 'Enter medical facility name';
              } else {
                $medical_facility_name = $_POST['medical_facility_name'];
                                        
              }

              
              if (empty($_POST['actual_name'])) {
                $errors['actual_name'] = 'Enter Actual Recipient name';
              } else {
                $actual_name = $_POST['actual_name'];
                                        
              }



               if (empty($_POST['contact_number'])) {
                $errors['contact_number'] = 'Enter contact number';
              } else {
                $contact_number = $_POST['contact_number'];
                                        
              }


              $urgency_level = $_POST['urgency_level'];
              $quantity = $_POST['quantity'];
              $dblood_type = $_POST['blood_type'];


              if (array_filter($errors)) {
                //echo errors in the form
              }else{

                if (mysqli_query($db_conn, "INSERT INTO rcpblood_request (recip_id, blood_type, hospital_name, actual_name, contact_number, urgency_level, quantity, status, blood_release_state) VALUES( '$recip_id', '$dblood_type', '$medical_facility_name', '$actual_name', '$contact_number', '$urgency_level','$quantity', 'Pending', 'Pending' )")) {

                  ?>
                <script type="text/javascript">
                  alert("Blood Request Created!"); 
                </script>

                <?php 
                }else{
                  ?>
                  <script type="text/javascript">
                    alert("Unable to Create Request"); 
                  </script>
                  <?php

                }//end else alert

              }//end if array filter

            //}


            }//end isset check

           ?>
            
            
          <div class="card card-body px-3 mb-5">
            <h4 class="text-center">Make Blood Request</h4>

            <form method="POST" action="" class="d-flex flex-column flex-md-row justify-content-around row">

                <div class="form-group col-10 col-lg-5 mx-auto">
                    <label for="actual_name" class=" col-form-label">Actual Blood Recipient name :</label>
                    <div class="col-">
                    <input type="text" class="form-control" name="actual_name" id="actual_name" placeholder="Enter actual blood recipient's name" required>
                    <div class="error"><?php echo $errors['actual_name']; ?></div>
                    </div>
                </div>


                <div class="form-group col-10 col-lg-5 mx-auto mb-3">
                    <label for="medical_facility_name" class=" col-form-label">Hospital/ Medical facility Name :</label>
                    <div class="col-">
                    <input type="text" class="form-control" value="" name="medical_facility_name" id="medical_facility_name" placeholder="Enter Fullname or Hospital name" required>
                    <div class="error"><?php echo $errors['medical_facility_name']; ?></div>
                    </div>
                </div>

                <br><br>

                              
                <div class="form-group col-md-5 mb-3">
                  <label for="blood_type" class="">Blood Type</label>
                  <select class="form-select" id="blood_type" name="blood_type" aria-label="" required>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                    <option value="A-">A-</option>
                    <option value="A+">A+</option>
                    <option value="B-">B-</option>
                    <option value="B+">B+</option>
                    <option value="AB-">AB-</option>
                    <option value="AB+">AB+</option>
                    
                  </select>

                  <div class="text-danger"><?php echo $errors['blood_type']; ?></div>
                </div>



                <div class="form-group col-md-5 mb-3">
                  <label for="quantity" class="">Blood Quantity Required (ML)</label>
                  <select class="form-select" id="quantity" name="quantity" aria-label="" required>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="150">150</option>
                    <option value="200">200</option>
                    <option value="250">250</option>
                    <option value="300">300</option>
                    <option value="350">350</option>
                    <option value="400">400</option>
                    <option value="450">450</option>
                    <option value="500">500</option>
                    
                  </select>

                  <div class="text-danger"><?php echo $errors['quantity']; ?></div>
                </div>



                <div class="form-group col-md-5 mb-3">
                  <label for="urgency_level" class="">Urgency Level</label>
                  <select class="form-select" id="urgency_level" name="urgency_level" aria-label="" required>
                    <option value="High">High</option>
                    <option value="Medium">Medium</option>
                    <option value="Low">Low</option>                    
                  </select>

                  <div class="text-danger"><?php echo $errors['urgency_level']; ?></div>
                </div>


                <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="contact_number" class=" col-form-label">Phone number to contact:</label>
                          <div class="col-">
                            <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="Enter phone number to contact" required>
                            <div class="error"><?php echo $errors['contact_number']; ?></div>
                          </div>
                        </div>

                


                <div class="form-group col-12 mb-1">
                  <input type="submit" name="request_blood" class="btn btn-primary mt-4 d-block mx-auto" value="Request Blood">
                </div>


              </form>                



          </div>



            </div>
          </div>










           <h4 class="text-center">Pending Blood Requests</h4>

              <?php
                //}//end if mysqli session
              
              $get_pndn_req = mysqli_query($db_conn, "SELECT * FROM rcpblood_request WHERE recip_id = '$recip_id' AND status = 'Pending' ");
              if (mysqli_num_rows($get_pndn_req) > 0):                             

          ?>
          <div class="table-responsive" id="">
            
            <table class="table align-middle">
                    <thead style="">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Blood type</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Actual recipient's name</th>
                        <th scope="col">Medical Center name</th>
                        <th scope="col">Urgency Level</th>
                        <th scope="col">Contact number</th>
                        <th scope="col">Status</th>
                        <th scope="col">Date</th>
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
                          $quantity = $bld_req['quantity'];
                          $actual_name = $bld_req['actual_name'];
                          $hospital_name = $bld_req['hospital_name'];
                          $urgency_level = $bld_req['urgency_level'];
                          $contact_number = $bld_req['contact_number'];
                          $status = $bld_req['status'];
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
                        <td><?php echo date("j | m | Y", $created_at); ?></td>
                        
                        <!--<td><a href="view_request.php?request_id=<?php //echo $rblood_request_id; ?>" class="btn btn-sm btn-primary">View</a></td>-->
                        <td>
                          <form method="POST" action="">
                            <input type="hidden" name="request_id" value="<?php //echo $rblood_request_id; ?>">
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
            <h2 class="text-center p-5 fw-bold">No pending blood requests yet</h2>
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