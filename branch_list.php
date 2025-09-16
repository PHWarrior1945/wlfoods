<?php include'db_connect.php' ?>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-header">
			<div class="card-tools">
				<button class="btn btn-sm btn-primary btn-block" type='button' id="new_branch"><i class="fa fa-plus"></i> New Branch</button>
			</div>
			
		</div>
		<div class="card-body">
		<button onclick="window.print()"class=" btn-primary btn-sm float-right">Print</button>
			<table class="table table-auto tabe-hover table-bordered" id="DynamicDataTable">
				<thead>
					<tr>
						<th>#</th>
						<th>Name</th>
						<th>Address</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$qry = $conn->query("SELECT *,CONCAT(address1,'<br>',address2) as address FROM branches order by  name asc");
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><b><?php echo ucwords($row['name']) ?></b></td>
						<td><b><?php echo $row['address'] ?></b></td>
						<td class="text-center ">
							<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item edit_branch" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_branch" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
		$('#list').DataTable()
	$('#new_branch').click(function(){
		uni_modal("New Branch","manage_branch.php")
	})
	$('.edit_branch').click(function(){
		uni_modal("Edit Branch","manage_branch.php?id="+$(this).attr('data-id'))
	})
	$('.delete_branch').click(function(){
	_conf("Are you sure to delete this Branch?","delete_branch",[$(this).attr('data-id')])
	})
	
	})

	$(document).ready(function () {

		var table = $('#DynamicDataTable').DataTable({

		})
	})
	function delete_branch($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_branch',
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