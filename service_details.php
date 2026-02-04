<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <?php require('inc/links.php')?>
        <title><?php echo $settings_r['site_title']?> -SERVICES DETAILS</title>
    </head>
    <body class="bg-light">
     <?php require('inc/header.php')?>
     <?php
     if(!isset($_GET['id']))
     {
      redirect('services.php');
     } 
     $data=filteration($_GET);

     $service_res = select("SELECT * FROM `services` WHERE `id`=? AND `status`=?",[$data['id'],1],"ii");
     // $service_res = select("SELECT * FROM `services` WHERE `id`=? AND `status`=?",values:[$data['id'],1],"ii");
     if(mysqli_num_rows($service_res)==0){
      redirect('services.php');
     }
     $services_data=mysqli_fetch_assoc($service_res);

     ?>
  
      <div class="container">
        <div class="row">
                <div class="col-12 my-5 mb-4 px-4">
                <h2 class="fw-bold"><?php echo $services_data['name']?></h2>
                <div style="font-size:14px;">
                   <a href="index.php" class="text-secondary text-decoration-none">HOME</a>
                   <span class="text-secondary"> > </span>
                   <a href="services.php" class="text-secondary text-decoration-none">SERVICES</a>
                </div>
      </div>

          <div class="col-lg-7 col-md-12 px-4">
           <div id="servicecarousel" class="carousel slide" data-bs-ride="carousel">
                  <div class="carousel-inner">
                    <?php
                    //$service_img = ROOMS_IMG_PATH."thumbnail.jpg";
                    //$img_q = mysqli_query($con,"SELECT * FROM `service_images` WHERE `room_id`='$room_data[id]'");

                    //if(mysqli_num_rows($img_q)>0){
                    //  $active_class='active';
                    //  while($img_res = mysqli_fetch_assoc($img_q)){
                    //  echo"
                    //  <div class='carousel-item $active_class'>
                    //  <img src='".ROOMS_IMG_PATH.$img_res['image']."' class='d-block w-100 rounded'>
                    //  </div>
                    //  ";
                    //  $active_class='';
                    //  }
                   // }
                   // else{
                   //   echo"<div class='carousel-item active'>
                   //   <img src='$room_img' class='d-block w-100'>
                   //   </div>";
                    //}

                    ?>
                   
                  </div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#servicecarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#servicecarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                  </button>
              </div>
            </div>

            <div class="col-lg-5 col-md-12 px-4">
              <div class="card mb-4 border-0 shadow-sm rounded-3">
                 <div class="card-body">
                  <?php
                  echo<<<price
                  <h4>$services_data[price]</h6>  
                  price;

                   echo <<<rating
                       <div class="rating">
                          <span class="badge rounded-pill bg-light">
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                        </span>
                        </div>
                      rating;

                      echo<<<features
                            <div class="features mb-3">
                             <h6 class="mb-1">Features</h6>
                                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    U,V Straight Cut
                                  </span>
                                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                                       Fringe Cut
                                   </span>
                                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    Steep Cut
                                  </span>
                                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                                  Layer Cut-
                                  </span>
                                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                                   Steep with Layer Cut
                                 </span>
                                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    Baby cutting
                                  </span>
                                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                                  Straight Ironing
                                  </span>
                                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    Press Curls
                                  </span>
                                </div>
                      features;

                      echo<<<facilities
                                <div class="facilities mb-3">
                                          <h6 class="mb-1">Facilities</h6>
                              <span class="badge rounded-pill bg-light text-dark text-wrap">
                                          Top Quality Scissors and Clippers
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                                       Hair Care products
                                       </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                                          Heat Tools
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                                        Eco-Friendly products
                                        </span> 
                                        </div>
                      facilities;

                      echo<<<book
                              <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      book;
                  ?>
                 </div>
                </div>
              </div>

              <div class="col-12 mb-4 px-4">
                  <div class="mb-4">
                    <h5>Description</h5>
                    <?php
                    echo $services_data['description']
                    ?>
                   </div>
                   <div class="review-rating">
                      <h5 class="mb-3">Reviews & Ratings</h5cla>
                   </div>
                   </div>
                 </div> 
               
           <div class="col-lg-9 col-md-12 px-4">
              <?php
                  //$service_res = select("SELECT * FROM `services` WHERE `status`=?",[1],'i');
                  //while($services_data=mysqli_fetch_assoc($service_res))
                  //{
                      //print room card
                    
                    //  echo<<<data
                      //    <div class="card mb-4 border-0 shadow">
                        //        <div class="row g-0 p-3 align-items-center">
                          //    
                      //          <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      //            <img src="Images/haircut.png" class="img-fluid rounded">
                     //           </div>
                      //          
                      //          <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      //            <h5 class="mb-3">$services_data[name]</h5>
                      //            

                    //          
//
              //                       <div class="rating">
                           //           <h6 class="mb-1">Rating</h6>
                           //           <span class="badge rounded-pill bg-light">
                           //           <i class="bi bi-star-fill text-warning"></i>
                            //          <i class="bi bi-star-fill text-warning"></i>
                           //           <i class="bi bi-star-fill text-warning"></i>
                           //           <i class="bi bi-star-fill text-warning"></i>
                           //         </span>
                           //         </div>
                          //    </div>

                          //    <div class="col-md-2 text-center">
                          //        <h6 class="mb-4">$services_data[price]</h6>
                          //        
                          //        <a href="service_details.php?id=$services_data[id]" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                          //    </div>
                          //  </div>
                          //</div>
                      //data;
                  //}
              ?>
             
                
                    
       
      
      <!---Footer-->

      <?php require('inc/footer.php')?>
  </body>
    </html>
