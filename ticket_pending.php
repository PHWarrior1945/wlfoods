<?php include'db_connect.php' ?>
	
<div class="col-lg-12">
	<div class="card card-outline card-info">
		<div class="card-body">
		<button onclick="href=print.php"class=" btn-primary btn-sm float-right">Print</button>
			<table class="table table-responsive table-hover table-bordered" id="list">
				
				<thead>
				
					<tr>
						<th>Ticket Number#</th>
						<th>Date Created</th>
						<th>User</th>
						<th>Subject</th>
						<th>Branch</th>
						<th>Location</th>
						<th>Description</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$where = '';
					if($_SESSION['login_type'] == 2)
						$where .= " where b.id = {$_SESSION['login_branch_id']} ";
					elseif($_SESSION['login_type'] == 3)
						$where .= " where t.customer_id = {$_SESSION['login_id']} ";
					$qry = $conn->query("SELECT t.*,
										CONCAT(lastname,', ',firstname,' ',middlename) as cname,
										b.name as bname,
										l.name as lname
										FROM tickets t
										INNER JOIN customers c ON c.id = t.customer_id
										INNER JOIN branches b on b.id = c.branch_id
										INNER JOIN locations l on l.id = c.location_id
										$where AND t.status = 0;");
					while($row= $qry->fetch_assoc()):
						$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
						unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
						$desc = strtr(html_entity_decode($row['description']),$trans);
						$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
						
						$user_qry = $conn->query("SELECT *,CONCAT(lastname,firstname) as cname FROM customers WHERE id = ".$row['customer_id']);
						$user_row = $user_qry->fetch_assoc();
					?>
					<tr>
						<th class="text-center"><?php echo $row['id']?></th>
						<td><b><?php echo date("M d, Y - h:i:sa",strtotime($row['date_created'])) ?></b></td>
						<td><b><?php echo ucwords($row['cname']) ?></b></td>
						<td><b><?php echo $row['subject'] ?></b></td>	
					 	<td><b><?php echo $row['bname'] ?></b></td>	
						<td><b><?php echo $row['lname'] ?></b></td>	
						
						<td><b class="truncate"><?php echo strip_tags($desc) ?></b></td>
						<td>
							<?php if($row['status'] == 0): ?>
								<span class="badge badge-primary">Pending/Open</span>
							<?php elseif($row['status'] == 1): ?>
								<span class="badge badge-Info">Processing</span>
							<?php elseif($row['status'] == 2): ?>
								<span class="badge badge-success">Done</span>
							<?php elseif($row['status'] == 3): ?>
								<span class="badge badge-success">Received</span>
							<?php elseif($row['status'] == 4): ?>
								<span class="badge badge-info">Pull-Out</span>	
							<?php else: ?>
								<span class="badge badge-secondary">Closed</span>
							<?php endif; ?>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_ticket" href="./index.php?page=view_ticket&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      <?php if($_SESSION['login_type'] == 1): ?>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="./index.php?page=edit_ticket&id=<?php echo $row['id'] ?>">Edit</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item delete_ticket" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
							   <?php endif; ?>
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
		$('#list').dataTable({
			order: [
				[0, 'desc']
			]
	});
	$('.delete_ticket').click(function(){
	_conf("Are you sure to delete this ticket?","delete_ticket",[$(this).attr('data-id')])
	})
	})
	function delete_ticket($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_ticket',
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