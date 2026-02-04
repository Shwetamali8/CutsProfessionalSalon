<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "majorproject";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = ""; // To display success/error messages

// Handle Insert Button Click
if (isset($_POST['insert'])) {
    $sql = "INSERT INTO aempreport(staff_name,customer_name,service,subservice)
         SELECT staff,name,mainservice,subservice
         FROM appointment"; // Avoid duplicate entries

    if ($conn->query($sql) === TRUE) {
        $message = "Records inserted successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Handle Fetch Button Click
if (isset($_POST['fetch'])) {
    $sql = "SELECT * FROM  aempreport";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
          <meta charset="UTF-8">
          <meta http-equiv="X-UA-Compatible" content="IE=edge">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Admin Panel - Employee Reports</title>
           <?php require('inc/links.php');?>
    </head>
    <body class="bg-light">

   <?php require('inc/header.php');?>
    <div class="container-fluid" id="main-content">
      <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
             <div class="card border-0 shadow-sm mb-4">
                  <div class="card-body">
                  <h2>Employee Performance Report</h2>
    
                    <form method="post">
                        <button type="submit" name="insert" class="btn btn-dark rounded-pill shadow-null btn-sm">Insert Staff Data</button>
                        <button type="submit" name="fetch" class="btn btn-dark rounded-pill shadow-null btn-sm">Fetch Staff Data</button>
                    </form>
                     
                        <div class="table-responsive-md" style="height:450px; overflow-y:scroll;">
                        <table class="table table-hover border">
                                            <thead class="sticky-top">
                                            <tr class="bg-dark text-light">
                                                <th scope="col">Sr.No</th>
                                                <th scope="col">Staff Name</th>
                                                <th scope="col" width="20%">Customer Name</th>
                                                <th scope="col" width="15%">Service Done</th>
                                                <th scope="col">Subservice </th>
                                            </tr>
                                            </thead>



                                            
                                <?php if (isset($_POST['fetch']) && $result->num_rows > 0): ?>
                                   <?php while ($row = $result->fetch_assoc()): ?>
                                            <tbody>
                                            <tr>
                                                <td><?php echo $row["sr_no"]; ?></td>
                                                <td><?php echo $row["staff_name"]; ?></td>
                                                <td><?php echo $row["customer_name"]; ?></td>
                                                <td><?php echo $row["service"]; ?></td>
                                                <td><?php echo $row["subservice"]; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </table>
                                    <?php elseif (isset($_POST['fetch'])): ?>
                                          <p>No records found</p>
                                      <?php endif; ?>
                                 
                                </tbody>
                              </table>
                      </div> 
                  </div>
            </div>
        </div>
      </div>
      </div>
    <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "majorproject";
        
        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);
        
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        $message = ""; 
                                // Insert or update employee performance
                            //$updatePerformanceSQL = "SELECT staff, COUNT(*) AS total_appointment
                              //  FROM appointment
                                //GROUP BY staff
                                //ON DUPLICATE KEY UPDATE  total_appointment = VALUES( total_appointment);";
                            //$conn->query($updatePerformanceSQL);

                            // Fetch performance data
                            $updateSQL = "INSERT INTO aempperform(staff_name,total_appointment) 
                            SELECT staff,COUNT(*) AS total_appointment FROM appointment GROUP BY staff ON DUPLICATE KEY UPDATE total_appointment=VALUES(total_appointment)";
                            $conn->query($updateSQL);

                            $fetchSQL="SELECT staff_name,total_appointment FROM  aempperform";
                            $result=$conn->query($fetchSQL);

                            // Display the report
                            echo "<div style='display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; text-align: center;'>";
                            echo "<h2>Employee Performance Report</h2>";
                            echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse:collapse; width:60% margin:auto; box-shadow:0px )px 10px rgba(0,0,0,0.1);'>
                                    <tr>
                                    
                                        <th>Staff Name</th>
                                        <th>Total Appointments</th>
                                    </tr>";

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                          
                                            <td>{$row['staff_name']}</td>
                                            <td>{$row['total_appointment']}</td>
                                        </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='2'>No records found</td></tr>";
                            }

                            echo "</table>";
                            echo"</div>";

                            // Close connection
                            $conn->close();

                            ?>

    <?php require('inc/script.php');?>
    </body>
    </html>


