<?php    
     require('inc/essentials.php');
     require('inc/db_config.php');
      adminLogin();
?>



<!DOCTYPE html>
<html lang="en">
    <head>
          <meta charset="UTF-8">
          <meta http-equiv="X-UA-Compatible" content="IE=edge">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Admin Panel - Services</title>
          <style>
                            /* width */
                            ::-webkit-scrollbar {
                  width: 10px;
                }

                /* Track */
                ::-webkit-scrollbar-track {
                  background: #f1f1f1;
                }

                /* Handle */
                ::-webkit-scrollbar-thumb {
                  background:rgb(36,36,36);
                }

                /* Handle on hover */
                ::-webkit-scrollbar-thumb:hover {
                  background: #555;
                }
            </style>
           <?php require('inc/links.php');?>
    </head>
    <body class="bg-light">

   <?php require('inc/header.php');?>
    <div class="container-fluid" id="main-content">
      <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">Services Details</h3>
         <!---Features--->
             <div class="card border-0 shadow-sm mb-4">
                  <div class="card-body">

                      <div class="d-flex align-items-center justify-content-between mb-3">
                           
                            <button type="button" class="btn btn-dark shadow-none btn-sm " data-bs-toggle="modal" data-bs-target="#feature-s">
                            <i class="bi bi-pencil-square"></i>Add
                            </button>
                      </div>

                      <div class="table-responsive-md" style="height:350px; overflow-y:scroll;">
                              <table class="table table-hover border">
                                <thead class="sticky-top">
                                  <tr class="bg-dark text-light">
                                    <th scope="col">Sr_no</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col" width="10%">Duration(minutes)</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Instructions</th>
                                    <th scope="col">Gender Specification</th>
                                  </tr>
                                </thead>
                                <tbody>
                                   <?php
                                    $q = "SELECT * FROM `service`"; 
                                    $data = mysqli_query($con,$q);
                                    $i = 1;

                                    while($row = mysqli_fetch_assoc($data)){
                                      $seen ='';
                                      if($row['seen']!=1){
                                        $seen = "<a href='?seen=$row[sr_no]' class='btn btn-sm rounded-pill btn-primary'>Mark as read</a><br>";
                                      }
                                      $seen="<a href='?del=$row[sr_no]' class='btn btn-sm rounded-pill btn-danger mt-2'>Delete</a>";
                                      echo<<<query
                                          <tr>
                                            <td>$row[sr_no]</td>
                                          <td>$row[name]</td>
                                          <td>$row[price]</td>
                                          <td>$row[duration]</td>
                                           <td>$row[category]</td>
                                             <td>$row[instr]</td>
                                            <td>$row[gender]</td>
                                          </tr>
                                      query;
                                      $i++;
                                    }
                                   ?>
                                 
                                </tbody>
                              </table>
                      </div> 
                  </div>
            </div>
               <!---Facilities--->
           
        </div>
      </div>
    </div>
               <?php
                      $servername = "localhost"; // Change if needed
                      $username = "root"; // Change if your MySQL has a different user
                      $password = ""; // Change if your MySQL has a password
                      $database = "majorproject"; // Your database name

                      // Create connection
                      $conn = new mysqli($servername, $username, $password, $database);

                      // Check connection
                      if ($conn->connect_error) {
                          die("Connection failed: " . $conn->connect_error);
                      }

                      // Check if form data is sent
                      if ($_SERVER["REQUEST_METHOD"] == "POST") {
                          // Retrieve form data
                          $name = $_POST['name'];
                          $price = $_POST['price'];
                          $duration = $_POST['duration'];
                          $category = $_POST['category'];
                          $instr = $_POST['instr'];
                          $gender = $_POST['gender'];

                          // Prepare and execute SQL query
                          $sql = "INSERT INTO service (name, price, duration, category, instr, gender) 
                                  VALUES (?, ?, ?, ?, ?, ?)";
                          
                          $stmt = $conn->prepare($sql);
                          $stmt->bind_param("sissss", $name, $price, $duration, $category, $instr, $gender);

                          if ($stmt->execute()) {
                              echo "<script>alert('Service added successfully!'); window.location.href='../dashboard.php';</script>";
                          } else {
                              echo "<script>alert('Error: Could not add service.'); window.location.href='../dashboard.php';</script>";
                          }

                          $stmt->close();
                      }

              // Close connection
              $conn->close();
?>

          <!---Registration Modal--->
           <div class="modal fade" id="feature-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                 <div class="modal-dialog modal-lg">
                          <form id="feature_s_form" method="POST">
                          <div class="modal-content">
                          <div class="modal-header">
                      <h5 class="modal-title d-flex align-items-center"><i class="bi bi-person-lines-fill fs-3 me-2"></i></i>Services</h5>
                      <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                      <div class="container-fluid ">
                        <div class="row px-3">
                         

                        <div class="col-md-6 ps-0 mb-3">
                          <label class="form-label">Name</label>
                          <input name="name" type="text" class="form-control shadow-none"  required>
                        </div>

                        <div class="col-md-6 ps-0 mb-3">
                          <label class="form-label">Price</label>
                          <input name="price" type="text" class="form-control shadow-none"  required>
                        </div>

                        <div class="col-md-6 p-0 mb-3">
                          <label class="form-label">Duration</label>
                          <input name="duration"  type="text" class="form-control shadow-none">
                        </div>

                        <div class="col-md-12 p-0 mb-3">
                          <label class="form-label">Category</label>
                          <input name="category" type="text" class="form-control shadow-none" rows="1"  required>
                        </div>

                        <div class="col-md-6 ps-0 mb-3">
                          <label class="form-label">Instructions</label>
                          <input name="instr" type="text" class="form-control shadow-none">
                        </div>

                        <div class="col-md-6 p-0 mb-3">
                          <label class="form-label">Gender Specification</label>
                          <input name="gender" type="text" class="form-control shadow-none"  required>
                        </div>
                      <div class="text-center my-1">
                            <button type="submit" class="btn btn-dark shadow-none">SUBMIT</button>
                      </div>
                      </div>
              </form>
       </div>
    </div>
    <?php require('inc/script.php');?>
    <script src="scripts/services.js"></script>
 </body>
</html>