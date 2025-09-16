<?php include'db_connect.php' ?>
<div class="col-lg-12">
	<div class="card card-outline card-info">
	<div class="card-header" >	
	<a href="index.php?page=new_purchase"><button class=" btn-primary btn-sm float-right">Add PR</button></a><br>

		<div class="card-body">

			<table class="table table-responsive table-hover table-bordered" id="list">
				<!--<colgroup>
					<col width="15%">
					<col width="15%">
					<col width="15%">
					<col width="20%">
					<col width="15%">
					<col width="25%">
					<col width="10%">
					<col width="10%">
				</colgroup>-->
			
				<thead>
					<tr>
						<th>Purchase No#</th>
						<th>Date Requested</th>
						<th>Date Created</th>
						<th>Requested By</th>
						<th>Branch</th>
						<th>Department</th>
						<th>Location</th>
						<th>Noted by</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
				<?php
					$array_purchase = [];
					$where = '';
					if($_SESSION['login_type'] == 3)
						$where .= " where t.customer_id = {$_SESSION['login_id']} ";
					elseif($_SESSION['login_type'] == 2)
						$where .= " where branches.id = {$_SESSION['login_branch_id']} ";
					
					$qry = $conn->query("SELECT purchase.*,CONCAT(customers.lastname,', ',customers.firstname,' ',customers.middlename ) AS fname,
										branches.name AS bname,
										departments.name as dname,
										locations.name as lname
										FROM purchase 
										INNER JOIN customers ON purchase.customer_id = customers.id 
										INNER JOIN branches ON branches.id = customers.branch_id
										INNER JOIN departments ON departments.id = customers.department_id
										INNER JOIN locations ON locations.id = customers.location_id
										$where
										ORDER BY id ASC");
										
					while($row= $qry->fetch_assoc()):

						$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
						unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
						//$desc = strtr(html_entity_decode($row['description']),$trans);
						//$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
						
						if(!in_array($row['purchase_number'],$array_purchase)):
							array_push($array_purchase,$row['purchase_number']);
						?>
							<tr>
								<th class="text-center"><?php echo $row['purchase_number']?></th>
								<td><b><?php echo $row['date_requested']?></td>
								<td><b><?php echo  $row['date_created']?></td>
								<td><b><?php echo  $row['fname']?></td>
								<td><b><?php echo  $row['bname']?></td>
								<td><b><?php echo  $row['dname']?></td>
								<td><b><?php echo  $row['lname']?></td>
								<td><b><?php echo  $row['noted_by']?></td>
								<?php 
									$count_qry = $conn->query("SELECT COUNT(DISTINCT purchase_status) as count
														FROM purchase 
														WHERE purchase_number = '".$row['purchase_number']."'");
									$count_row= $count_qry->fetch_assoc();
									if($count_row['count']== 1):
										$status_qry = $conn->query("SELECT name FROM purchase_status 
																WHERE id = '".$row['purchase_status']."'");
										$status_row= $status_qry->fetch_assoc();
								?>
									<td><b><?php echo $status_row['name']?></td>
								<?php else: ?>
									<td><b><?php echo "Partially Processed"?></td>
								<?php endif; ?>
								<td class="text-center">
									<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
									Action
									</button>
									<div class="dropdown-menu" style="">
									<a class="dropdown-item" href="./index.php?page=view_purchase&num=<?php echo $row['purchase_number'] ?>">View</a>
									<?php if($_SESSION['login_type'] != 3): ?>
									<div class="dropdown-divider"></div>
									<a class="dropdown-item delete_purchase" href="javascript:void(0)" data-id="<?php echo $row['purchase_number'] ?>">Delete</a>
									<?php endif; ?>
									</div>
								</td>
								
							</tr>	
						<?php endif; ?>
					
				<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){	
		var table = $('#list').DataTable({
			order: [
				[2, 'desc']
			]
	});
	$('.dataTables_length').addClass('bs-select');

		table.on('dblclick', 'tbody tr', function () {
    	var data = table.row(this).data();
		data = data[0].replace(/<\/?[^>]+(>|$)/g, "");
		location.href = "./index.php?page=view_purchase&num='"+data+"'";
		});
	$('.delete_purchase').click(function(){
	_conf("Are you sure to delete this purchase requisition?","delete_purchase",[$(this).attr('data-id')])
	})
	})
	function delete_purchase($purchase_number){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_purchase',
			method:'POST',
			data:{purchase_number:$purchase_number},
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