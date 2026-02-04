<?php     
     require('inc/essentials.php');
     require('inc/db_config.php');
adminLogin();

if(isset($_GET['seen']))
{
  $frm_data = filteration($_GET);

  if($frm_data['seen']=='all')
  {
    $q ="UPDATE `appointment` SET `seen`=?";
    $values = [1];
    if(update($q,$values,'i')){
     alert('success','Marked all as Read!');
    } 
    else{
     alert('error','Operation Failed!');
    }
  }
  else{
         $q ="UPDATE `appointment` SET `seen`=? WHERE `sr_no`=?";
         $values = [1,$frm_data['seen']];
         if(update($q,$values,'ii')){
          alert('success','Marked as Read!');
         } 
         else{
          alert('error','Operation Failed!');
         }
  }
}

if(isset($_GET['del']))
{
  $frm_data = filteration($_GET);

  if($frm_data['del']=='all')
  {
    $q ="DELETE FROM `appointment`";
    if(mysqli_query($con,$q)){
     alert('success','All Data Deleted!');
    } 
    else{
     alert('error','Operation Failed!');
    }
  }
  else{
         $q ="DELETE FROM `appointment` WHERE `sr_no`=?";
         $values = [$frm_data['del']];
         if(update($q,$values,'i')){
          alert('success','Data Deleted!');
         } 
         else{
          alert('error','Operation Failed!');
         }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
          <meta charset="UTF-8">
          <meta http-equiv="X-UA-Compatible" content="IE=edge">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Admin Panel - Appointment Reports</title>
           <?php require('inc/links.php');?>
    </head>
    <body class="bg-light">

   <?php require('inc/header.php');?>
    <div class="container-fluid" id="main-content">
      <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">APPOINTMENTS </h3>
         
             <div class="card border-0 shadow-sm mb-4">
                  <div class="card-body">

                  <div class="text-end mb-4">
                    <p><strong>Reports</strong></p>
                    <a href="?seen=all" class="btn btn-dark rounded-pill shadow-null btn-sm"><i class="bi bi-check-all"></i> Mark to Confirm all</a>
                    <a href="?del=all" class="btn btn-danger rounded-pill shadow-null btn-sm"><i class="bi bi-trash"></i> Delete All</a>
                    
                    </div>
                      <div class="table-responsive-md" style="height:450px; overflow-y:scroll;">
                              <table class="table table-hover border">
                                <thead class="sticky-top">
                                  <tr class="bg-dark text-light">
                                  <th scope="col" width="5%">Sr.No</th>
                                  <th scope="col" width="10%">Customer Name</th>
                                    <th scope="col" width="20%">Email-Id</th>
                                    <th scope="col"  width="8%">Service</th>
                                    <th scope="col" width="10%">Sub service</th>
                                    <th scope="col" width="10%">Staff</th>
                                    <th scope="col" width="10%">Date</th>
                                    <th scope="col" width="15%">Time</th>
                                    <th scope="col" width="10%">Action</th>
                                  </tr>
                                </thead>
                                <tbody>
                                   <?php
                                    $q = "SELECT * FROM `appointment` ORDER BY `sr_no`"; 
                                    $data = mysqli_query($con,$q);
                                    $i = 1;

                                    while($row = mysqli_fetch_assoc($data)){
                                      $seen ='';
                                      if($row['seen']!=1){
                                        $seen = "<a href='?seen=$row[sr_no]' class='btn btn-sm rounded-pill btn-primary'>Mark to confirm</a><br>";
                                      }
                                      $seen.="<a href='?del=$row[sr_no]' class='btn btn-sm rounded-pill btn-danger mt-2'>Delete</a>";
                                      echo<<<query
                                          <tr>
                                            <td>$row[sr_no]</td>
                                          <td>$row[name]</td>
                                          <td>$row[email]</td>
                                          <td>$row[mainservice]</td>
                                           <td>$row[subservice]</td>
                                             <td>$row[staff]</td>
                                            <td>$row[date]</td>
                                            <td>$row[time]</td>
                                             <td>$seen</td>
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
        </div>
      </div>
      </div>
    

    <?php require('inc/script.php');?>
    </body>
    </html>