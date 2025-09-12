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
    <title>Blood Inventory</title>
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
           
          <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Blood Inventory (Blood Bags)</h4>

          <div class="d-flex justify-content-end d-none"> 
                  
            <a class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#withdraw_blood" aria-expanded="false" aria-controls="withdraw_blood">
              <i class="fa fa-plus"></i> Withdraw blood
            </a>
          </div>

          
          <br>
          <?php //echo $dept, $session_id, $level, $semester; ?>
          <div class=" collapse col-11 col-md-9 col-lg-7 mx-auto border rounded p-3" id="withdraw_blood">
            
            <div class=" p-2">





          <?php 
            





            if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['withdraw_bag'])) {


              //if($verified == 1){

              
              $bag_id = $_POST['bag_id'];
              $bag_volume = $_POST['bag_volume'];
              $bag_blood_type = $_POST['bag_blood_type'];
              
              

              if (array_filter($errors)) {
                //echo errors in the form
              }else{

                  $get_blood = mysqli_query($db_conn, "SELECT * FROM inventory WHERE blood_type = '$bag_blood_type' ");
                  $blood = mysqli_fetch_assoc($get_blood);
                  $bld_type = $blood['blood_type']; 
                  $bld_quantity = $blood['available_quantity'];

                  $new_blood_quantity = $bld_quantity - $bag_volume; 

                  if (mysqli_query($db_conn, "UPDATE inventory SET available_quantity = '$new_blood_quantity'  WHERE blood_type = '$bag_blood_type' ")) {
                    mysqli_query($db_conn, "DELETE FROM blood_bag WHERE bag_id= '$bag_id' ");

                    ?>
                  <script type="text/javascript">
                    alert("Blood Withdrawn"); 
                  </script>
                  <?php 
                  }else{
                    ?>
                    <script type="text/javascript">
                      alert("Unable to Withdraw blood"); 
                    </script>
                    <?php
                  }//end else

              }//end if array filter

            //}


            }//end isset check

           ?>
            
            
          <div class="card card-body px-3 mb-5">
            <h4 class="text-center">Withdraw Blood</h4>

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
                  <label for="quantity" class="">Quantity donated(ML)</label>
                  <input type="number" class="form-control-plaintext border rounded px-3 text-capitalize" name="quantity" id="quantity" placeholder="Enter quantity donated" required>
                  <div class="text-danger"><?php echo $errors['quantity']; ?></div>
                </div>
                
                               

                <div class="form-group col-12 mb-1">
                  <input type="submit" name="withdraw_blood" class="btn btn-primary mt-4 d-block mx-auto" value="Place Blood Withdrawal">
                </div>


              </form>                



          </div>



            </div>
          </div>








              <!--<div class="row my-5">
                
                


                <?php /*

                  $res_inventory = mysqli_query($db_conn, "SELECT * FROM inventory");
                  if (mysqli_num_rows($res_inventory) > 0){

                ?>

                <div class="table-responsive px-2 py-2">
         
                <table class="table align-middle">
                  <thead style="">
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Blood type</th>
                      <th scope="col">Available Quantity(ML)</th>
                      <th scope="col">Last updated</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php /*
                        $count = 0;
                        while($count < mysqli_num_rows($res_inventory)){
                          while($invntry = mysqli_fetch_assoc($res_inventory)){
                            $count++;
                            $inventory_id = $invntry['inventory_id'];
                            
                            $available_quantity = $invntry['available_quantity'];
                            $blood_type = $invntry['blood_type'];
                            


                            $date_updated = strtotime($invntry['date_updated']);                          
                    ?>

                    <tr>
                      <th scope="row"><?php /*echo $count; ?></th>
                      <td><?php //echo $blood_type; ?></td>
                      <td><?php //echo $available_quantity; ?> ML</td>
                      <td><?php //echo date("j | m | Y", $date_updated); ?></td>
                      
                    </tr>
                    
                    <?php
                          //}//end if
                        }//end while
                      }//end while
                    ?>  

                  </tbody>
                </table>

            </div>
            end table responsive-->

            <?php /*
            }else{//end mysqli row > 0
            
              echo '<h3 class="my-4 p-2 text-center">No Blood available currently</h3>';

            }
  */
             ?>

  <!--          </div>
            end second child row-->





            <div class="">
              
              <?php 

                $res_inventory = mysqli_query($db_conn, "SELECT * FROM inventory");
                if (mysqli_num_rows($res_inventory) > 0){
                  while($invntry = mysqli_fetch_assoc($res_inventory)){
                    $available_quantity = $invntry['available_quantity'];
                    $blood_type = $invntry['blood_type'];
              ?>
                    <h3 class="text-center my-4 border-top border-bottom fw-bold p-3"><?php echo $blood_type.'  ('.$available_quantity.' ML)' ; ?></h3>
                    <div class="d-flex justify-content-start row">
                    

                    <?php 
                      $get_bags = mysqli_query($db_conn, "SELECT * FROM blood_bag WHERE blood_type = '$blood_type' ");
                      if (mysqli_num_rows($get_bags) > 0){
                        while ($bag = mysqli_fetch_assoc($get_bags)) {
                          $bag_id = $bag['bag_id'];
                          $bag_blood_type = $bag['blood_type'];
                          $donor_fullname = $bag['donor_fullname'];
                          $bag_volume = $bag['volume'];
                          //$collection_date = $bag['collection_date'];

                          $exp_date = date('d-m-Y', strtotime($bag['collection_date'] . ' + 30 days'));

                          ?>

                        <div class="card mx-1 col-2 py-2 rounded shadow-sm mb-5">
                          <h1 class="text-center"><?php echo $bag_blood_type; ?>  <h5 class="text-center">(<?php echo $bag_volume; ?> ML)</h5> </h1>
                          <form class="mx-auto" method="POST" >
                            <input type="hidden" name="bag_id" value="<?php echo $bag_id; ?>">
                            <input type="hidden" name="bag_volume" value="<?php echo $bag_volume; ?>">
                            <input type="hidden" name="bag_blood_type" value="<?php echo $bag_blood_type; ?>">
                            <input type="submit" class="btn btn-sm btn-primary" value="Withdraw bag" name="withdraw_bag">
                          </form>
                          <small class="text-center d-block ">Donor: <?php echo $donor_fullname; ?></small>
                          <small class="text-center d-block ">Exp Date: <?php echo $exp_date; ?></small>
                        </div>

                        <?php
                          
                        }//end while
                      }else{//end if
                        ?>

                      <h5 class="text-center mb-5">No Available blood bags here!</h5>

                      <?php

                      }
                      ?>
                    </div>



              <?php 
                }//end while
              }else{
                ?>

                <h1 class="text-center"></h1>

                <?php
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