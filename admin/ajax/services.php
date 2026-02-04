<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

if(isset($_POST['add_service']))
{
       $frm_data = filteration($_POST);

       $flag = 0;
      
       $ql = "INSERT INTO `services`(`name`, `price`, `duration`,`category`,`instr`,`gender`) VALUES (?,?,?,?,?,?)";
       $values = [$frm_data['name'],$frm_data['price'],$frm_data['duration'],$frm_data['category'],$frm_data['instr'],$frm_data['gender']];

       if(insert($ql,$values,'siisss')){
              $flag = 1;
       }

       $service_id = mysqli_insert_id($con);
       if($flag){
            echo 1;
       }
       else{
            echo 0;
       }
}

if(isset($POST['get_all_services']))
{
      $res = selectAll('services');
      $i=1;

      $data = "";

      while($row = mysqli_fetch_assoc($res))
      {
         if($row['status']==1){
          $status = "<button  onclick='toggle_status($ow[id],0)' class='btn btn-dark btn-sm shadow-none'>Active</button>";
         }
         else{
          $status = "<button  onclick='toggle_status($ow[id],1)' class='btn btn-dark btn-warning shadow-none'>Inactive</button>";
         }
         
            $data.="
              <tr class='align-middle'>
               
               <td>$i</td>
                <td$row[name]<td>
                 <td>$row[price]</td>
                  <td>$row[description]</td>
                   <td>$status</td>
                   <td>
                        <button type='button' onclick='edit_details($row[id])'  class='btn btn-dark shadow-none btn-sm' data-bs-toggle='modal' data-bs-target='#edit-service'>
                            <i class='bi bi-pencil-square'></i>
                            </button>    
                   </td>
                     
              </tr>
            ";
            $i++;
      }
      echo $data;
}

if(isset($POST['get_service']))
{
  $frm_data = filteration($_POST); 
  $res1 = select("SELECT * FROM 'services' WHERE 'id'=?",[$frm_data['get_service']],'i');
    
  $roomdata =mysqli_fetch_assoc($res1);

}

if(isset($POST['edit_service']))
{
  $frm_data = filteration($_POST);

  $flag = 0;

  $q1 = "UPDATE `services` SET `name`=?,`price`=?,`description`=?,`status`=? WHERE `id`=?";
  $values = [$frm_data['name'],$frm_data['price'],$frm_data['description'],$frm_data['status'],$frm_data['service_id']];

  if(update($q1,$values,'sisi'))
  {
    $flag = 1;
  }
  else{
    $flag = 0;
  }

}


if(isset($POST['toggle_status']))
{
     $frm_data = filteration($_POST);

     $q="UPDATE `services` SET `status`=? WHERE `id`=?";
     $v=[$frm_data['value'],$frm_data['toggle_status']];

     if(update($q,$v,'ii')){
      echo 1;
     }
     else{
      echo 0;
     }
}


?>
