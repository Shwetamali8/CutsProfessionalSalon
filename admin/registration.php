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
          <title>Admin Panel - Employee Report</title>
           <?php require('inc/links.php');?>
    </head>
    <body class="bg-light">

   <?php require('inc/header.php');?>
    <div class="container-fluid" id="main-content">
      <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">Registration Detail</h3>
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
                                <thead>
                                  <tr class="bg-dark text-light">
                                    <th scope="col">Sr_no</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone Number</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">Pin Code</th>
                                    <th scope="col">DOB</th>
                                    <th scope="col">Password</th>
                                  </tr>
                                </thead>
                                <tbody>
                                   <?php
                                    $q = "SELECT * FROM `registerdata`"; 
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
                                          <td>$row[email]</td>
                                          <td>$row[phonenumber]</td>
                                           <td>$row[address]</td>
                                             <td>$row[pincode]</td>
                                            <td>$row[dob]</td>
                                            <td>$row[password]</td>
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
    
          <!---Registration Modal--->
           <div class="modal fade" id="feature-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                 <div class="modal-dialog modal-lg">
                          <form id="feature_s_form">
                          <div class="modal-content">
                          <div class="modal-header">
                      <h5 class="modal-title d-flex align-items-center"><i class="bi bi-person-lines-fill fs-3 me-2"></i></i>User Registration</h5>
                      <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                                            <div class="modal-body">
                      <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">Note :- Your details must match with your ID(Aadhaar card,passport,driving license,etc)
                        that will be required during check-in.
                      </span>
                      </div>

                      <div class="container-fluid ">
                        <div class="row px-3">
                          <div class="col-md-6 ps-0 mb-3">
                          <label class="form-label">Name</label>
                          <input name="name" type="text" class="form-control shadow-none" required>
                        </div>

                        <div class="col-md-6 ps-0 mb-3">
                          <label class="form-label">Email</label>
                          <input name="email" type="email" class="form-control shadow-none"  required>
                        </div>

                        <div class="col-md-6 ps-0 mb-3">
                          <label class="form-label">Phone Number</label>
                          <input name="phonenum" type="number" class="form-control shadow-none"  required>
                        </div>

                        <div class="col-md-12 p-0 mb-3">
                          <label class="form-label">Address</label>
                          <textarea name="address" class="form-control shadow-none" rows="1"  required></textarea>
                        </div>

                        <div class="col-md-6 ps-0 mb-3">
                          <label class="form-label">Pin Code</label>
                          <input name="pincode" type="number" class="form-control shadow-none">
                        </div>

                        <div class="col-md-6 p-0 mb-3">
                          <label class="form-label">Date of Birth</label>
                          <input name="dob" type="date" class="form-control shadow-none"  required>
                        </div>

                        <div class="col-md-6 ps-0 mb-3">
                          <label class="form-label">Password</label>
                          <input name="pass" type="password" class="form-control shadow-none"  required>
                        </div>

                        <div class="col-md-6 p-0 mb-3">
                          <label class="form-label">Confirm Password</label>
                          <input name="cpass" type="password" class="form-control shadow-none"  required>
                        </div>
                      </div>
                      <div class="text-center my-1">
                            <button type="submit" class="btn btn-dark shadow-none">REGISTER</button>
                      </div>
                      </div>
                                          </form>
                                        </div>
                          </div>

       
    <?php require('inc/script.php');?>
       <script src="scripts/features_facilities.js"></script>
    </body>
    </html>