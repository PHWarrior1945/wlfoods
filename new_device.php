<?php

date_default_timezone_set('Asia/Manila');
	include 'header.php';

if(!isset($conn)){
	include 'db_connect.php';

}

if($_SESSION['login_type'] == 3){
	$customer_id = $_SESSION['login_id'];
	$branch_id = $_SESSION['login_branch_id'];
	$department_id = $_SESSION['login_department_id'];
	$position_id = $_SESSION['login_position_id'];
	$location_id = $_SESSION['login_location_id'];
}

if(isset($branch_id)) {
	$branch_qry = $conn->query("SELECT name FROM branches where id='".$branch_id."'");
	$branch_row = $branch_qry->fetch_assoc();
	$branch_name = $branch_row['name'];
}

if(isset($department_id)) {
	$department_qry = $conn->query("SELECT name FROM departments where id='".$department_id."'");
	$department_row = $department_qry->fetch_assoc();
	$department_name = $department_row['name'];
}

if(isset($position_id)) {
	$position_qry = $conn->query("SELECT name FROM positions where id='".$position_id."'");
	$position_row = $position_qry->fetch_assoc();
	$position_name = $position_row['name'];
}

if(isset($location_id)) {
	$location_qry = $conn->query("SELECT name FROM locations where id='".$location_id."'");
	$location_row = $location_qry->fetch_assoc();
	$location_name = $location_row['name'];
}

?>


<div class="col-lg-12">


	
	<div class="card">
		
		<div class="card-body">

		
			
			<form action="" id="new_device">
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
					<div class="col-md-12">
					<div class="row">		
					<div class="col-md-6 border-right">
						<div class="form-group">
							<label for="" class="control-label">Control Number</label>
							<input type="text" name="cnum" class="form-control form-control-sm" required value="<?php echo isset($cnum) ? $cnum : '' ?>">
						</div>
						
						<div class="form-group">
							<label for="" class="control-label">Serial</label>
							<input required type="text" name="serial" class="form-control form-control-sm" required value="<?php echo isset($serial) ? $serial : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Device Name</label>
							<input required type="text" name="dname" class="form-control form-control-sm" required value="<?php echo isset($dname) ? $dname : '' ?>">
						</div>
						
						
						<div class="form-group">
							<label for="" class="control-label">Status</label>
							<select required name="status_id" id="status_id" class="custom-select custom-select-sm select2">
							<option disabled selected value=""></option>
							<?php
								$category = $conn->query("SELECT * FROM status");
								while($row = $category->fetch_assoc()):
							?>
								<option value='<?php echo $row['id'] ?>' <?php echo isset($status_id) && $status_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>				
						</div>
						<div class="form-group">
							<label for="" class="control-label">Category</label>
							<select required name="category_id" id="category_id" class="custom-select custom-select-sm select2">
								<option disabled selected value=""></option>
							<?php
								$category = $conn->query("SELECT * FROM categories order by name asc");
								while($row = $category->fetch_assoc()):
							?>
								<option value='<?php echo $row['id'] ?>' <?php echo isset($category_id) && $category_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>
						</div>
					
						<div class="form-group">
							<label class="col-md-3 control-label">Date Purchase</label>
							<div class="col-md-9">
							<input required type="date" name="date_purchase" id="date_purchase" type="text" class="form-control"  required value="<?php echo isset($date_purchase) ? $date_purchase : '' ?>" />
						</div>
						
					</div>	
						</div>
					

					
					<div class="col-md-6">
						
						<div class="form-group">
						<?php if($_SESSION['login_type'] == 1): ?>
							<label for="" class="control-label">User</label>
							<?php if($_SESSION['login_type'] == 1): ?>	

								<select onchange="filter_user()" class="form-select float-right mx-1" name="department_filter" id="department_filter">
								<option selected value="">ALL DEPARTMENTS</option>
								<?php
									$department = $conn->query("SELECT * FROM departments ORDER BY name ASC");
									while($row = $department->fetch_assoc()):
								?>
									<option value='<?php echo $row['id'] ?>'><?php echo ucwords($row['name']) ?></option>
								<?php endwhile; ?>
								</select>

								<select onchange="filter_user()" class="form-select float-right mx-1" name="branch_filter" id="branch_filter">
								<option selected value="">ALL BRANCHES</option>
								<?php
									$branch = $conn->query("SELECT * FROM branches ORDER BY id ASC");
									while($row = $branch->fetch_assoc()):
								?>
									<option value='<?php echo $row['id'] ?>'><?php echo ucwords($row['name']) ?></option>
								<?php endwhile; ?>
								</select>
								
							<?php endif; ?>
							<select required onchange="setData()" name="customer_id" id="customer_id" class="custom-select custom-select-sm select2">
								<option disabled selected value=""></option>
							<?php
								$department = $conn->query("SELECT *,concat(firstname,' ',middlename,' ',lastname) as name FROM customers order by concat(firstname,' ',middlename,'. ',lastname) asc ");
								while($row = $department->fetch_assoc()):
							?>
								<option value='<?php echo $row['id'] ?>,<?php echo $row['branch_id'] ?>,<?php echo $row['department_id'] ?>,<?php echo $row['location_id'] ?>,<?php echo $row['position_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>

							<select hidden name="initial_customer_id" id="initial_customer_id" class="custom-select custom-select-sm select2">
								
							<?php
								$department = $conn->query("SELECT *,concat(firstname,' ',middlename,' ',lastname) as name FROM customers order by concat(firstname,' ',middlename,'. ',lastname) asc ");
								while($row = $department->fetch_assoc()):
							?>
								<option value='<?php echo $row['id'] ?>,<?php echo $row['branch_id'] ?>,<?php echo $row['department_id'] ?>,<?php echo $row['location_id'] ?>,<?php echo $row['position_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>


							<?php elseif($_SESSION['login_type'] == 2): ?>
								<label for="" class="control-label">User</label>
							<select required onchange="setData()" name="customer_id" id="customer_id" class="custom-select custom-select-sm select2">
								<option disabled selected value=""></option>
							<?php
								$department = $conn->query("SELECT *,concat(firstname,' ',middlename,' ',lastname) as name FROM customers where branch_id = '".$_SESSION['login_branch_id']."' order by concat(firstname,' ',middlename,'. ',lastname) asc");
								while($row = $department->fetch_assoc()):
							?>
								<option value='<?php echo $row['id'] ?>,<?php echo $row['branch_id'] ?>,<?php echo $row['department_id'] ?>,<?php echo $row['location_id'] ?>,<?php echo $row['position_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>

							<?php elseif($_SESSION['login_type'] == 3): ?>
								<label for="" class="control-label">User</label>
							<select name="customer_id" id="customer_id" class="custom-select custom-select-sm select2">
							
							<?php
								$department = $conn->query("SELECT *,concat(firstname,' ',middlename,' ',lastname) as name FROM customers where id='".$_SESSION['login_id']."'");
								while($row = $department->fetch_assoc()):
							?>
								<option value='<?php echo $row['id'] ?>,<?php echo $row['branch_id'] ?>,<?php echo $row['department_id'] ?>,<?php echo $row['location_id'] ?>,<?php echo $row['position_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>

							<?php endif; ?>
						</div>
						<div class="form-group">
							<label for="" class="control-label">Branch</label>
							<input type="hidden" name="branch_id" id="branch_id" class="form-control form-control-sm" readonly value="<?php echo isset($branch_id) ? $branch_id : '' ?>">
							<input type="text" name="branch_name" id="branch_name" class="form-control form-control-sm" readonly value="<?php echo isset($branch_name) ? $branch_name: '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Department</label>
							<input type="hidden" name="department_id" id="department_id" class="form-control form-control-sm" readonly value="<?php echo isset($department_id) ? $department_id : '' ?>">
							<input type="text" name="department_name" id="department_name" class="form-control form-control-sm" readonly value="<?php echo isset($department_name) ? $department_name : '' ?>">

						</div>
						<div class="form-group">
							<label for="" class="control-label">Position</label>
							<input type="hidden" name="position_id" id="position_id" class="form-control form-control-sm" readonly value="<?php echo isset($position_id) ? $position_id : '' ?>">
							<input type="text" name="position_name" id="position_name" class="form-control form-control-sm" readonly value="<?php echo isset($position_name) ? $position_name : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Location</label>
							<input type="hidden" name="location_id" id="location_id" class="form-control form-control-sm" readonly value="<?php echo isset($location_id) ? $location_id : '' ?>">
							<input type="text" name="location_name" id="location_name" class="form-control form-control-sm" readonly value="<?php echo isset($location_name) ? $location_name : '' ?>">
						</div>
						
									
				</div>
					</div>
								</div>
					<div class="col-md-12">
						<div class="form-group">
							<label class="control-label">Description</label>
							<textarea name="description" id="" cols="30" rows="10" class="form-control summernote"><?php echo isset($description) ? $description : '' ?></textarea>
						</div>
					</div>
				<hr>
				<div class="col-lg-12 text-right justify-content-center d-flex">
					<button class="btn btn-primary mr-2" type="submit">Save</button>
					<button class="btn btn-secondary mr-2" type="reset">Clear</button>
			
				</div>
				<div>
				
		
	</form>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		var elements = document.getElementById("new_device").elements;
		for (var i = 0, element; element = elements[i++];) {
			if (element.type === "select-one"){
				if(element.id != "department_filter" && element.id != "branch_filter" && element.id != "initial_customer_id"){
					console.log(element.id);
					$("#"+element.id).select2();
				}		
			}
		}
	})

	$('#new_device').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		$.ajax({
			url:'ajax.php?action=save_device',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved.',"success");
					setTimeout(function(){
						location.replace('index.php?page=new_device')
					},1000)
				}
				else{
					alert_toast(resp,"error");
					setTimeout(function(){
						location.replace('index.php?page=new_device')
					},5000)
				}
			} 
		})
	})

	function setData(){
		var customer_id = document.getElementById('customer_id').value.split(',')[0];
		var branch_id = document.getElementById('customer_id').value.split(',')[1];
		var department_id = document.getElementById('customer_id').value.split(',')[2];
		var location_id = document.getElementById('customer_id').value.split(',')[3];
		var position_id = document.getElementById('customer_id').value.split(',')[4];


    	document.getElementById('branch_id').setAttribute('value',branch_id);
		document.getElementById('department_id').setAttribute('value',department_id);
		document.getElementById('location_id').setAttribute('value',location_id);
		document.getElementById('position_id').setAttribute('value',position_id);
		
		$.ajax({    
        type: "GET",
        url:'ajax.php?action=grab_branchname',     
		data: { branch: branch_id },       
		success: function(data){   
			document.getElementById('branch_name').setAttribute('value',data); 
        }
    	});
		
		$.ajax({    
        type: "GET",
        url:'ajax.php?action=grab_departmentname',     
		data: { department: department_id },       
		success: function(data){   
			document.getElementById('department_name').setAttribute('value',data);
        }
    	});

		$.ajax({    
        type: "GET",
        url:'ajax.php?action=grab_locationname',     
		data: { location: location_id },  
		success: function(data){   
			document.getElementById('location_name').setAttribute('value',data);
        }
    	});

		$.ajax({    
        type: "GET",
        url:'ajax.php?action=grab_positionname',     
		data: { position: position_id },  
		success: function(data){   
			document.getElementById('position_name').setAttribute('value',data);
        }
    	});


	}
	
	function filter_user(){
		var branch_id = document.getElementById('branch_filter').value.split(',')[0];
		var department_id = document.getElementById('department_filter').value.split(',')[0];

		document.getElementById('branch_id').setAttribute('value',"");
		document.getElementById('department_id').setAttribute('value',"");
		document.getElementById('location_id').setAttribute('value',"");
		document.getElementById('position_id').setAttribute('value',"");
		document.getElementById('branch_name').setAttribute('value',"");
		document.getElementById('department_name').setAttribute('value',"");
		document.getElementById('location_name').setAttribute('value',"");
		document.getElementById('position_name').setAttribute('value',"");
			
		//delete all option from select then insert selected & disabled option
		document.getElementById("customer_id").innerHTML = "";
		
			$('#customer_id').append($('<option>', {
						value: "",
						text: "",
						disabled: true,
						selected: true
					}));

		if(branch_id == "" && department_id == ""){
			$("#initial_customer_id > option").each(function() {
					$('#customer_id').append($('<option>', {
						value: this.value,
						text: this.text
					}));
			});
		}
		else if(branch_id == "" && !department_id == ""){
			$("#initial_customer_id > option").each(function() {
				if(this.value.split(',')[2] == department_id){
					
					$('#customer_id').append($('<option>', {
						value: this.value,
						text: this.text
					}));
				}
				
			});
		}
		else if(!branch_id == "" && department_id == ""){
			$("#initial_customer_id > option").each(function() {
				if(this.value.split(',')[1] == branch_id){
					
					$('#customer_id').append($('<option>', {
						value: this.value,
						text: this.text
					}));
				}
				
			});
		}
		else if(!branch_id == "" && !department_id == ""){
			$("#initial_customer_id > option").each(function() {
				if(this.value.split(',')[1] == branch_id && this.value.split(',')[2] == department_id){
					
					$('#customer_id').append($('<option>', {
						value: this.value,
						text: this.text
					}));
				}
				
			});
		}
	}

</script>