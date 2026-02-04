let add_service_form = document.getElementById('add_service_form');

add_service_form.addEventListener('submit',function(e){
   e.preventDefault();
   add_services();
});

function add_service()
{
  let data = new FormData();
  data.append('add_service','');
  data.append('name',add_service_form.elements['name'].value);
  data.append('price',add_service_form.elements['price'].value);
  data.append('description',add_service_form.elements['description'].value);
  data.append('status',add_service_form.elements['status'].value);
  let xhr= new XMLHttpRequest();
  xhr.open("POST","ajax/services.php",true);

  xhr.onload = function(){
  var myModal = document.getElementById('add-service');
  var modal = bootstrap.Modal.getInstance(myModal);
  modal.hide();

  if(this.responseText == 1){
      alert('success','Service Added!');
      add_service_form.reset();
      get_all_services();
  }
  else{
    alert('error','Server Down!');
  }
  }
  xhr.send(data);     
}

function get_all_services()
 {
        let xhr = new XMLHttpRequest();
        xhr.open("POST","ajax/services.php",true);
        xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');

        xhr.onload = function()
        {
          document.getElementById('service-data').innerHTML = this.responseText;
        }
        xhr.send('get_all_services');
}

let edit_service_form = document.getElementById('add_service_form');

function edit_details(id)
{
  let xhr= new XMLHttpRequest();
  xhr.open("POST","ajax/services.php",true);
  xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');

  xhr.onload = function(){
       let data = JSON.parse(this.responseText);
       edit_service_form.elements['name'].value = data.servicedata.name;
       edit_service_form.elements['price'].value = data.servicedata.price;
       edit_service_form.elements['description'].value = data.servicedata.description;
       edit_service_form.elements['status'].value = data.servicedata.status;
 }
 xhr.send('get_service='+id);
}

edit_service_form.addEventListener('submit',function(e){
   e.preventDefault();
   submit_edit_service();
});

function submit_edit_service()
{
  let data = new FormData();
  data.append('edit_room','');
  data.append('service_id',edit_service_form.elements['room_id'].value);
  data.append('name',edit_service_form.elements['name'].value);
  data.append('price',edit_service_form.elements['price'].value);
  data.append('description',edit_service_form.elements['description'].value);
  data.append('status',edit_service_form.elements['status'].value);
  let xhr= new XMLHttpRequest();
  xhr.open("POST","ajax/services.php",true);

  xhr.onload = function(){
  var myModal = document.getElementById('edit-service');
  var modal = bootstrap.Modal.getInstance(myModal);
  modal.hide();

  if(this.responseText == 1){
      alert('success','Service data Edited!');
      edit_service_form.reset();
      get_all_services();
  }
  else{
          alert('error','Server Down!');
      }
  }
  xhr.send(data);     
}

function toggle_status(id,val)
 {
        let xhr = new XMLHttpRequest();
        xhr.open("POST","ajax/services.php",true);
        xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');

        xhr.onload = function()
        {
          if(this.responseText==1){
            alert('success','Status toggled');
            get_all_services();
          }
          else{
            alert('error','Server down');
          }
        }
        xhr.send('toggle_status='+id+'&value='+val);
}
window.onload = function()
{
  get_all_services();
}