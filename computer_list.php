<?php include'db_connect.php' ?>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-header">
			<div class="card-tools">
				<button class="btn btn-sm btn-primary btn-block" type='button' id="new_com"><i class="fa fa-plus"></i> New Computer</button>
			</div>
		</div>
		<div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr>
						<th>#</th>
						<th>Control Number#</th>
						<th>Computer Name</th>
						<th>Serial</th>
						<th>User</th>
						<th>Department</th>
						<th>Branch</th>
					
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$qry = $conn->query("SELECT * FROM computer order by  control_num asc");
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						
						<th class="text-center"><?php echo $i++ ?></th>
						<td><b><?php echo ucwords($row['control_num']) ?></b></td>
						<td><b><?php echo $row['serial'] ?></b></td>
						<td><b><?php echo $row['name'] ?></b></td>
						<td><b><?php echo $row['user_id'] ?></b></td>
						<td><b><?php echo $row['dept_id'] ?></b></td>
						<td><b><?php echo $row['description'] ?></b></td>
						

						<td class="text-center ">
							<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item edit_com" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_com" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
		                    </div>
						</td>
					</tr>	
				<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('#new_com').click(function(){
		uni_modal("New Computer","manage_computer.php")
	})
	$('.edit_com').click(function(){
		uni_modal("Edit computer","manage_computer.php?id="+$(this).attr('data-id'))
	})
	$('.delete_com').click(function(){
	_conf("Are you sure to delete this Computer?","delete_com",[$(this).attr('data-id')])
	})
	
	})
	function delete_com($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_com',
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
</script>