<?php 
   session_start();
   if (isset($_SESSION['recipient_id']) ) {
   include 'database/db_conn.php'; 
   $page = 'donations';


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
    <title>Donations</title>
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
           
          <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Donations</h4>

          <div class="d-flex justify-content-end">
                  
            <a class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#record_offline_donation" aria-expanded="false" aria-controls="record_offline_donation">
              <i class="fa fa-plus"></i> Record offline donation
            </a>
          </div>

          
          <br>
          <?php //echo $dept, $session_id, $level, $semester; ?>
          <div class=" collapse col-11 col-md-9 col-lg-7 mx-auto border rounded p-3" id="record_offline_donation">
            
            <div class=" p-2">





          <?php 
            $errors = array( 'blood_type' => '', 'volume' => '', 'bag_num' => '', 'fullname' => '', 'phone_number' => '',  'lab_assistnt' => '');

            if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['record_offline_donation'])) {


              //if($verified == 1){

              if (empty($_POST['blood_type'])) {
                $errors['blood_type'] = 'Select blood type';
              } else {
                $blood_type = $_POST['blood_type'];
                                        
              }

              if (empty($_POST['fullname'])) {
                $errors['fullname'] = "Enter donor's fullname";
              } else {
                $fullname = $_POST['fullname'];
                                        
              }

              if (empty($_POST['phone_number'])) {
                $errors['phone_number'] = "Enter donor's phone number";
              } else {
                $phone_number = $_POST['phone_number'];
                                        
              }

              if (empty($_POST['volume'])) {
                $errors['volume'] = "Enter volume donated";
              } else {
                $volume = $_POST['volume'];
                                        
              }


              if (empty($_POST['bag_num'])) {
                $errors['bag_num'] = "Enter number of bags donated";
              } else {
                $bag_num = $_POST['bag_num'];
                                        
              }



              if (empty($_POST['lab_assistnt'])) {
                $errors['lab_assistnt'] = 'Select lab assistant';
              } else {
                $lab_assistnt = $_POST['lab_assistnt'];
                                        
              }


              if (array_filter($errors)) {
                //echo errors in the form
              }else{

                /*
                if (mysqli_query($db_conn, "INSERT INTO offline_donation (blood_type, quantity, donor_fullname, phone_number, lab_assistant) VALUES('$blood_type', '$post_quantity', '$fullname', '$phone_number', '$lab_assistnt')")) {

                  $get_blood = mysqli_query($db_conn, "SELECT * FROM inventory WHERE blood_type = '$blood_type' ");
                  $blood = mysqli_fetch_assoc($get_blood);
                  $bld_type = $blood['blood_type']; 
                  $bld_quantity = $blood['available_quantity'];

                  $new_blood_quantity = $bld_quantity + $post_quantity; 
                  if (mysqli_query($db_conn, "UPDATE inventory SET available_quantity = '$new_blood_quantity'  WHERE blood_type = '$blood_type' ")) {
                    ?>
                  <script type="text/javascript">
                    alert("Donation Recorded"); 
                  </script>
                  <?php 
                  }else{
                    ?>
                    <script type="text/javascript">
                      alert("Unable to Record donation"); 
                    </script>
                    <?php
                  }


                  
                }else{//end if
                  ?>
                    <script type="text/javascript">
                      alert("Not even able to record donation"); 
                    </script>
                    <?php
                }//end else
                */

                $i = 1;
                while( $i <= $bag_num ){

                  mysqli_query($db_conn, "INSERT INTO blood_bag (blood_type, volume, donor_fullname) VALUES('$blood_type', '$volume', '$fullname')");

                  $i++;

                }//end while

                $post_quantity = $volume * $bag_num;

                if (mysqli_query($db_conn, "INSERT INTO offline_donation (blood_type, quantity, donor_fullname, phone_number, lab_assistant) VALUES('$blood_type', '$post_quantity', '$fullname', '$phone_number', '$lab_assistnt')")) {

                  $get_blood = mysqli_query($db_conn, "SELECT * FROM inventory WHERE blood_type = '$blood_type' ");
                  $blood = mysqli_fetch_assoc($get_blood);
                  $bld_type = $blood['blood_type']; 
                  $bld_quantity = $blood['available_quantity'];

                  $new_blood_quantity = $bld_quantity + $post_quantity; 

                  mysqli_query($db_conn, "UPDATE inventory SET available_quantity = '$new_blood_quantity'  WHERE blood_type = '$blood_type' ")

                  ?>
                  <script type="text/javascript">
                    alert("Donation Recorded"); 
                  </script>
                  <?php 

                }else{
                  ?>
                    <script type="text/javascript">
                      alert("Unable to Record donation"); 
                    </script>
                  <?php
                }//end else



              }//end if array filter

            //}


            }//end isset check

           ?>
            
            
          <div class="card card-body px-3 mb-5">
            <h4 class="text-center">Record offline donation</h4>

            <form method="POST" action="" class="d-flex flex-column flex-md-row justify-content-around row">
                              
                <div class="form-group col-md-5 mb-3">
                  <label for="blood_type" class=""></label>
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
                  <label for="volume" class="">Volume(ML)</label>
                  <select class="form-select" id="volume" name="volume" aria-label="" required>
                    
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

                  <div class="text-danger"><?php echo $errors['volume']; ?></div>
                </div>



                <div class="form-group col-md-5 mb-3">
                  <label for="bag_num" class="">Bags donated</label>
                  <input type="number" class="form-control-plaintext border rounded px-3 text-capitalize" min="1" max="4" name="bag_num" id="bag_num" placeholder="Enter bag_num donated" required>
                  <div class="text-danger"><?php echo $errors['bag_num']; ?></div>
                </div>
                
                <div class="form-group col-md-5 mb-3">
                  <label for="fullname" class="">Donor's Fullname</label>
                  <input type="text" class="form-control-plaintext border rounded px-3 text-capitalize" name="fullname" id="fullname" placeholder="Enter donor's fullname" required>
                  <div class="text-danger"><?php echo $errors['fullname']; ?></div>
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="phone_number" class="">Donor's Phone number</label>
                  <input type="text" class="form-control-plaintext border rounded px-3 text-capitalize" name="phone_number" id="phone_number" placeholder="Enter donor's phone_number" required>
                  <div class="text-danger"><?php echo $errors['phone_number']; ?></div>
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="lab_assistnt" class="">Select Lab Assistant</label>
                  <?php 
                    $get_lab_assisnt = mysqli_query($db_conn, "SELECT * FROM lab_assistant ");

                   ?>
                  <select class="form-select" id="lab_assistnt" name="lab_assistnt" aria-label="" required>
                    <?php 
                      while( $lb_asst = mysqli_fetch_assoc($get_lab_assisnt)){
                     ?>
                    <option value="<?php echo $lb_asst['fullname']; ?>"><?php echo $lb_asst['fullname']; ?></option>
                    <?php 
                      }
                     ?>
                    
                  </select>

                  <div class="text-danger"><?php echo $errors['lab_assistnt']; ?></div>
                </div>

                

                <div class="form-group col-12 mb-1">
                  <input type="submit" name="record_offline_donation" class="btn btn-primary mt-4 d-block mx-auto" value="Record donation">
                </div>


              </form>                



          </div>



            </div>
          </div>








              <div class="row my-5">
                
                <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Blood Donations</h4>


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









              <div class="row mb-5">
                
                <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Offline Blood Donations</h4>


                <?php 

                  $res_off_donatns = mysqli_query($db_conn, "SELECT * FROM offline_donation ORDER BY donation_id DESC");
                  if (mysqli_num_rows($res_off_donatns) > 0){

                ?>

                <div class="table-responsive px-2 py-2">
         
                <table class="table align-middle">
                  <thead style="">
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Blood type</th>
                      <th scope="col">Quantity(ML)</th>
                      <th scope="col">Donor Fullname</th>
                      <th scope="col">Donor Phone number</th>
                      <th scope="col">Lab Assistant</th>
                      <th scope="col">Date</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php 
                        $count = 0;
                        while($count < mysqli_num_rows($res_off_donatns)){
                          while($off_donatn = mysqli_fetch_assoc($res_off_donatns)){
                            $count++;
                            //$donation_id = $off_donatn['donation_id'];
                            $donor_fullname = $off_donatn['donor_fullname'];
                            $dnr_phone_number = $off_donatn['phone_number'];
                            $quantity = $off_donatn['quantity'];
                            $blood_type = $off_donatn['blood_type'];
                            $lab_assistant = $off_donatn['lab_assistant'];
                            
                            //$donation_date = 

                            $offline_donation_date = strtotime($off_donatn['donation_date']);
                             
                    ?>

                    <tr>
                      <th scope="row"><?php echo $count; ?></th>

                      <td><?php echo $blood_type; ?></td>
                      <td><?php echo $quantity; ?> ML</td>
                      <td><?php echo $donor_fullname; ?></td>
                      <td><?php echo $dnr_phone_number; ?></td>
                      <td><?php echo $lab_assistant; ?></td>
                      <td><?php echo date("j | m | Y", $offline_donation_date); ?></td>
                      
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
            
              echo '<h3 class="my-4 p-2 text-center">No Offline Donations Exist currently</h3>';

            }

             ?>

            </div>






            

          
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