<?php
// Database connection
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'majorproject';
$port = 3306; // Ensure MySQL is running on this port

$conn = mysqli_connect($hname, $uname, $pass, $db, $port);

// Check connection
if (!$conn) {
    die("Cannot connect to Database: " . mysqli_connect_error());
}

if (isset($_POST['insert'])) {
    $sql = "INSERT INTO bill(sr_no,bill_id,date,cname,sname,price,description) SELECT appointment.sr_no,appointment.name,appointment.mainservice,appointment.subservice,appointment.date,services.price,services.description FROM appointment INNER JOIN services ON services.id = appointment.sr_no;
"; // Avoid duplicate entries

    if ($conn->query($sql) === TRUE) {
        $message = "Records inserted successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Handle Fetch Button Click
if (isset($_POST['fetch'])) {
    $sql = "SELECT bill.sr_no, bill.bill_id, bill_date, bill.cname,bill.sname,
            FROM bill e";
    $result = $conn->query($sql);
}
?>
<!---// Fetching data from bill, customer, and service tables
$query = "SELECT 
            appointment.sr_no AS bill_id, 
            appointment.name AS customer_name, 
            services.name AS service_name, 
            services.price AS service_price, 
            services.description AS service_description, 
            bill.price, 
            bill.date 
          FROM bill
          JOIN appointment ON bill.sr_no = appointment.sr_no
          JOIN services ON bill.bill_id = services.id";

$result = mysqli_query($con, $query);

// Check if query execution is successful
if (!$result) {
    die("Query Failed: " . mysqli_error($con));
}
?>
<link rel="stylesheet" href="css/common.css">--->
<?php require('inc/header.php');?>
<?php require('inc/links.php');?>
    <div class="container-fluid" id="main-content">
      <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
             <div class="card border-0 shadow-sm mb-4">
                  <div class="card-body">
                  <h2>Manage Staff & Customer Data</h2>
    
                    <form method="post">
                        <button type="submit" name="fetch" class="btn btn-dark rounded-pill shadow-null btn-sm">Fetch Bill Report</button>
                    </form>
                     
                        <div class="table-responsive-md" style="height:450px; overflow-y:scroll;">
                        <table class="table table-hover border">
                                            <thead class="sticky-top">
                                            <tr class="bg-dark text-light">
                                                <th scope="col">Sr.No</th>
                                                <th scope="col" width="10%">Bill Id</th>
                                                <th scope="col" width="5%">Date</th>
                                                <th scope="col" width="20%">Customer Name</th>
                                                <th scope="col" width="15%">Service Name</th>
                                                <th scope="col" width="15%">Employee Name</th>
                                                <th scope="col">Price</th>
                                                <th scope="col">Description</th>
                                            </tr>
                                            </thead>
                                            <?php if (isset($_POST['fetch']) && $result->num_rows > 0): ?>
                                   
                                   <?php while ($row = $result->fetch_assoc()): ?>
                                       <tbody>
                                       <tr>
                                           <td><?php echo $row["sr_no"]; ?></td>
                                           <td><?php echo $row["bill_id"]; ?></td>
                                           <td><?php echo $row["date"]; ?></td>
                                           <td><?php echo $row["cname"]; ?></td>
                                           <td><?php echo $row["sname"]; ?></td>
                                           <td><?php echo $row["price"]; ?></td>
                                           <td><?php echo $row["description"]; ?></td>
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
                                            
        
        //<?php
        //while ($row = mysqli_fetch_assoc($result)) {
         //   echo "<tr>";
          //  echo "<td>".$row['sr_no']."</td>";
           // echo "<td>".$row['cname']."</td>";
           // echo "<td>".$row['sname']."</td>";
           // echo "<td>".$row['price']."</td>";
            //echo "<td>".$row['description']."</td>";
           // echo "<td>".$row['date']."</td>";
           // echo "</tr>";
       // }
       // ?>
    </table>
</body>
</html>

<?php
// Close the database connection
mysqli_close($con);
?>
