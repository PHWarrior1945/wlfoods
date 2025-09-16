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
					<?php if($_SESSION['login_type'] != 3): ?>
						<div class="form-group">
							<label for="" class="control-label">User</label>
							<select required onchange="setData()" name="customer_id" id="customer_id" class="custom-select custom-select-sm select2">
								<option value=""></option>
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
							
							<!--<div class="form-group">
							<label for="" class="control-label">Device</label>
							<select  onchange="test()" name="pullout_device_id" id="pullout_device_id" class="custom-select custom-select-sm select2">
								<option selected disabled value=""></option>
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
								<option value='<?php echo $row['id'] ?>,<?php echo $row['customer_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($user_row['name']),'-',ucwords($category_row['name'])." - ".  ucwords($row['dname'])." - ". ucwords($row['serial'])?></option>
							<?php endwhile; ?>
							</select>
						</div>-->
							
							<label for="" class="control-label">Repaired By</label>
							<select required name="repair_by" id="repair_by" class="custom-select custom-select-sm select2">
								<option value=""></option>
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
							
							
								<label class="col-md-3 control-label">Date Repair</label>
							<div class="col-md-9">
							<input  type="date" name="date_repair" id="date_repair" type="text" class="form-control"  value="<?php echo isset($date_repair) ? $date_repair : '' ?>" />
								</div>
								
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
							<input type="hidden" name="branch_id" id="branch_id" class="form-control form-control-sm" readonly value="<?php echo isset($branch_id) ? $branch_id : '' ?>">

						</div>
						<div class="form-group">
							<input type="hidden" name="department_id" id="department_id" class="form-control form-control-sm" readonly value="<?php echo isset($department_id) ? $department_id : '' ?>">

						</div>
						<div class="form-group">
							<input type="hidden" name="location_id" id="location_id" class="form-control form-control-sm" readonly value="<?php echo isset($location_id) ? $location_id : '' ?>">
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
						location.replace('index.php?page=ticket_done')
					},750)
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
					//alert(customer_id);
				/*
					//$("#pull_device_id").append('<option value='this.value.split(',')[0]'>'this.text'</option>');
					*/
				}
				
			});




	}





</script>