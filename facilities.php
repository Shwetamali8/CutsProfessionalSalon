<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <?php require('inc/links.php')?>
        <title><?php echo $settings_r['site_title']?>-FACILITIES</title>
        <style>
          .pop:hover{
            border-top-color:var(--teal) !important;
            transform: scale(1.03);
            transition:all 0.3s;
          }
        </style>
    </head>
    <body class="bg-light">
     <?php require('inc/header.php')?>
  
      <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">OUR FACILITIES</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center  mt-3">Discover our Range of Top-notch facilities designed to enhance your Salon<br>
        Experience,We Ensure comfort,Convenience ,and Quality service at Every Step.</p>
      </div>

      <div class="container">
        <div class="row">
          <!--1st--->
          <div class="col-lg-4 col-md-6 mb-5 px-4">
              <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                <div class="d-flex align-items-center mb-2">
                <img src="Images/onlinebooking.jpeg"  width="70px" height="60px">
                <h5 class="m-0  ms-3 ">Online Booking</h5>
                </div>
                <p>Allows to Book your Salon Appointment Online with Ease.Get instant Confirmation,Reminders to ensure a hustle free Experience.</p>
              </div>
          </div>

           <!--2nd--->
           <div class="col-lg-4 col-md-6 mb-5 px-4">
              <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                <div class="d-flex align-items-center mb-2">
                <img src="Images/socialmedia.jpeg"  width="70px" height="60px">
                <h5 class="m-0  ms-3 ">Social Media</h5>
                </div>
                <p>Helps to stay connected with us for the latest trends,Exclusive offers,Beauty Inspiration!Follow us on Social Media Platforms</p>
              </div>
          </div>

           <!--3rd--->
        <div class="col-lg-4 col-md-6 mb-5 px-4">
              <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                <div class="d-flex align-items-center mb-2">
                <img src="Images/membership.jpeg" width="70px" height="60px">
                <h5 class="m-0  ms-3 ">Membership</h5>
                </div>
                <p>Unlock VIP beauty benifits with our Salon Membership and Enjoy Special Discounts,Priority Booking,Events and Workshops</p>
              </div>
          </div>

            <!--4th--->
            <div class="col-lg-4 col-md-6 mb-5 px-4">
              <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                <div class="d-flex align-items-center mb-2">
                <img src="Images/vip.jpeg"  width="70px" height="60px">
                <h5 class="m-0  ms-3 ">VIP</h5>
                </div>
                <p>Indulge in the Ultimate Luxury Experience with our Exclusive VIP Salon Services(Priority Appointments,Luxury Treatments,Private Lounge Access)</p>
              </div>
          </div>

           <!--5th--->
           <div class="col-lg-4 col-md-6 mb-5 px-4">
              <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                <div class="d-flex align-items-center mb-2">
                <img src="Images/feedback.jpeg" width="70px" height="60px">
                <h5 class="m-0  ms-3 ">Customer Testimonials</h5>
                </div>
                <p>WE Believe every Client deserves a luxurious and satisfying experience Dont just take our words for it - see what our Happy Clients have to Say!</p>
              </div>
          </div>

           <!--6th--->
        <div class="col-lg-4 col-md-6 mb-5 px-4">
              <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                <div class="d-flex align-items-center mb-2">
                <img src="Images/galleryfacility.jpeg" width="70px" height="60px">
                <h5 class="m-0  ms-3 ">Gallery</h5>
                </div>
                <p>Step into the World of Beauty and Transformation!Our Gallery showcases stunning makeovers,stylish Haircuts,flawless nails,and Glowing skin Treatments.</p>
              </div>
          </div>
        </div>
      </div>

       
       


      <!---Footer-->

      <?php require('inc/footer.php')?>
  </body>
    </html>
