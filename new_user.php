<?php
if(!isset($conn)){
	include 'db_connect.php';
}

?>


<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="" id="manage_customer">
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
				<div class="row">
					<div class="col-md-6 border-right">
						<b class="text-muted">Personal Information</b>
						<div class="form-group">
							<label for="" class="control-label">First Name</label>
							<input type="text" name="firstname" class="form-control form-control-sm" required value="<?php echo isset($firstname) ? $firstname : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Midle Name</label>
							<input type="text" name="middlename" class="form-control form-control-sm"  value="<?php echo isset($middlename) ? $middlename : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Last Name</label>
							<input type="text" name="lastname" class="form-control form-control-sm" required value="<?php echo isset($lastname) ? $lastname : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Branch</label>
							<?php if($_SESSION['login_type'] == 1): ?>
								<select name="branch_id" id="branch_id" class="custom-select custom-select-sm select2">
								<?php $branch = $conn->query("SELECT * FROM branches order by name asc"); ?>		
							<?php elseif($_SESSION['login_type'] == 2): ?>
								<select required name="branch_id" id="branch_id" class="custom-select custom-select-sm select2">
								<?php $branch = $conn->query("SELECT * FROM branches where id = '".$_SESSION['login_branch_id']."'"); ?>
								<?php endif ?>
									<option disabled selected value=""></option>
								<?php
									while($row = $branch->fetch_assoc()):
								?>
									<option value="<?php echo $row['id'] ?>" <?php echo isset($branch_id) && $branch_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
								<?php endwhile; ?>
								</select>

							
						</div>
						<div class="form-group">
							<label for="" class="control-label">Department</label>
							<select required name="department_id" id="department_id" class="custom-select custom-select-sm select2">
								<option disabled selected value=""></option>
							<?php
								$department = $conn->query("SELECT * FROM departments order by name asc");
								while($row = $department->fetch_assoc()):
							?>
								<option value="<?php echo $row['id'] ?>" <?php echo isset($department_id) && $department_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>
						</div>
						<div class="form-group">
							<label for="" class="control-label">Location</label>
							<select required name="location_id" id="location_id" class="custom-select custom-select-sm select2">
								<option disabled selected value=""></option>
							<?php
								$location = $conn->query("SELECT * FROM locations order by name asc");
								while($row = $location->fetch_assoc()):
							?>
								<option value="<?php echo $row['id'] ?>" <?php echo isset($location_id) && $location_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
					
					<div class="form-group">
							<label for="" class="control-label">Position</label>
							<select required name="position_id" id="position_id" class="select2 custom-select custom-select-sm ">
								<option disabled selected value=""></option>
							<?php
								$position = $conn->query("SELECT * FROM positions order by name asc");
								while($row = $position->fetch_assoc()):
							?>
								<option value="<?php echo $row['id'] ?>" <?php echo isset($position_id) && $position_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>
						</div>

						<div class="form-group">
						<?php if($_SESSION['login_type'] == 1): ?>
							<label for="" class="control-label">Role</label>
						
							<select required name="role_id" id="role_id" class="custom-select custom-select-sm select2">
								<option disabled selected value=""></option>
							<?php
								$role = '';
								if($_SESSION['login_type'] == 1):
									$role = $conn->query("SELECT * FROM roles order by id desc");
								elseif($_SESSION['login_type'] == 2):
									$role = $conn->query("SELECT * FROM roles WHERE id>'1' order by id desc");
								endif;
								while($row = $role->fetch_assoc()):
							?>
								<option value="<?php echo $row['id'] ?>" <?php echo isset($role_id) && $role_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>
						<?php else: ?>
							<input type="hidden" name="role_id" id="role_id" class="form-control form-control-sm" required value="<?php echo isset($role_id) ? $role_id	 : '3' ?>">

						<?php endif; ?>
						</div>
						<b class="text-muted">System Credentials</b>
						<div class="form-group">
							<label class="control-label">Email</label>
							<input type="email" class="form-control form-control-sm" name="email" required value="<?php echo isset($email) ? $email : '' ?>">
							<small id="#msg"></small>
						</div>
						<div class="form-group">
							<label class="control-label">Password</label>
							<?php if(!isset($id)): ?>
								<input type="password" id ="password" class="form-control form-control-sm" name="password" onchange="updateRequirements();">
							<?php else: ?>
								<input required type="password" id ="password" class="form-control form-control-sm" name="password" onchange="updateRequirements();">
							<?php endif; ?>

							<small><i><?php echo isset($id) ? "Leave this blank if you dont want to change you password":'' ?></i></small>
						</div>
						<div class="form-group">
							<label class="label control-label">Confirm Password</label>
							<?php if(!isset($id)): ?>
								<input type="password" id="cpass" class="form-control form-control-sm" name="cpass">
							<?php else: ?>
								<input required type="password" id="cpass" class="form-control form-control-sm" name="cpass">
							<?php endif; ?>
							
							<small id="pass_match" data-status=''></small>
						</div>
						
					</div>
				</div>
				<hr>
				<div class="col-lg-12 text-right justify-content-center d-flex">
					<button class="btn btn-primary mr-2">Save</button>
					<button class="btn btn-secondary" type="reset">Clear</button>
				</div>
			</form>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		var elements = document.getElementById("manage_customer").elements;

		for (var i = 0, element; element = elements[i++];) {
			if (element.type === "select-one"){
				//console.log(element.id);
				$("#"+element.id).select2();
			}
		}
	})



	$('[name="password"],[name="cpass"]').keyup(function(){
		var pass = $('[name="password"]').val()
		var cpass = $('[name="cpass"]').val()
		if(cpass == '' ||pass == ''){
			$('#pass_match').attr('data-status','')
		}else{
			if(cpass == pass){
				$('#pass_match').attr('data-status','1').html('<i class="text-success">Password Matched.</i>')
			}else{
				$('#pass_match').attr('data-status','2').html('<i class="text-danger">Password does not match.</i>')
			}
		}
	})

	$('#manage_customer').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		if($('#pass_match').attr('data-status') != 1){
			if($("[name='password']").val() !=''){
				$('[name="password"],[name="cpass"]').addClass("border-danger")
				end_load()
				return false;
			}
		}

			$.ajax({
			url:'ajax.php?action=save_customer',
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
							location.replace('index.php?page=new_user')
						},750)
					}
					else if(resp == 2){
						$('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
						$('[name="email"]').addClass("border-danger")
						end_load()
						alert("Email already exist.","error");
					}
					else if(resp == 3){
						end_load()
						alert("Password did not match. Please try again.","error");
					}
					else{
						end_load()
						alert(resp,"error");
					}
				}
			})
	})
</script>