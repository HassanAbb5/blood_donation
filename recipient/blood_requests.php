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
           
          <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Blood Requests</h4>

          <div class="d-flex justify-content-end">
                  
            <a class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#make_request" aria-expanded="false" aria-controls="make_request">
              <i class="fa fa-plus"></i> Make Request
            </a>
          </div>

          
          <br>
          <?php //echo $dept, $session_id, $level, $semester; ?>
          <div class=" collapse col-11 col-md-9 col-lg-7 mx-auto border rounded p-3" id="make_request">
            
            <div class=" p-2">



            <?php 

             

              if (isset($_POST['delete_request'])) {
                $request_id = $_POST['request_id'];

                if (mysqli_query($db_conn, "DELETE FROM request WHERE request_id = '$request_id' ")) {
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
            $errors = array( 'blood_type' => '', 'location' => '');

            if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['make_request'])) {


              //if($verified == 1){

              if (empty($_POST['blood_type'])) {
                $errors['blood_type'] = 'Select blood type';
              } else {
                $blood_type = $_POST['blood_type'];
                                        
              }

              
              /*if (empty($_POST['location'])) {
                $errors['location'] = 'Select preferred L.G.A';
              } else {
                $location = $_POST['location'];
                                        
              }
              */


              if (array_filter($errors)) {
                //echo errors in the form
              }else{

                if (mysqli_query($db_conn, "INSERT INTO request (recipient_id, blood_type) VALUES( '$recipient_id', '$blood_type')")) {

                  ?>
                <script type="text/javascript">
                  alert("Request Created!"); 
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
                

                <!--
                <div class="form-group col-md-5 mb-3">
                  <label for="blood_type" class=""></label>
                  <select class="form-select" id="location" name="location" required>
                    
                            <option value="Kano Central">Kano Central</option>
                            <option value="Dala">Dala</option>
                            <option value="Dawakin Kudu">Dawakin Kudu</option>
                            <option value="Fagge">Fagge</option>
                            <option value="Garun Malam">Garun Malam</option>
                            <option value="Gazewa">Gazewa</option>
                            <option value="Gwale">Gwale</option>
                            <option value="Kano Municipil">Kano Municipil</option>
                            <option value="Kumbotso">Kumbotso</option>
                            <option value="Kura">Kura</option>
                            <option value="Madobi">Madobi</option>
                            <option value="Munjibir">Munjibir</option>
                            <option value="Nassarawa">Nassarawa</option>
                            <option value="Tarauni">tarauni</option>
                            <option value="Ungoggo">Ungoggo</option>
                            <option value="Warawa">Warawa</option>
                            <option value="Kano North">Kano North</option>
                            <option value="Bagwai">Bagwai</option>
                            <option value="Bichi">Bichi</option>
                            <option value="Dambatta">Dambatta</option>
                            <option value="Dawakin Tofa">Dawakin Tofa</option>
                            <option value="Gabasawa">Gabasawa</option>
                            <option value="Gwarzo">Gwarzo</option>
                            <option value="Kabo">Kabo</option>
                            <option value="Karaye">Karaye</option>
                            <option value="Kunchi">Kunchi</option>
                            <option value="Makoda">Makoda</option>
                            <option value="Rimin Gado">Rimin Gado</option>
                            <option value="Shanono">Shanono</option>
                            <option value="Tofa">Tofa</option>
                            <option value="Tsanyawa">Tsanyawa</option>
                            <option value="Kano South">Kano South</option>
                            <option value="Ajingi">Ajingi</option>
                            <option value="Albasu">Albasu</option>
                            <option value="Babeji">Babeji</option>
                            <option value="Bunkure">Bunkure</option>
                            <option value="Doguwa">Doguwa</option>
                            <option value="Garko">Garko</option>
                            <option value="Gaya">Gaya</option>
                            <option value="Kibiya">Kibiya</option>
                            <option value="Kiru">Kiru</option>
                            <option value="Rano">Rano</option>
                            <option value="Roggo">Roggo</option>
                            <option value="Sumaila">Sumaila</option>
                            <option value="Takai">Takai</option>
                            <option value="Tudun Wada">Tudun Wada</option>
                            <option value="Wudil">Wudil</option>
                          </select>
                          
                  <div class="text-danger"><?php //echo $errors['location']; ?></div>
                </div>
                -->

                

                <div class="form-group col-12 mb-1">
                  <input type="submit" name="make_request" class="btn btn-primary mt-4 d-block mx-auto" value="Create Request">
                </div>


              </form>                



          </div>



            </div>
          </div>













          <?php 

            

              /*$get_ses = mysqli_query($db_conn, "SELECT * FROM session WHERE session_id = '$session_id' ");
              if (mysqli_num_rows($get_ses) > 0){
                $the_sess = mysqli_fetch_assoc($get_ses);
                $start_end_sess = $the_sess['start_end'];   */           
              ?>

              <h4 class="text-center">Blood Requests</h4>

              <?php
                //}//end if mysqli session
              
              $get_bld_reqst = mysqli_query($db_conn, "SELECT * FROM request ");
              if (mysqli_num_rows($get_bld_reqst) > 0):                             

          ?>
          <div class="table-responsive" id="">
            
            <table class="table align-middle">
                    <thead style="">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Blood type</th>
                        <!--<th scope="col">Preferred L.G.A</th>-->
                        <th scope="col">View</th>
                        <th scope="col">Delete</th>
                      </tr>
                    </thead>
                    <tbody>

                      <?php 
                        $count = 0;
                        while($count < mysqli_num_rows($get_bld_reqst)){
                        while($bld_req = mysqli_fetch_assoc($get_bld_reqst)){
                          $count++;
                          $request_id = $bld_req['request_id'];
                          $blood_type = $bld_req['blood_type'];
                          $recipient_id = $bld_req['recipient_id'];
                          //$donor_id = $bld_req['donor_id'];
                          //$accepted = $bld_req['accepted'];
                          //$pref_location = $bld_req['pref_location'];
                          
                      ?>
                      
                      <tr>
                        <th scope="row"><?php echo $count; ?></th>
                        <td><?php echo $blood_type; ?></td>
                        <!--<td><?php //echo $pref_location; ?></td>-->
                        <!--<td>
                          
                          <?php/* 
                            $get_dnr = mysqli_query($db_conn, "SELECT * FROM donor WHERE donor_id = '$donor_id' ");
                            $dnrr = mysqli_fetch_assoc($get_dnr);
                            $dnr_usrnm = $dnrr['username'];
                            if ($accepted == 1) {
                              echo '@'.$dnr_usrnm.' Accepted';
                            }elseif($accepted == 2){
                              echo '@'.$dnr_usrnm.' Rejected';
                            }else{
                              echo 'Pending';
                            }*/

                          ?>
                        </td>-->
                        <td><a href="view_request.php?request_id=<?php echo $request_id; ?>" class="btn btn-sm btn-primary">View</a></td>
                        <td>
                          <form method="POST" action="">
                            <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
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
            <h2 class="text-center p-5 fw-bold">You've not made any blood requests</h2>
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