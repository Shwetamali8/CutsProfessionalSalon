<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Booking</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="background">
            <div class="booking-form">
                <h2>Schedule Your Appointment</h2>
                <form action="" method="post">
                    <label for="name">Name:</label>
                    <input type="text" name="name" id="id" required>

                    <label for="name">Email:</label>
                    <input type="text" name="email" id="email" required>

                    <label for="main-service">Select Main Service:</label>
                    <select id="main-service" name="main-service" onchange="updateSubservices()">
                        <option value="" disabled selected>Select a Service</option>
                        <option value="Haircut">Haircut</option>
                        <option value="Skin">Skin</option>
                        <option value="Nails">Nails</option>
                        <option value="Thread">Threading</option>
                        <option value="Body">Body Treatment</option>

                           
                        </select>
                        <label class="input" for="sub-service">Select Subservice:</label>
                            <select id="sub-service" name="sub-service">
                                <option value="" disabled selected>Select a Subservice</option>
                            </select>

                            <label for="staff">Select Staff:</label>
                            <select id="staff" name="staff">
                                        <option value="" disabled selected>Select a Staff Member</option>
                                        <option value="Ganesh Raut">Ganesh Raut</option>
                                        <option value="Anil Raut">Anil Raut</option>
                                        <option value="Minakshi  Raut">Minakshi Raut</option>
                                        <option value="Komal Raut">Komal Raut</option>
                                        <option value="Suraj Sapkal">Suraj Sapkal</option>
                                        <option value="Harish Sapkal">Harish Sapkal</option>
                                        <option value="Omkar Mane">Omkar Mane</option>
                                        <option value="Navnath Waghmare">Navnath Waghmare</option>
                                        <option value="Vinayak Shinde">Vinayak Shinde</option>
                                        <option value="Jay Raut">Jay Raut</option>
                                        
                            </select>

                            <label for="departure-date">Appointment Date:</label>
                            <input type="date" name="date" id="date" required>

                            <label for="time">Appointment Time:</label>
                            <input type="time" name="time" id="time" required><br>
                                 

                    <form action="submit.php" method="post">
                                    <label>
                                        <input type="checkbox" id="terms-checkbox"> I agree to the 
                                        <a href="terms.html" target="_blank">Terms and Conditions</a>
                                    </label><br>
                                    
                                    <input class="button" type="submit" id="submit-btn" value="Submit" disabled>
                                </form>

                                <?php
                                   $hname='localhost';
                                   $uname='root';
                                   $pass='';
                                   $db='majorproject';
                            
                                   $con = mysqli_connect($hname,$uname,$pass,$db);
                                   if(!$con){
                                            die("Cannot connect to Database".mysqli_connect_error());
                                   }
                            

                                if($_SERVER["REQUEST_METHOD"]=="POST"){
                                    $name=$_POST["name"];
                                    $email=$_POST["email"];
                                    $mainservice=$_POST["main-service"];
                                    $subservice=$_POST["sub-service"];
                                    $staff=$_POST["staff"];
                                    $date=$_POST["date"];
                                    $time=$_POST["time"];
                                   


                                    $sql="INSERT INTO `appointment`(`name`,`email`, `mainservice`, `subservice`,`staff`,`date`, `time`) VALUES ('$name','$email','$mainservice','$subservice','$staff','$date','$time')";
                                     if($con->query($sql)==TRUE){
                                        echo "Booking Successfully";
                                     }else{
                                        echo "Error: ".$sql."<br>".$con->error;
                                     }
                                }
                                $con->close();
                                ?>

                                <script>
                                    document.getElementById("terms-checkbox").addEventListener("change", function() {
                                        document.getElementById("submit-btn").disabled = !this.checked;
                                   });
                                </script>

                            <script>
                                // Subservice options based on the main service
                                const subservices = {
                                    Haircut: ["Haircutting","Hair Spa","Hair Treatment","Hair Styling", "Hair Coloring", "Keratin Treatment"],
                                    Skin: ["Cleanup","Tan Remover","Face Massage","Facial", "Skin Polishing", "Massage"],
                                    Nails: ["Manicure", "Pedicure", "Nail Art"],
                                    Thread:["eyebrow threading","upperlip","lowerlip","forehead","chin"],
                                    Body:["Body Massage(cream)","Body Massage(Olive Oil)"]
                                };
                              

                                function updateSubservices() {
                                    let mainService = document.getElementById("main-service").value;
                                    let subServiceDropdown = document.getElementById("sub-service");

                                    // Clear previous options
                                    subServiceDropdown.innerHTML = '<option value="" disabled selected>Select a Subservice</option>';

                                    // Add new options based on the selection
                                    if (mainService in subservices) {
                                        subservices[mainService].forEach(sub => {
                                            let option = document.createElement("option");
                                            option.value = sub.toLowerCase();
                                            option.textContent = sub;
                                            subServiceDropdown.appendChild(option);
                                        });
                                    }
                                }
                            </script>

                </form>
            </div>
            </div>
    </body>