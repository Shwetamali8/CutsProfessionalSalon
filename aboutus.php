<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <?php require('inc/links.php')?>
        <title><?php echo $settings_r['site_title']?>-ABOUT</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
        <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
        <style>
          .box{
            border-top-color:var(--teal) !important;
          }
        </style>
    </head>
    <body class="bg-light">
     <?php require('inc/header.php')?>
  
      <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">ABOUT US</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center  mt-3">Cuts Professional Unisex Salon,offering creative haircut's,<br>makeup,and beauty treatments for men and womens.</p>
      </div>

     
      <div class="container">
        <div class="row justify-content-between align-items-center">
          <div class="col-lg-6 col-md-5 mb-1 order-lg-1 order-md-1 order-2">
            <h3 class="mb-3">Cuts Professional Salon</h3>
            <p>
             Welcome to Cuts Professional Salon,where beauty meets relaxation.Our Salon is dedicated to providing top-quality hair,Skin,and nail services in a warm
              and inviting atmosphere.With the team of highly and passionate professionals,we ensure that every client receives personalized care and attention.
               <br>  At Cuts Professional Salon we believe that self-care is essential.Whetheryou are looking for a trendy haircut,a stunning manicure,we
               use premium products and the latest techniques to enhance your natural beauty.Our goal is to make you look and feel your best,leaving our salon refreshed and confident.
              </p>
          </div>
          <div class="col-lg-5 col-md-5 mb-2 order-lg-2 order-md-2 order-1">
            <img src="Images/salon1.jpg" class="w-100">
          </div>
          </div>
          </div>
       
       
        <div class="container mt-5">
          <div class="row">
          <h3 class="my-5 fw-bold h-font mt-2 text-center">GALLERY</h3>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4 box ">
                <img src="Images/gallery1.jpg" width="124px" height="118px">
               
              </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4 box">
                <img src="Images/gallery2.jpg"  width="124px" height="118px">
                
              </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4 box">
                <img src="Images/gallery3.jpg"  width="124px" height="118px">
               
              </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4  box">
                <img src="Images/gallery4.jpg"  width="124px" height="118px">
                
              </div>
            </div>
            
            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4  box">
                <img src="Images/gallery5.jpg"  width="124px" height="118px">
               
              </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4  box">
                <img src="Images/gallery6.jpg" width="124px" height="118px">
                
              </div>
              </div>
              <!---Second Row--->
           
            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4  box">
                <img src="Images/gallery7.jpg"  width="124px" height="118px">
               
              </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4  box">
                <img src="Images/gallery8.jpg"  width="124px" height="118px">
                
              </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4  box">
                <img src="Images/gallery9.jpg"  width="124px" height="118px">
               
              </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4  box">
                <img src="Images/gallery10.jpg" width="124px" height="118px">
                
              </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4  box">
                <img src="Images/gallery11.jpg"  width="124px" height="118px">
               
              </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow p-2 border-top border-4  box">
                <img src="Images/gallery12.jpg" width="124px" height="118px">
                
              </div>
            </div>
            
            <!---Third Row--->
            <div class="col-lg-4 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow border-top border-4 box">
               <?php
                $videoSrc = "Images/video1.mp4";
                ?>
                <video width="331px" height="166px" controls>
                    <source src="<?php echo $videoSrc; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
              </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow border-top border-4 box">
               <?php
                $videoSrc = "Images/video2.mp4";
                ?>
                <video width="331px" height="166px" controls>
                    <source src="<?php echo $videoSrc; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
              </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow border-top border-4 text-center box">
               <?php
                $videoSrc = "Images/video3.mp4";
                ?>
                <video width="331px" height="166px" controls>
                    <source src="<?php echo $videoSrc; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
              </div>
            </div>

            <!---Fourth Row--->
            <div class="col-lg-4 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow border-top border-4 box">
               <?php
                $videoSrc = "Images/video4.mp4";
                ?>
                <video width="331px" height="166px" controls>
                    <source src="<?php echo $videoSrc; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
              </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow border-top border-4 box">
               <?php
                $videoSrc = "Images/video5.mp4";
                ?>
                <video width="331px" height="166px" controls>
                    <source src="<?php echo $videoSrc; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
              </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 px-4">
              <div class="bg-white rounded shadow border-top border-4 text-center box">
               <?php
                $videoSrc = "Images/video6.mp4";
                ?>
                <video width="331px" height="166px" controls>
                    <source src="<?php echo $videoSrc; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
              </div>
            </div>

          </div>
        </div>
        
        <h3 class="my-5 fw-bold h-font text-center">MANAGEMENT TEAM</h3>

        <div class="container px-4">

        <div class="swiper mySwiper">
            <div class="swiper-wrapper mb-5">
              <?php
                   $about_r = selectAll('team_details');
                   $path = ABOUT_IMG_PATH;

                   while($row = mysqli_fetch_assoc($about_r)){
                    echo<<<data
                          <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                          <img src="$path$row[picture]" class="w-100">
                          <h5 class="mt-2">$row[name]</h5>
                          </div>
                          data;
                   }
              ?>

            </div>
    <div class="swiper-pagination"></div>

  </div>
          </div>
      <!---Footer-->

      <?php require('inc/footer.php')?>
      <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

      <script>
    var swiper = new Swiper(".mySwiper", {
      slidesPerView:4,
      spaceBetween:40,
      pagination: {
        el: ".swiper-pagination",
        dynamicBullets: true,
      }
    
    });
  </script>
  </body>
    </html>
