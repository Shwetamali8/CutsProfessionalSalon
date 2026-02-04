<?php
// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "majorproject");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to join appointment and service
$sql = "SELECT 
           a.date, a.name, a.subservice, a.staff, 
            s.price, s.duration, s.instr 
        FROM 
            appointment a 
        JOIN 
            service s ON a.sr_no = s.sr_no
            ";

$result = $conn->query($sql);
if ($conn->query($sql) === TRUE) {
    $message = "Records inserted successfully!";
} else {
    $message = "Error: " . $conn->error;
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
          <meta charset="UTF-8">
          <meta http-equiv="X-UA-Compatible" content="IE=edge">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Admin Panel - Bill Reports</title>
           <?php require('inc/links.php');?>
    </head>
    <body class="bg-light">

   <?php require('inc/header.php');?>
    <div class="container-fluid" id="main-content">
      <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
             <div class="card border-0 shadow-sm mb-4">
                  <div class="card-body">
                  <h2>Customer Bill Report</h2>
    
                    <form method="post">
                        <button type="submit" name="insert" class="btn btn-dark rounded-pill shadow-null btn-sm">Create Bill</button>
                        <button type="submit" name="fetch" class="btn btn-dark rounded-pill shadow-null btn-sm">Bill Report</button>
                    </form>
                     
                        <div class="table-responsive-md" style="height:450px; overflow-y:scroll;">
                        <table class="table table-hover border">
                                            <thead class="sticky-top">
                                            <tr class="bg-dark text-light">
                                              
                                                <th scope="col">Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col" width="20%">Services</th>
                                                <th scope="col" width="15%">Staff</th>
                                                <th scope="col">Price </th>
                                                <th scope="col">Duration </th>
                                                <th scope="col">Instructions</th>
                                            </tr>
                                            </thead>
                                        
                                <?php if (isset($_POST['fetch']) && $result->num_rows > 0): ?>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <tbody>
                                            <tr>
                                               
                                                <td><?php echo $row["date"]; ?></td>
                                                <td><?php echo $row["name"]; ?></td>
                                                <td><?php echo $row["subservice"]; ?></td>
                                                <td><?php echo $row["staff"]; ?></td>
                                                <td><?php echo $row["price"]; ?></td>
                                                <td><?php echo $row["duration"]; ?></td>
                                                <td><?php echo $row["instr"]; ?></td>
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
    

    <?php require('inc/script.php');?>
    </body>
    </html>


