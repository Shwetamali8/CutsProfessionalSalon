<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <?php require('inc/links.php')?>
        <title><?php echo $settings_r['site_title']?> -SERVICES</title>
    </head>
    <body class="bg-light">
     <?php require('inc/header.php')?>
  
      <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">SERVICES</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center  mt-3">Cuts Professional salon may offer a variety of Services including Professional Hair Cutting <br>and Styling,Manicures Pedicures and Often Cosmetics.Makeup and Makeovers.</p>
      </div>

      <div class="container-fluid">
        <div class="row">
           <div class="col-lg-3 col-md-12 mb-lg-0 mb-4 ps-4"><br><br>
           <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow">
                  <div class="container-fluid flex-lg-column align-items-stretch">
                  <h4 class="mt-2">FILTERS</h4>
                    <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#filterDropdown" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                      <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="filterDropdown">
                      <!---1st Filter--->
                       <div class="border bg-light p-3 rounded mb-3">
                        <h5 class="mb-3" style="font-size:18px">CHECK AVAILABILITY</h5>
                        <label class="form-label">Check-in</label>
                         <input type="time" class="form-control shadow-none mb-3">
                         <label class="form-label">Check-out</label>
                         <input type="time" class="form-control shadow-none">
                         </div>
                         <!---2nd Filter--->
                         <div class="border bg-light p-3 rounded mb-3">
                        <h5 class="mb-3" style="font-size:18px">SERVICE NAME</h5>

                        <div class="mb-2">
                        <input type="checkbox" id="f1" class="form-check-input shadow-none me-1">
                        <label class="form-check-label" for="f1">Bridal Service</label>
                        </div>
                        <div class="mb-2">
                        <input type="checkbox" id="f1" class="form-check-input shadow-none me-1">
                        <label class="form-check-label" for="f1">Groom Service</label>
                        </div>
                        <div class="mb-2">
                        <input type="checkbox" id="f2" class="form-check-input shadow-none me-1">
                        <label class="form-check-label" for="f2">Hair Cutting Service</label>
                        </div>
                        <div class="mb-2">
                        <input type="checkbox" id="f3" class="form-check-input shadow-none me-1">
                        <label class="form-check-label" for="f3">Hair Colour</label>
                        </div>
                        <div class="mb-2">
                        <input type="checkbox" id="f4" class="form-check-input shadow-none me-1">
                        <label class="form-check-label" for="f4">Hair Spa</label>
                        </div>
                        <div class="mb-2">
                        <input type="checkbox" id="f5" class="form-check-input shadow-none me-1">
                        <label class="form-check-label" for="f5">Skin Tan</label>
                        </div>
                        <div class="mb-2">
                        <input type="checkbox" id="f6" class="form-check-input shadow-none me-1">
                        <label class="form-check-label" for="f6">Facial Service</label>
                        </div>
                        <div class="mb-2">
                        <input type="checkbox" id="f5" class="form-check-input shadow-none me-1">
                        <label class="form-check-label" for="f5">Nails Service</label>
                        </div>
                        <div class="mb-2">
                        <input type="checkbox" id="f6" class="form-check-input shadow-none me-1">
                        <label class="form-check-label" for="f6">Body Massage</label>
                        </div>
                         </div>

                         <!---3rd filter--->
                         <div class="border bg-light p-3 rounded mb-3">
                        <h5 class="mb-3" style="font-size:18px">SERVICE AVAILABLE</h5>
                        <div class="d-flex">
                        <div  class="me-3">
                            <label class="form-label">Regular Service</label>
                            <input type="checkbox"  class="form-check-input shadow-none me-1">
                            <!---<input type="number" class="form-control shadow-none">--->
                            </div>
                            <div>
                            <label class="form-label">VIP Service</label>
                            <input type="checkbox"  class="form-check-input shadow-none me-1">
                            <!---<input type="number" class="form-control shadow-none">--->
                            </div>
                        </div>
                         </div>
                         <button type="submit" value="submit">SUBMIT</button>
                    </div>
                  </div>
            </nav>
           </div>
               
           <div class="col-lg-9 col-md-12 px-4">
           <h3 class="h-font mt-2 text-center">1. HAIR</h3>
              <!---1st Hair Cutting--->
              <?php
                  $service_res = select("SELECT * FROM `services` WHERE `status`=?",[1],'i');
                  while($services_data=mysqli_fetch_assoc($service_res))
                  {

                    
                    $book_btn = "";
                
                    if(!$settings_r['shutdown']){
                      $book_btn="<a href='#' class='btn btn-sm text-white custom-bg shadow-none'>Book Now</a>";
                    }
                    
                      //print room card
                    
                      echo<<<data
                          <div class="card mb-4 border-0 shadow">
                                <div class="row g-0 p-3 align-items-center">
                              
                                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                                  <img src="Images/haircut.png" class="img-fluid rounded">
                                </div>
                                
                                <div class="col-md-5 px-lg-3 px-md-3 px-0">
                                  <h5 class="mb-3">$services_data[name]</h5>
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

                                <div class="rating">
                                      <h6 class="mb-1">Rating</h6>
                                      <span class="badge rounded-pill bg-light">
                                      <i class="bi bi-star-fill text-warning"></i>
                                      <i class="bi bi-star-fill text-warning"></i>
                                      <i class="bi bi-star-fill text-warning"></i>
                                      <i class="bi bi-star-fill text-warning"></i>
                                    </span>
                                    </div>
                                </div>

                              <div class="col-md-2 text-center">
                                  <h6 class="mb-4">$services_data[price]</h6>
                                  <a href="booking.php" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                                  <a href="service_details.php?id=$services_data[id]" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                              </div>
                            </div>
                          </div>
                      data;

                  }
              ?>
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">
                  
                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/haircut.png" class="img-fluid rounded">
                    </div>
                    
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Hair Cutting</h5>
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

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">300-800</h6>
                      <a href="booking.php" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>
              <!---2nd Hair Spa--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/hairspa.jpeg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Hair Spa</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Frizz Hair
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Smoothing Creem bath
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Dandruff Spa
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Dandruff Treatment
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Protein Spa
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Oliva Oil
                      </span>
                      
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Steamer and Infrafrd Heat
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Professional Blow Dryers and Flat Irons
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Wet and Dry Brushes
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Steam Treatments
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">800-1500</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="room_details.php?id=$room_data[id]" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>
              <!---3rd Hair Treatment--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/hairsmooth.jpeg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Hair Treatment</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                       Smoothing(Natural Look)
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Keratin(Protein Treatment)
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Botox(Protein Treatment)
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     W1 Nanoplastia(Protein Treatment)
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Hair Repair Treatments
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Deep Conditioning
                      </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Hair Steamers
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Infrared Light Therapy
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Laser Therapy
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Hair Masks and Serums
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">1200-3000</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="room_details.php?id=$room_data[id]" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>
              <!---4th Hair Color--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/globalcolour.jpeg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Hair Global Colour</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Global
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                       Root Touchup
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Full High Light
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                       High Light with Global
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     High Light Streep
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Baliage
                      </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     High Quality Products
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                       Dedicated Hair Colouring Area
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Hair Clips
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Foil/Balayage Board 
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">1200-3000</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="room_details.php?id=$room_data[id]" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>
              <!---5th Hair Styling--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/Styling.jpeg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Hair Styling</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Curling Irons
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Straighteners
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                       Layering and Texturing
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Straight Hair
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Wavy Hair
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Curly Hair
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Coily Hair
                      </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     High Quality Products
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                       Dedicated Hair Colouring Area
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Hair Clips
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Foil/Balayage Board 
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">1200-3000</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="room_details.php?id=$room_data[id]" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>


              <h3 class="h-font mt-2 text-center">2. SKIN</h3>
              
              <!---6th Clean Up--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/cleanup.jpeg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Clean Up</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Global
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Face CleanUp
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                          O 3+
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                         Hydra CleanUp
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Scrubbing
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Cleansing
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Lotus
                      </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Gentle Cleansers
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Toning Products
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Hydrating Masks
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Nourishing Masks
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">100-2000</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>
               <!---7thTan Remover--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/waxing2.png" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Tan Remover</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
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
                    Full Waxing FA+FL+UA
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Full Front
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Full Back
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Full Body Waxing
                      </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Wi-fi
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    AC
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Television
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Products
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">100-2000</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>
              <!---8th Face Massage--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/massage.jpeg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Face Massage</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Lymphatic Facial Massage
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Reflexology Facial Massage
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Remedial Facial massage
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Acupressure Facial Massage
                       </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Increased circulations
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Relaxation and Well Being
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">100-2000</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>

             <!---Nails Services--->
             <h3 class="h-font mt-2 text-center">3. NAILS</h3>
              <!---9th--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/manicure.jpg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Manicure</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                       Basic Manicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                       Gel Manicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                         Gel Extensions Manicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                         Acrylic Manicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                       French Manicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                         American Manicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Dip Powered Manicure
                      </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Sterilizers
                      </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Nail filesBuffers
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Buffers 
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Cutters
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">20-50</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>
              <!---10th--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/pedicure.jpeg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Pedicure</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                       Basic Pedicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                       Gel Pedicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Paraffin Pedicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        French Pedicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Athletic Pedicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                         Spa Pedicure
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Mini Pedicure
                      </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                     Foot Bath
                     </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Cleaning tools
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                   Sterilizers
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    Amenities like nail polish remover
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">20-50</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>

             <h3 class="h-font mt-2 text-center">4. THREADING</h3>
              <!---4th--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/threading.jpeg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Threading</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Eyebrow
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Upper Lip
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Lower Lip
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Forehead
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Chin
                      </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Wi-fi
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    AC
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Television
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Products
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">20-50</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div>

              <h3 class="h-font mt-2 text-center">5. BODY TREATMENT</h3>
              <!---5th--->
              <div class="card mb-4 border-0 shadow">
                    <div class="row g-0 p-3 align-items-center">

                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                      <img src="Images/bodytreatment.jpeg" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-lg-3 px-md-3 px-0">
                      <h5 class="mb-3">Body Treatment</h5>
                      <div class="features mb-3">
                      <h6 class="mb-1">Features</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                        Body Massage(Cream)
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Body Massage(Alive Oil)
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Body Polish(Scrub+massage)
                      </span>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Body Polish signature treatment(cleaning+scrub+mass+pack)
                      </span>
                    </div>

                    <div class="facilities mb-3">
                      <h6 class="mb-1">Facilities</h6>
                      <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Wi-fi
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                    AC
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Television
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                      Products
                    </span>
                    </div>

                    <div class="rating">
                      <h6 class="mb-1">Rating</h6>
                      <span class="badge rounded-pill bg-light">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    </div>
                    </div>

                  <div class="col-md-2 text-center">
                      <h6 class="mb-4">1200-3000</h6>
                      <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                      <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                  </div>
                </div>
              </div> 
    </div>
 </div>
</div>

       
      
      <!---Footer-->

      <?php require('inc/footer.php')?>
  </body>
    </html>
