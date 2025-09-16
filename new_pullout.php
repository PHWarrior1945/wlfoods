<?php
if(!isset($conn)){
	include 'db_connect.php';
}
if(isset($pullout_date)){
	$date = new DateTime($pullout_date);
	$pullout_date = $date->format('Y-m-d');
}


?>
<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="" id="manage_pullout">
				<input type="hidden" name="id" id="id" value="<?php echo isset($id) ? $id : '' ?>">
				
					<div class="col-md-6">
						<div class="form-group">
							<label for="" class="control-label">Subject</label>
							<input type="text" name="subject" id="subject" class="form-control form-control-sm" required value="<?php echo isset($subject) ? $subject : '' ?>">
						</div>

					<?php if($_SESSION['login_type'] != 3): ?>
						<div class="form-group">
							<label for="" class="control-label">User</label>

							<select onchange="filter_user()" class="form-select-sm float-right mx-1" name="department_filter" id="department_filter">
								<option selected value="">ALL DEPARTMENTS</option>
									<?php
										$department = $conn->query("SELECT * FROM departments ORDER BY name ASC");
										while($row = $department->fetch_assoc()):
									?>
								<option value='<?php echo $row['id'] ?>'><?php echo ucwords($row['name']) ?></option>
									<?php endwhile; ?>
							</select>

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



							<select required onchange="setDevice()" name="customer_id" id="customer_id" class="custom-select custom-select-sm select2">
								<option selected disabled value=""></option>
							<?php
								if($_SESSION['login_type'] == 1):
									$department = $conn->query("SELECT *,concat(lastname,', ',middlename,' ',firstname) as name FROM customers order by concat(lastname,' ',middlename,' ',firstname) asc");
								elseif($_SESSION['login_type'] == 2):
									$department = $conn->query("SELECT *,concat(lastname,', ',middlename,' ',firstname) as name FROM customers where branch_id = '".$_SESSION['login_branch_id']."' order by concat(lastname,' ',middlename,' ',firstname) asc");

								endif;	
								while($row = $department->fetch_assoc()):
							?>
								<option value='<?php echo $row['id'] ?>,<?php echo $row['branch_id'] ?>,<?php echo $row['department_id'] ?>,<?php echo $row['location_id'] ?>,<?php echo $row['position_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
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
						</div>

						<?php ; else: 
							$qry = $conn->query("SELECT * FROM customers WHERE id='".$_SESSION['login_id']."'");
							while($row= $qry->fetch_assoc()):
							$branch_id = $row['branch_id'];
							$department_id = $row['department_id'];	
							$location_id = $row['location_id'];
							endwhile; 
					 	endif; ?>
				

						<div class="form-group">
							<label for="" class="control-label">Pull-Out By</label>
							<select name="pullout_by_id" id="pullout_by_id" class="custom-select custom-select-sm select2">
								<option selected disabled value="0"></option>
							<?php
								if($_SESSION['login_type'] == 1):
									$department = $conn->query("SELECT c.*,concat(c.lastname,', ',c.middlename,' ',c.firstname) as name 
																FROM customers c
																INNER JOIN locations l ON l.id = c.location_id
																WHERE l.name = 'DBL-ISTS'");
								elseif($_SESSION['login_type'] == 2):
									$department = $conn->query("SELECT *,concat(lastname,', ',middlename,' ',firstname) as name FROM customers where branch_id = '".$_SESSION['login_branch_id']."' order by concat(lastname,' ',middlename,' ',firstname) asc");

								endif;	
								while($row = $department->fetch_assoc()):
							?>
								<option value='<?php echo $row['id'] ?>,<?php echo $row['branch_id'] ?>,<?php echo $row['department_id'] ?>,<?php echo $row['location_id'] ?>,<?php echo $row['position_id'] ?>' <?php echo isset($pullout_by_id) && $pullout_by_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>
						</div>
						<div class="form-group">
						<label for="" class="control-label">Device</label>
							<?php 
								if(!isset($id)):
							?>
							<select required onchange="test()" name="pullout_device_id" id="pullout_device_id" class="custom-select custom-select-sm select2">
								<option selected disabled value=""></option>
							</select>
							<?php ;else: ?>

							<select required readonly onchange="test()" name="pullout_device_id" id="pullout_device_id" class="custom-select custom-select-sm select2">
								<?php 
									$inventory = $conn->query("SELECT * FROM inventory WHERE id = $pullout_device_id");

									while($row = $inventory ->fetch_assoc()): 
										$category = $conn->query("SELECT * FROM categories WHERE id = '".$row['category_id']."'");
										$category_row = $category ->fetch_assoc();

										$user = $conn->query("SELECT CONCAT(lastname,', ',firstname) AS name FROM customers WHERE id = '".$row['customer_id']."'");
										$user_row = $user ->fetch_assoc();
								?>
								<option value='<?php echo $row['id'] ?>,<?php echo $row['customer_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($user_row['name']),'-',ucwords($category_row['name'])." - ".  ucwords($row['dname'])." - ". ucwords($row['serial'])?></option>
	
								
							<?php ;endwhile ;endif; ?>
							</select>
							<select hidden name="pullout_device_id_initial" id="pullout_device_id_initial" class="custom-select custom-select-sm select2">
								<option selected disabled value=""></option>
								<?php
									
									$inventory = $conn->query("SELECT * FROM inventory WHERE pullout_status_id = '0'");
									
									while($row = $inventory ->fetch_assoc()):
										$category = $conn->query("SELECT * FROM categories WHERE id = '".$row['category_id']."'");
										$category_row = $category ->fetch_assoc();

										$user = $conn->query("SELECT CONCAT(lastname,', ',firstname) AS name FROM customers WHERE id = '".$row['customer_id']."'");
										$user_row = $user ->fetch_assoc();
								?>
								<option value='<?php echo $row['id'] ?>,<?php echo $row['customer_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($user_row['name']),'-',ucwords($category_row['name'])." - ".  ucwords($row['dname'])." - ". ucwords($row['serial'])." - ".ucwords($row['id']) ?></option>
							<?php endwhile; ?>
							</select>
						</div>
						<div class="form-group">
							<label class="col-md-3 control-label">Pullout Date</label>
							<input required type="date" name="pullout_date" id="pullout_date" class="form-control"  value="<?php echo isset($pullout_date) ? $pullout_date : '' ?>" />
						</div>




					</div>

					
					<div class="col-md-12">
						<div class="form-group">
							<label class="control-label">Description</label>
							<textarea name="description" id="description" cols="30" rows="10" class="form-control summernote"><?php echo isset($description) ? $description : '' ?></textarea>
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
		var elements = document.getElementById("manage_pullout").elements;
		for (var i = 0, element; element = elements[i++];) {
			if (element.type === "select-one"){
				if(element.id == "customer_id" || element.id == "pullout_by_id" || element.id == "pullout_device_id"){
					console.log(element.id);
					$("#"+element.id).select2();
				}		
			}
		}
	})

	$('#manage_pullout').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')

		var id = document.getElementById('id').value;
		if(id == ""){
			$.ajax({
				url:'ajax.php?action=save_pullout',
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
							location.replace('index.php?page=new_pullout')
						},750)
					}
					else{
						alert_toast(resp,"error");
						setTimeout(function(){
							location.replace('index.php?page=new_pullout')
						},2000)
					}
				}
			})
		}
		else{
			$.ajax({
				url:'ajax.php?action=edit_pullout',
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
							location.replace('index.php?page=new_pullout')
						},750)
					}
					else{
						alert_toast(resp,"error");
						setTimeout(function(){
							location.replace('index.php?page=new_pullout')
						},2000)
					}
				}
			})
		}



		
	})

	function setDevice(){
			var customer_id = document.getElementById('customer_id').value.split(',')[0];
			//delete all option from select then insert selected & disabled option
			document.getElementById("pullout_device_id").innerHTML = "";
			$('#pullout_device_id').append($('<option>', {
						value: "",
						text: "",
						disabled: true,
						selected: true
					}));

			$("#pullout_device_id_initial > option").each(function() {
				if(this.value.split(',')[1] == customer_id){
					
					$('#pullout_device_id').append($('<option>', {
						value: this.value.split(',')[0],
						text: this.text
					}));
				}
				
			});
	
	}

	function test(){
		var pullout_device_id = document.getElementById('received_by').value;
		alert (pullout_device_id);
	}

	function filter_user(){
		var branch_id = document.getElementById('branch_filter').value;
		var department_id = document.getElementById('department_filter').value;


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