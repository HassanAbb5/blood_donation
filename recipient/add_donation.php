<?php 
   session_start();
   if (isset($_SESSION['recipient_id']) && isset($_GET['request_id']) && isset($_GET['accepted_request_id']) && isset($_GET['donor_id']) ) {
   include 'database/db_conn.php'; 
   $page = 'add_donation';


   $recipient_id = $_SESSION['recipient_id']; 
 
   $get_recipient = mysqli_query($db_conn, "SELECT * FROM recipient WHERE recipient_id = '$recipient_id' ");
   $row = mysqli_fetch_assoc($get_recipient);


   $firstname = $row['firstname'];
   $lastname = $row['lastname'];
   $email = $row['email'];


  $request_id = $_GET['request_id'];
  $accepted_request_id = $_GET['accepted_request_id'];
  $donor_id = $_GET['donor_id'];
  $donor_fullname = $_GET['donor_fullname'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add donation</title>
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
           
          <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Record Donation</h4>

          

          <h5 class="text-left"><a href="view_request.php?request_id=<?php echo $request_id; ?>" class="btn btn-primary"><i class="fa fa-chevron-left"></i>Back</a></h5>
          <br>


          <?php 
            $errors = array( 'blood_type' => '', 'volume' => '', 'bag_num' => '', 'lab_assistnt' => '');

            if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['record_donation'])) {


              $donor_id = $_POST['donor_id'];
              $request_id = $_POST['request_id'];

              $blood_type = $_POST['blood_type'];
              //$location = $_POST['location'];

              
              if (empty($_POST['volume'])) {
                $errors['volume'] = "Select volume donated";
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
                if (mysqli_query($db_conn, "INSERT INTO donation (donor_id, request_id, blood_type, volume, status) VALUES('$donor_id', '$request_id', '$blood_type', '$volume', '1')")) {

                  $get_blood = mysqli_query($db_conn, "SELECT * FROM inventory WHERE blood_type = '$blood_type' ");
                  $blood = mysqli_fetch_assoc($get_blood);
                  $bld_type = $blood['blood_type']; 
                  $bld_quantity = $blood['available_quantity'];

                  $new_blood_quantity = $bld_quantity + $volume; 
                  if (mysqli_query($db_conn, "UPDATE inventory SET available_quantity = '$new_blood_quantity'  WHERE blood_type = '$blood_type' ")) {

                     
                    if (mysqli_query($db_conn, "UPDATE accepted_request SET status = '1'  WHERE accepted_request_id = '$accepted_request_id' ")) {
                    ?>
                    <script type="text/javascript">
                      alert("Donation Recorded"); 
                      location.href='donations.php';
                    </script>
                    <?php 
                    }else{
                      ?>
                      <script type="text/javascript">
                        alert("Unable to Record donation"); 
                      </script>
                      <?php
                    }//end if accepted request

                  }//end if inventory

                  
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

                  mysqli_query($db_conn, "INSERT INTO blood_bag (blood_type, volume, donor_fullname) VALUES('$blood_type', '$volume', '$donor_fullname')");

                  $i++;

                }//end while

                $post_quantity = $volume * $bag_num;

                if (mysqli_query($db_conn, "INSERT INTO donation (blood_type, quantity, donor_id, request_id, lab_assistant, status) VALUES('$blood_type', '$post_quantity', '$donor_id', '$request_id', '$lab_assistnt', '1' )")) {

                  $get_blood = mysqli_query($db_conn, "SELECT * FROM inventory WHERE blood_type = '$blood_type' ");
                  $blood = mysqli_fetch_assoc($get_blood);
                  $bld_type = $blood['blood_type']; 
                  $bld_quantity = $blood['available_quantity'];

                  $new_blood_quantity = $bld_quantity + $post_quantity; 
                  if (mysqli_query($db_conn, "UPDATE inventory SET available_quantity = '$new_blood_quantity'  WHERE blood_type = '$blood_type' ")) {

                     
                    if (mysqli_query($db_conn, "UPDATE accepted_request SET status = '1'  WHERE accepted_request_id = '$accepted_request_id' ")) {
                    ?>
                    <script type="text/javascript">
                      alert("Donation Recorded"); 
                      location.href='donations.php';
                    </script>
                    <?php 
                    }else{
                      ?>
                      <script type="text/javascript">
                        alert("Unable to Record donation"); 
                      </script>
                      <?php
                    }//end if accepted request

                  }//end if inventory

                  
                }else{//end if
                  ?>
                    <script type="text/javascript">
                      alert("Not even able to record donation"); 
                    </script>
                    <?php
                }//end else




              }//end if array filter

            //}


            }//end isset check

           ?>
      


          <div class="card card-body px-3 mb-5">
            <!--<h4 class="text-center">Record offline donation</h4>-->

            <form method="POST" action="" class="d-flex flex-column flex-md-row justify-content-around row">

              <?php 
                $get_req_dets = mysqli_query($db_conn, "SELECT * FROM request WHERE request_id = '$request_id' ");
                $reqq = mysqli_fetch_assoc($get_req_dets);
                $blood_type = $reqq['blood_type'];
                $location = $reqq['pref_location'];
               ?>


               <input type="hidden" class="" name="donor_id" value="<?php echo $donor_id; ?>" placeholder="" >
               <input type="hidden" class="" name="request_id" value="<?php echo $request_id; ?>" placeholder="" >

               
                              
                <!--<div class="form-group col-md-5 mb-3">
                  <label for="blood_type" class="">Blood type</label>
                  <select class="form-select" id="blood_type" name="blood_type" aria-label="" disabled>
                    <option value="<?php //echo $blood_type; ?>"> <?php// echo $blood_type; ?> </option>
                  </select>
                  <div class="text-danger"><?php //echo $errors['blood_type']; ?></div>
                </div>-->

                <div class="form-group col-md-5 mb-3">
                  <label for="blood_type" class="">Blood type</label>
                  <input type="text" class="form-control-plaintext border rounded px-3 text-capitalize" name="blood_type" value="<?php echo $blood_type; ?>" id="blood_type" placeholder="" >
                  <div class="text-danger"><?php echo $errors['blood_type']; ?></div>
                </div>

                <!--<div class="form-group col-md-5 mb-3">
                  <label for="quantity" class="">Quantity donated(ML)</label>
                  <input type="number" class="form-control-plaintext border rounded px-3 text-capitalize" name="quantity" id="quantity" placeholder="Enter quantity donated" required>
                  <div class="text-danger"><?php //echo $errors['quantity']; ?></div>
                </div>-->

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
                  <input type="number" class="form-control-plaintext border rounded px-3" min="1" max="4" name="bag_num" id="bag_num" placeholder="Enter no of blood bags donated" required>
                  <div class="text-danger"><?php echo $errors['bag_num']; ?></div>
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



                <!--<div class="form-group col-md-5 mb-3">
                  <label for="location" class="">Location (L.G.A)</label>
                  <input type="text" class="form-control-plaintext border rounded px-3 text-capitalize" name="location" value="<?php //echo $location; ?>" id="location" placeholder="">
                  <div class="text-danger"><?php //echo $errors['location']; ?></div>
                </div>-->
                          

                <div class="form-group col-12 mb-1">
                  <input type="submit" name="record_donation" class="btn btn-primary mt-4 d-block mx-auto" value="Record donation">
                </div>


              </form>                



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