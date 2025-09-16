<?php
if(!isset($conn)){
	include 'db_connect.php';
}
?>
<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="" id="manage_ticket">
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
					<div class="col-md-6">
						<div class="form-group">
							<label for="" class="control-label">Subject</label>
							<input type="text" name="subject" class="form-control form-control-sm" required value="<?php echo isset($subject) ? $subject : '' ?>">
						</div>
					
						<div class="form-group">
							<label for="" class="control-label">User</label>
							<?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?>
								<select onchange="filter_user()" class="form-select float-right mx-1" name="department_filter" id="department_filter">
									<option selected value="">ALL DEPARTMENTS</option>
									<?php
										$department = $conn->query("SELECT * FROM departments ORDER BY name ASC");
										while($row = $department->fetch_assoc()):
									?>
										<option value='<?php echo $row['id'] ?>'><?php echo ucwords($row['name']) ?></option>
									<?php endwhile; ?>
									</select>
								<?php ;endif; ?>
								<?php if($_SESSION['login_type'] == 1): ?>
									<select onchange="filter_user()" class="form-select float-right mx-1" name="branch_filter" id="branch_filter">
									<option selected value="">ALL BRANCHES</option>
									<?php
										$branch = $conn->query("SELECT * FROM branches ORDER BY id ASC");
										while($row = $branch->fetch_assoc()):
									?>
										<option value='<?php echo $row['id'] ?>'><?php echo ucwords($row['name']) ?></option>
									<?php endwhile; ?>
									</select>
								<?php elseif($_SESSION['login_type'] == 2): ?>
									<select hidden onchange="filter_user()" class="form-select float-right mx-1" name="branch_filter" id="branch_filter">
									<option selected value="">ALL BRANCHES</option>
									<?php
										$branch = $conn->query("SELECT * FROM branches ORDER BY id ASC");
										while($row = $branch->fetch_assoc()):
									?>
										<option value='<?php echo $row['id'] ?>'><?php echo ucwords($row['name']) ?></option>
									<?php endwhile; ?>
									</select>
								<?php ;endif; ?>

							<select required onchange="setData()" name="customer_id" id="customer_id" class="custom-select custom-select-sm select2">
								<option value=""></option>
								<?php
									if($_SESSION['login_type'] == 1):
										$department = $conn->query("SELECT *,concat(firstname,', ',middlename,' ',lastname) as name FROM customers order by concat(firstname,' ',middlename,' ',lastname) asc");
									elseif($_SESSION['login_type'] == 2):
										$department = $conn->query("SELECT *,concat(firstname,', ',middlename,' ',lastname) as name FROM customers where branch_id = '".$_SESSION['login_branch_id']."' order by concat(lastname,' ',middlename,' ',firstname) asc");
									elseif($_SESSION['login_type'] == 3	):
										$department = $conn->query("SELECT *,concat(firstname,', ',middlename,' ',lastname) as name FROM customers where id = '".$_SESSION['login_id']."'");
									endif;	
									while($row = $department->fetch_assoc()):
								?>
								
								<option value='<?php echo $row['id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
								<?php endwhile; ?>
							</select>

							

							<select hidden name="initial_customer_id" id="initial_customer_id" class="custom-select custom-select-sm select2">
								
								<?php
									if($_SESSION['login_type'] == 1):
										$department = $conn->query("SELECT *,concat(firstname,', ',middlename,' ',lastname) as name FROM customers order by concat(firstname,' ',middlename,' ',lastname) asc");
									elseif($_SESSION['login_type'] == 2):
										$department = $conn->query("SELECT *,concat(firstname,', ',middlename,' ',lastname) as name FROM customers where branch_id = '".$_SESSION['login_branch_id']."' order by concat(lastname,' ',middlename,' ',firstname) asc");

									endif;	
									while($row = $department->fetch_assoc()):
								?>
								
								<option value='<?php echo $row['id'] ?>,<?php echo $row['branch_id'] ?>,<?php echo $row['department_id'] ?>,<?php echo $row['location_id'] ?>,<?php echo $row['position_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
								<?php endwhile; ?>
							</select>
							
							<div class="form-group">
							<label for="" class="control-label">Device</label>
							<?php if(empty($id)): ?>
								<select  onchange="test()" name="device_id" id="device_id" class="custom-select custom-select-sm select2">
									<option selected disabled value=""></option>
								</select>
							<?php else: ?>
								<select name="device_id" id="device_id" class="custom-select custom-select-sm select2">
									<option selected value=""></option>
									<?php
										if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2):
											$inventory = $conn->query("SELECT * FROM inventory WHERE pullout_status_id = '0'");
										;else:
											$inventory = $conn->query("SELECT * FROM inventory WHERE pullout_status_id = '0' AND customer_id ='".$_SESSION['login_id']."'");
										endif;

										
										
										while($row = $inventory ->fetch_assoc()):
											$category = $conn->query("SELECT * FROM categories WHERE id = '".$row['category_id']."'");
											$category_row = $category ->fetch_assoc();

											$user = $conn->query("SELECT CONCAT(lastname,', ',firstname) AS name FROM customers WHERE id = '".$row['customer_id']."'");
											$user_row = $user ->fetch_assoc();
									?>
									<option value='<?php echo $row['id'] ?>,<?php echo $row['customer_id'] ?>' <?php echo isset($device_id) && $device_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($user_row['name']),'-',ucwords($category_row['name'])." - ".  ucwords($row['dname'])." - ". ucwords($row['serial'])?></option>
									<?php endwhile; ?>
								</select>

							<?php endif; ?>
							<select hidden name="device_id_initial" id="device_id_initial" class="custom-select custom-select-sm select2">
								<option selected disabled value=""></option>
								<?php
									
									$inventory = $conn->query("SELECT * FROM inventory");
									
									while($row = $inventory ->fetch_assoc()):
										$category = $conn->query("SELECT * FROM categories WHERE id = '".$row['category_id']."'");
										$category_row = $category ->fetch_assoc();

										$user = $conn->query("SELECT CONCAT(lastname,', ',firstname) AS name FROM customers WHERE id = '".$row['customer_id']."'");
										$user_row = $user ->fetch_assoc();
								?>
								<option value='<?php echo $row['id'] ?>,<?php echo $row['customer_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($user_row['name']),'-',ucwords($category_row['name'])." - ".  ucwords($row['dname'])." - ". ucwords($row['serial'])?></option>
							<?php endwhile; ?>
							</select>
						</div>
							
						<?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?>
							<label for="" class="control-label">Status</label>
							<select required name="status" id="status" class="custom-select custom-select-sm select2">
								<option value="0" <?php echo isset($status) && $status == 0 ? 'selected' : ''; ?>>Pending/Open</option>
								<option value="1" <?php echo isset($status) && $status == 1 ? 'selected' : ''; ?>>Processing</option>
								<option value="2" <?php echo isset($status) && $status == 2 ? 'selected' : ''; ?>>Done</option>
								<option value="3" <?php echo isset($status) && $status == 3 ? 'selected' : ''; ?>>Closed</option>
							</select>
						<?php else: ?>
							<input type="hidden" name="status" id="status" value="<?php echo isset($status) ? $status : '0' ?>">

							<!--
							<select disabled required name="status" id="status" class="custom-select custom-select-sm select2">
								<option value="0" <?php echo isset($status) && $status == 0 ? 'selected' : ''; ?>>Pending/Open</option>
								<option value="1" <?php echo isset($status) && $status == 1 ? 'selected' : ''; ?>>Processing</option>
								<option value="2" <?php echo isset($status) && $status == 2 ? 'selected' : ''; ?>>Done</option>
								<option value="3" <?php echo isset($status) && $status == 3 ? 'selected' : ''; ?>>Closed</option>
							</select>
						-->
						</div>
						<?php endif; ?>
					
					<div class="form-group">
							<input type="hidden" name="branch_id" id="branch_id" class="form-control form-control-sm" readonly value="<?php echo isset($branch_id) ? $branch_id : '' ?>">

						</div>
						<div class="form-group">
							<input type="hidden" name="department_id" id="department_id" class="form-control form-control-sm" readonly value="<?php echo isset($department_id) ? $department_id : '' ?>">

						</div>
						<div class="form-group">
							<input type="hidden" name="location_id" id="location_id" class="form-control form-control-sm" readonly value="<?php echo isset($location_id) ? $location_id : '' ?>">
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
					<button class="btn btn-primary mr-2">Save</button>
					<button class="btn btn-secondary" onClick="Javascript:window.location.href = './index.php?page=ticket_list';">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		var elements = document.getElementById("manage_ticket").elements;
		for (var i = 0, element; element = elements[i++];) {
			if (element.type === "select-one"){
				if(element.id != "department_filter" && element.id != "branch_filter" && element.id != "initial_customer_id" && element.id != "device_id_initial"){
					console.log(element.id);
					$("#"+element.id).select2();
				}		
			}
		}
	})

	$('#manage_ticket').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		$.ajax({
			url:'ajax.php?action=save_ticket',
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
						location.replace('index.php?page=ticket_list')
					},750)
				}
				else{
					alert_toast(resp,"error");
					setTimeout(function(){
						location.replace('index.php?page=ticket_list')
					},5750)
				}
			}
		})
	})

	function setData(){
			var customer_id = document.getElementById('customer_id').value.split(',')[0];
			var branch_id = document.getElementById('customer_id').value.split(',')[1];
			var department_id = document.getElementById('customer_id').value.split(',')[2];
			var location_id = document.getElementById('customer_id').value.split(',')[3];
		
    		document.getElementById('branch_id').setAttribute('value',branch_id);
			document.getElementById('department_id').setAttribute('value',department_id);
			document.getElementById('location_id').setAttribute('value',location_id);

//delete all option from select then insert selected & disabled option
document.getElementById("device_id").innerHTML = "";
			$('#device_id').append($('<option>', {
						value: "",
						text: "",
						disabled: true,
						selected: true
					}));

			$("#device_id_initial > option").each(function() {
				if(this.value.split(',')[1] == customer_id){
					
					$('#device_id').append($('<option>', {
						value: this.value.split(',')[0],
						text: this.text
					}));
					//alert(customer_id);
				/*
					//$("#pull_device_id").append('<option value='this.value.split(',')[0]'>'this.text'</option>');
					*/
				}
				
			});
	}

	function filter_user(){
		var branch_id = document.getElementById('branch_filter').value.split(',')[0];
		var department_id = document.getElementById('department_filter').value.split(',')[0];
			
		//delete all option from select then insert selected & disabled option
		document.getElementById("customer_id").innerHTML = "";
			$('#customer_id').append($('<option>', {
						value: "",
						text: "",
						disabled: true,
						selected: true
					}));

		document.getElementById("device_id").innerHTML = "";
			$('#device_id').append($('<option>', {
						value: "",
						text: "",
						disabled: true,
						selected: true
					}));
					

		if(branch_id == "" && department_id == ""){
			$("#initial_customer_id > option").each(function() {
					$('#customer_id').append($('<option>', {
						value: this.value.split(',')[0],
						text: this.text
					}));
			});
		}
		else if(branch_id == "" && !department_id == ""){
			$("#initial_customer_id > option").each(function() {
				if(this.value.split(',')[2] == department_id){
					
					$('#customer_id').append($('<option>', {
						value: this.value.split(',')[0],
						text: this.text
					}));
				}
				
			});
		}
		else if(!branch_id == "" && department_id == ""){
			$("#initial_customer_id > option").each(function() {
				if(this.value.split(',')[1] == branch_id){
					
					$('#customer_id').append($('<option>', {
						value: this.value.split(',')[0],
						text: this.text
					}));
				}
				
			});
		}
		else if(!branch_id == "" && !department_id == ""){
			$("#initial_customer_id > option").each(function() {
				if(this.value.split(',')[1] == branch_id && this.value.split(',')[2] == department_id){
					
					$('#customer_id').append($('<option>', {
						value: this.value.split(',')[0],
						text: this.text
					}));
				}
				
			});
		}
	}
</script>