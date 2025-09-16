<?php include'db_connect.php' ?>

<div class="col-lg-12">
<div class="card card-outline card-info" >
	<div class="card-header" >	
	<a href="index.php?page=new_user"><button class=" btn-primary btn-sm float-right">Add User</button></a><br><br>
	<div class="card">
		
		<div class="card-body">
		
		
		<?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?>
			<select class="form-select float-right mx-1" name="role_filter" id="role_filter">
			<option selected value="">ALL ROLES</option>
				
				<option value='USER'>USER</option>
				<option value='PURCHASING'>PURCHASING</option>
				<option value='ADMIN'>ADMIN</option>
				<option value='SUPER ADMIN'>SUPER ADMIN</option>
					
			</select>
		<?php endif; ?>

		<?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?>
			<select class="form-select float-right mx-1" name="position_filter" id="position_filter">
			<option selected value="">ALL POSITIONS</option>
			<?php
				$position = $conn->query("SELECT * FROM positions ORDER BY name ASC");
				while($row = $position->fetch_assoc()):
			?>
				<option value='<?php echo $row['name'] ?>'><?php echo ucwords($row['name']) ?></option>
			<?php endwhile; ?>
			</select>
		<?php endif; ?>

		<?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?>
			<select class="form-select float-right mx-1" name="department_filter" id="department_filter">
			<option selected value="">ALL DEPARTMENTS</option>
			<?php
				$department = $conn->query("SELECT * FROM departments ORDER BY name ASC");
				while($row = $department->fetch_assoc()):
			?>
				<option value='<?php echo $row['name'] ?>'><?php echo ucwords($row['name']) ?></option>
			<?php endwhile; ?>
			</select>
		<?php endif; ?>

		<?php if($_SESSION['login_type'] == 1 ): ?>
			<select class="form-select float-right mx-1" name="branch_filter" id="branch_filter">
			<option selected value="">ALL BRANCHES</option>
			<?php
				$branch = $conn->query("SELECT * FROM branches ORDER BY id ASC");
				while($row = $branch->fetch_assoc()):
			?>
				<option value='<?php echo $row['name'] ?>'><?php echo ucwords($row['name']) ?></option>
			<?php endwhile; ?>
			</select>
		<?php endif; ?>

			<table class="table table-hover table-bordered" id="list">
				<thead>
					<tr>
						<th>#</th>
						<th>Name</th>
						<th>Email/User</th>
						<th>Branch</th>
						<th>Department</th>
						<th>Position</th>
						<th>Location</th>
						<th>Role</th>
						<th>Action</th>
						<th>dbnum</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$qry = "";
					if($_SESSION['login_type'] == 1 ): 
						$qry = $conn->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers order by concat(lastname,', ',firstname,' ',middlename) asc");
					elseif($_SESSION['login_type'] == 2 ):
						$qry = $conn->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where branch_id = '".$_SESSION['login_branch_id']."' order by concat(lastname,', ',firstname,' ',middlename) asc");

					endif;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><b><?php echo ucwords($row['name']) ?></b></td>
						<td><b><?php echo $row['email'] ?></b></td>

						

						<?php
						$branch_qry = $conn->query("SELECT name FROM branches where id='".$row['branch_id']."'");
						$branch_row= $branch_qry->fetch_assoc();
						?>
						<td><b><?php echo $branch_row['name'] ?></b></td>

						<?php
						$department_qry = $conn->query("SELECT name FROM departments where id='".$row['department_id']."'");
						$department_row= $department_qry->fetch_assoc();
						?>
						<td><b><?php echo $department_row['name'] ?></b></td>

						<?php
						$position_qry = $conn->query("SELECT name FROM positions where id='".$row['position_id']."'");
						$position_row= $position_qry->fetch_assoc();
						?>
						<td><b><?php echo $position_row['name'] ?></b></td>

						<?php
						$location_qry = $conn->query("SELECT name FROM locations where id='".$row['location_id']."'");
						$location_row= $location_qry->fetch_assoc();
						?>
						<td><b><?php echo $location_row['name'] ?></b></td>

						<?php if($row['role_id'] == '1'):  ?>
							<td><b><?php echo "SUPER ADMIN" ;?></b></td>
						<?php elseif($row['role_id'] == '2'):  ?>
							<td><b><?php echo "ADMIN" ;?></b></td>
						<?php elseif($row['role_id'] == '3'):  ?>
							<td><b><?php echo "USER" ;?></b></td>
						<?php elseif($row['role_id'] == '4'):  ?>
							<td><b><?php echo "PURCHASING" ;?></b></td>
						<?php endif;?>

						


						<td class="text-center">
							<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
							<a class="dropdown-item" href="./index.php?page=view_user&id=<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./index.php?page=edit_user&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_customer" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
		                    </div>
						</td>
						<td><b><?php echo $row['id'] ;?></b></td>
					</tr>	
				<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){

		//$('#list').dataTable()

		$('.delete_customer').click(function(){
		_conf("Are you sure to delete this user?","delete_customer",[$(this).attr('data-id')])
		})
	})

	

	function delete_customer($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_customer',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}

	$(document).ready(function(){
		var table = $('#list').DataTable({
			dom: 'lfrtip',
			"columnDefs": [
			{ "visible": false, "targets": 9, "searchable": false }],
			scrollX: true
		})
		//table.column(9).visible(false);
		$('.dataTables_length').addClass('bs-select');

		$('select').on('change', function () {
		if(this.id == "branch_filter"){
			table.column(3).search(this.value).draw();
		}
		else if(this.id == "department_filter"){
			if(this.value == ""){
				table.column(4).search(this.value).draw();
			}
			else{
				table.column(4).search("^" + this.value + "$", true, false).draw();
			}
		}
		else if(this.id == "position_filter"){
			if(this.value == ""){
				table.column(5).search(this.value).draw();
			}
			else{
				table.column(5).search("^" + this.value + "$", true, false).draw();
			}
		}
		else if(this.id == "role_filter"){
			if(this.value == ""){
				table.column(7).search(this.value).draw();
			}
			else{
				table.column(7).search("^" + this.value + "$", true, false).draw();
			}
		}
    
  })


  table.on('dblclick', 'tbody tr', function () {
    	var data = table.row(this).data();
		data = data[9].replace(/<\/?[^>]+(>|$)/g, "");
		location.href = "./index.php?page=view_user&id='"+data+"'";
		});
	})

	





	

	
</script>