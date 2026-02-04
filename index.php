<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css">
        <?php require('inc/links.php')?>
        <title><?php echo $settings_r['site_title']?>-HOME</title>

        <!---<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />--->
        <style>
              .availabilty-form
              {
                margin-top:-90px;
                z-index:2;
                position: relative;
              }
              @media screen and (max-width :575px)
              {
                .availabilty-form{
                margin-top:25px;
                padding: 0 35px;
              }
              }
         </style>
    </head>
    <body class="bg-light">
     <?php require('inc/header.php')?>
  
<!---Carousel--->
<div class="container-fluid px-lg-4 mt-4">
<div class="swiper swiper-container">
    <div class="swiper-wrapper">
      <?php
            $res = selectAll('carousel');
            while($row = mysqli_fetch_assoc($res))
            {
              $path = CAROUSEL_IMG_PATH;
              echo <<<data
               <div class="swiper-slide">
                    <img src="$path$row[image]" class="w-100 d-block" style="height:400px;" />
                  </div>
              data;
            }
      ?>
      <div class="swiper-slide">
        <img src="" class="w-100 d-block" style="height:400px;" />
      </div>
      <div class="swiper-slide">
        <img src="Images/logo.jpg" class="w-100 d-block" style="height:400px;"/>
      </div>
      <div class="swiper-slide">
        <img src="Images/salon3.jpg" class="w-100 d-block" style="height:400px;"/>
      </div>
      <div class="swiper-slide">
        <img src="Images/gallery1.jpg" class="w-100 d-block" style="height:400px;" />
      </div>
      <div class="swiper-slide">
        <img src="Images/gallery2.jpg" class="w-100 d-block" style="height:400px;"/>
      </div>
      <div class="swiper-slide">
        <img src="Images/gallery3.jpg" class="w-100 d-block" style="height:400px;"/>
      </div>
    </div>
  </div>
</div>


<!---Check Availability Form--->
    <div class="container availabilty-form">
      <div class="row">
        <div class="col-lg-12 bg-white shadow p-4 rounded">
          <h5 class="mb-4">Check Booking Availability</h5>
          <form>
            <div class="row align-items-end">
            <div class="col-lg-3 mb-3">
              <label class="form-label" style="font-weight:500;">Check-in</label>
              <input type="time" class="form-control shadow-none">
            </div>
            <div class="col-lg-3 mb-3">
              <label class="form-label" style="font-weight:500;">Check-out</label>
              <input type="time" class="form-control shadow-none">
            </div>
            <div class="col-lg-3 mb-3">
            <label class="form-label" style="font-weight:500;">Male staff</label>
                    <select class="form-select" class="shadow-none">
                          <option selected>Select male staff</option>
                          <option value="1">Ganesh Raut</option>
                          <option value="2">Anil Raut</option>
                          <option value="3">Suraj Sapkal</option>
                          <option value="3">Harish Sapkal</option>
                          <option value="1">Omkar mane</option>
                          <option value="2">Navnath Waghmare</option>
                          <option value="3">Vinayak Shinde</option>
                          <option value="3">Jay Raut</option>
                      </select>
                </div>

                <div class="col-lg-2 mb-3">
            <label class="form-label" style="font-weight:500;">Female Staff</label>
                    <select class="form-select" aria-label="Default select example">
                          <option selected>Select female staff</option>
                          <option value="1">Manisha Raut </option>
                          <option value="2">Komal Raut</option>
                          <option value="3">Sayali Mali</option>
                      </select>
                </div>
                <div class="col-lg-1 mb-lg-3 mt-2">
                  <button type="submit" class="btn text-white shadow-none custom-bg">Submit</button>
                </div>
            </div>
          </form>
        </div>
      </div>
    </div>

<!---Service Cards--->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR SERVICES</h2>

<div class="container">
  <div class="row">
    <!---1st Card-->
    <?php
    $book_btn = "";

    if(!$settings_r['shutdown']){
      $book_btn="<a href='#' class='btn btn-sm text-white custom-bg shadow-none'>Book Now</a>";
    }
    ?>
    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
        <img src="Images/haircut.png" class="card-img-top">
        <div class="card-body">
          <h5 class="mb-4">Hair Styling</h5>
          <!----Features--->
            <div class="features mb-4">
               <h6 class="mb-1">Sub-Services</h6>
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
            <!---Facilities-->
            <div class="facilities mb-4">
              <h6 class="mb-1">Facilities</h6>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
              Styling chairs
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
                Hair Washing Basins
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
              Variety of Combs
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
             Hair Dryers
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
             Curling irons
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
             Hair color products
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
             Styling products(gel,sprays)
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
            Specialized treatment products
             </span>
            </div>
            <!---Rating-->
            <div class="rating mb-4">
              <h6 class="mb-1">Rating</h6>
              <span class="badge rounded-pill bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>
            </div>
            <!---buttons-->
            <div class="d-flex justify-content-evenly mb-2">
            <button  onclick='checklogintobook(1)' class="btn btn-sm btn-outline-dark shadow-none">Book Now</a>
              <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
            </div>
        </div>
      </div>
    </div>
    
       <!---2nd Card-->
    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
        <img src="Images/facial.png" class="card-img-top">
        <div class="card-body">
          <h5 class="mb-4">Facial</h5>
          <!----Features--->
            <div class="features mb-4">
               <h6 class="mb-1">Sub-Services</h6>
               <span class="badge rounded-pill bg-light text-dark text-wrap">
                Fruit Facial
              </span>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
               Oily and Dry Skin Facial
              </span>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
              Gold Shine Facial
              </span>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
                Rich Feel Facial
              </span>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
               Glow White
              </span>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
               Bridal Facial
              </span>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
                Tan Clear
              </span>
            </div>
            <!---Facilities-->
            <div class="facilities mb-4">
              <h6 class="mb-1">Facilities</h6>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
             cleansing products
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
               Various mask's(hydrating,purifying)
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
             Toners
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
             Serums
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
              Moisturizers
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
            Extration Tools
             </span>
             <span class="badge rounded-pill bg-light text-dark text-wrap">
              Magnifying lamps
             </span>
            </div>
            <!---Rating-->
            <div class="rating mb-4">
              <h6 class="mb-1">Rating</h6>
              <span class="badge rounded-pill bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>
            </div>
            <!---buttons-->
            <div class="d-flex justify-content-evenly mb-2">
            <a href="#" class="btn btn-sm btn-outline-dark shadow-none">Book Now</a>
              <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
            </div>
        </div>
      </div>
    </div>
      <!--3rd Card-->
        <div class="col-lg-4 col-md-6 my-3">
          <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
            <img src="Images/waxing2.png" class="card-img-top">
            <div class="card-body">
              <h5 class="mb-4">Regular Waxing</h5>
              <!----Features--->
                <div class="features mb-4">
                  <h6 class="mb-1">Sub-Services</h6>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Full Arms
                  </span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Half Arms
                  </span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Full Legs
                  </span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Half Legs
                  </span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Under Arms
                  </span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Full Waxing
                  </span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Full Front
                  </span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Full Body Waxing
                  </span>
                </div>
                <!---Facilities-->
                <div class="facilities mb-4">
                  <h6 class="mb-1">Facilities</h6>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">
                 Professional Wax equipments
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                Wax Heaters
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Applicators
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                 Wax Strips
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  clean and sanitized tools
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  pre and post waxing solutions
                </span>
                </div>
                <!---Rating-->
                <div class="rating mb-4">
                  <h6 class="mb-1">Rating</h6>
                  <span class="badge rounded-pill bg-light">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                </span>
                </div>
                <!---buttons-->
                <div class="d-flex justify-content-evenly mb-2">
                <a href="#" class="btn btn-sm btn-outline-dark shadow-none">Book Now</a>
                  <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
                </div>
            </div>
          </div>
        </div>
    <div class="col-lg-12 text-center mt-5">
      <a href="services.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Services>>>></a>
    </div>
    </div>
  </div>


  <!---Our Facilities-->
  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR FACILITIES</h2>

  <div class="container">
    <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="Images/wifi1.png" width="150px">
        <h5 class="mt-3">Wi-fi</h5>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="Images/ac.png" width="150px">
        <h5 class="mt-3">AC</h5>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="Images/launge1.png" width="150px">
        <h5 class="mt-3">Launge</h5>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="Images/zone.png" width="150px">
        <h5 class="mt-3">Seperate Zones</h5>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="Images/consultation.png" width="150px">
        <h5 class="mt-3">Consultation</h5>
      </div>
      <div  class="col-lg-12 text-center mt-5">
        <a href="facilities.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Facilities>>>></a>
      </div>
    </div>
  </div>


  <!---Testimonals-->
  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">TESTIMONIALS</h2>

  <div class="container mt-5">
    <div class="swiper swiper-testimonials">
      <div class="swiper-wrapper mb-5">

        <!---1st Testimonial-->
        <div class="swiper-slide bg-white p-4">
           <div class="profile d-flex align-items-center mb-3">
            <img src="Images/feed1.jpeg" width="30px" style="border-radius:50%;">
            <h6 class="m-0 ms-2">Sagar Pawar</h6>
           </div>
           <p>I have been a regular at this salon for many years,and 
           it's truly one of the most professional unisex salons for <br>
           both hair and skin services.Oweners Anill and Ganesh are
            humble,welcoming,and always give their clients the best<br>
             attention.I highly recommend this salon for advanced haircuts
             and treatments - it's definitely worth experiencing at least once </p>
           <div class="rating">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
           </div>
        </div>

        <!---2nd Testimonial-->
        <div class="swiper-slide bg-white p-4">
          <div class="profile d-flex align-items-center mb-3">
           <img src="Images/feed1.jpeg" width="30px"  style="border-radius:50%;">
           <h6 class="m-0 ms-2">Sanika Sapkal</h6>
          </div>
          <p>Loreum 20</p>
          <div class="rating">
           <i class="bi bi-star-fill text-warning"></i>
           <i class="bi bi-star-fill text-warning"></i>
           <i class="bi bi-star-fill text-warning"></i>
           <i class="bi bi-star-fill text-warning"></i>
          </div>
       </div>

       <!---3rd Testimonial-->
       <div class="swiper-slide bg-white p-4">
        <div class="profile d-flex align-items-center mb-3">
         <img src="Images/feed1.jpeg" width="30px" style="border-radius:50%;">
         <h6 class="m-0 ms-2">Random User1</h6>
        </div>
        <p>Loreum 20</p>
        <div class="rating">
         <i class="bi bi-star-fill text-warning"></i>
         <i class="bi bi-star-fill text-warning"></i>
         <i class="bi bi-star-fill text-warning"></i>
         <i class="bi bi-star-fill text-warning"></i>
        </div>
     </div>

      </div>
      <div class="swiper-pagination"></div>
    </div>
    <div  class="col-lg-12 text-center mt-5">
      <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">Know More</a>
    </div>
  </div>

    <!--Reach Us-->
    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">REACH US</h2>

      <div class="container">
        <div class="row">
               <div class="col-lg-8 col-md-8 p-4 mb-lg-5 mb-3 bg-white rounded">
                <iframe class="w-100 rounded" height="320px" src="<?php echo $contact_r['iframe'] ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
               </div>
               <div class="col-lg-4 col-md-4">
                       <div class="bg-white p-4 rounded mb-4">
                        <h5>Call Us</h5>
                        <a href="#tel : +<?php echo $contact_r['pn1'] ?>" class="d-inline-block mb-2 text-decoration-none text-dark">
                          <i class="bi bi-telephone-fill"></i>+<?php echo $contact_r['pn1'] ?>
                        </a>
                        <br>
                        <?php
                             if($contact_r['pn2']!=''){
                              echo<<<data
                                 <a href="#tel : +$contact_r[pn2]" class="d-inline-block text-decoration-none text-dark">
                                  <i class="bi bi-telephone-fill"></i>+$contact_r[pn2]
                                  </a>
                          data;
                             }
                        ?>
                     
                       </div>

                       <div class="bg-white p-4 rounded mb-4">
                        <h5>Follow Us</h5>
                        <a href="<?php $contact_r['insta'] ?>" class="d-inline-block mb-3">
                             <span class="badge bg-light text-dark fs-6 p-2">
                              <i class="bi bi-instagram me-1"></i>Instagram
                            </span>
                        </a>
                        <br>
                        <a href="<?php $contact_r['fb'] ?>" class="d-inline-block mb-3">
                          <span class="badge bg-light text-dark fs-6 p-2">
                           <i class="bi bi-facebook me-1"></i>Facebook
                         </span>
                     </a>
                     <br>
                     <?php 
                     if($contact_r['tw']!=''){
                      echo<<<data
                                <a href="$contact_r[tw]" class="d-inline-block">
                                <span class="badge bg-light text-dark fs-6 p-2">
                                <i class="bi bi-twitter me-1"></i>Twitter
                                </span>
                                </a>
                                data;
                     }
                     ?>
                    
                       
                       </div>
               </div>
        </div>

      </div>

      <!---Footer-->

      <?php require('inc/footer.php')?>

   <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
    var swiper = new Swiper(".swiper-container", {
      spaceBetween: 30,
      effect: "fade",
      loop: true,
      autoplay: {
        delay : 3500,
        disableonInteraction:false,

      }
    });

    var swiper = new Swiper(".swiper-testimonials", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
      slidesPerView: "3",
      loop:true,
      coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: false,
      },
      pagination: {
        el: ".swiper-pagination",
      },
      breakpoints:swiper{
        320:{
          slidesPerView:1,
        },
        640:{
          slidesPerView:1,
        },
        768:{
          slidesPerView:2,
        },
        1024:{
          slidesPerView:3,
        },

      }
    });
  </script>
  </body>
    </html>
