<?php include'db_connect.php' ?>
<div class="col-lg-12">
	<div class="card card-outline card-info">
	<div class="card-header" >	
		<a href="index.php?page=new_pullout"><button class=" btn-primary btn-sm float-right">Add Pullout</button></a><br>	
		<div class="card-body">
				
			<table class="table table-responsive table-hover table-bordered" id="list">
				<!--<colgroup>
					<col width="5%">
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
						<th>Pullout Number#</th>
						<th>Pullout Date</th>
						<th>Subject</th>
						<th>User</th>
						<th>Serial</th>
						<th>Device</th>
						<th>Branch</th>
						<th>Department</th>
						<th>Location</th>
						<th>Pullout By</th>
						<th>Received By</th>
						<th>Description</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
				
					$where = '';
					if($_SESSION['login_type'] == 2)
						$where .= " where b.id = {$_SESSION['login_branch_id']} ";
					if($_SESSION['login_type'] == 3)
						$where .= " where p.customer_id = {$_SESSION['login_id']} ";
					$qry = $conn->query("SELECT p.*,concat(c.lastname,', ',c.firstname,' ',c.middlename) as cname,
										b.name as bname, 
										d.name as dname, 
										l.name as lname 
										FROM pullout p 
										inner join customers c on c.id= p.customer_id 
										inner join branches b on b.id= c.branch_id 
										inner join departments d on d.id= c.department_id 
										inner join locations l on l.id= c.location_id 
										$where AND p.status_id > 0
										ORDER by id desc");
					while($row= $qry->fetch_assoc()):
						
						$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
						unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
						$desc = strtr(html_entity_decode($row['description']),$trans);
						$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
					?>
					<tr>
						<td><b><?php echo ucwords($row['id']) ?></b></td>
						
						<td><b><?php echo date("M d, Y",strtotime($row['pullout_date'])) ?></b></td>
						<td><b><?php echo $row['subject'] ?></b></td>
						<td><b><?php echo ucwords($row['cname']) ?></b></td>

						<?php 
								
								$pullout_by_qry = $conn->query("SELECT CONCAT(lastname,', ',firstname,' ',middlename) AS name FROM customers where id='".$row['pullout_by_id']."'");
								$inventory_qry = $conn->query("SELECT i.*,CONCAT(i.cnum,' - ',c.name) AS name FROM inventory i INNER JOIN categories c ON c.id = i.category_id WHERE i.id='".$row['pullout_device_id']."'");
								$pullout_by_row= $pullout_by_qry->fetch_assoc();
								$inventory_row= $inventory_qry->fetch_assoc();

								if($pullout_by_row == null){
									$pullout_by_row['name'] = "";
								}
						?>
								<td><b><?php echo ucwords($inventory_row['serial']) ?></b></td>
						<?php if($inventory_row == null): ?>
								<td><b><?php echo ucwords("") ?></b></td>

						<?php ;else: ?>
								<td><b><?php echo ucwords($inventory_row['name']) ?></b></td>
						<?php ;endif;?>
							
						
						<td><b><?php echo ucwords($row['bname']) ?></b></td>
						<td><b><?php echo ucwords($row['dname']) ?></b></td>
						<td><b><?php echo ucwords($row['lname']) ?></b></td>

						<td><b><?php echo ucwords($pullout_by_row['name']) ?></b></td>
						<?php 
							$user_qry = $conn->query("SELECT CONCAT(lastname,',',firstname,' ',middlename) AS name FROM customers where id='".$row['received_by']."'");
							$user_row= $user_qry->fetch_assoc();

							if($user_row == null):
						?>
							<td><b><?php echo ucwords("") ?></b></td>
						<?php ;else: ?>
							<td><b><?php echo ucwords($user_row['name']) ?></b></td>
						<?php ;endif; ?>

						<td><b class="truncate"><?php echo strip_tags($desc) ?></b></td>
						
						<td class="text-center">
							<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_pull" href="./index.php?page=view_pull&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./index.php?page=edit_pull_out&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_ticket" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
		var table = $('#list').DataTable({
			order: [
				[0, 'desc']
			]
	});
	$('.dataTables_length').addClass('bs-select');

		table.on('dblclick', 'tbody tr', function () {
    	var data = table.row(this).data();
		data = data[0].replace(/<\/?[^>]+(>|$)/g, "");
		location.href = "./index.php?page=view_pull&id='"+data+"'";
	});
	$('.delete_ticket').click(function(){
	_conf("Are you sure to delete this pullout data?","delete_pullout",[$(this).attr('data-id')])
	})
	})
	function delete_pullout($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_pullout',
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