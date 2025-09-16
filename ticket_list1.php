<?php include'db_connect.php' ?>
	
<div class="col-lg-12">
	<div class="card card-outline card-info">
		<div class="card-body">
		
		
			<table class="table table-auto table-hover table-bordered" id="DynamicDataTable"  > 
				
				<thead>
					<tr>
						<th>Ticket#</th>
						<th>Date Created</th>
						<th>User</th>
						<th>Subject</th>
						<th>Branch</th>
						<th>Department</th>
						<th>Location</th>
						<th>Description</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$where = '';
					if($_SESSION['login_type'] == 2)
						$where .= " where t.branch_id = {$_SESSION['login_branch_id']} ";
					if($_SESSION['login_type'] == 3)
						$where .= " where t.customer_id = {$_SESSION['login_id']} ";
					$qry = $conn->query("SELECT t.*,concat(c.lastname,', ',c.firstname,' ',c.middlename) 
					as cname, 
					b.name as bname,
					d.name as dname,
					l.name as lname
						FROM tickets t 
							inner join customers c on c.id= t.customer_id  
							inner join branches b on b.id= t.branch_id  
							inner join departments d on d.id= t.department_id  
							inner join locations l on l.id= t.location_id  
						$where order by unix_timestamp(t.date_created)desc");
					while($row= $qry->fetch_assoc()):
						$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
						unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
						$desc = strtr(html_entity_decode($row['description']),$trans);
						$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
					?>
					<tr>
						
						<th class="text-center"><?php echo $row['id']?></th>
						<td><b><?php echo date(" M D-d,Y h:i:sa",strtotime($row['date_created'])) ?></b></td>
						
						<td><b><?php echo ucwords($row['cname']) ?></b></td>
						<td><b><?php echo $row['subject'] ?></b></td>
						<td><b><?php echo $row['bname'] ?></b></td>
						<td><b><?php echo $row['dname'] ?></b></td>
						<td><b><?php echo $row['lname'] ?></b></td>
						<td><b><?php echo $desc ?></b></td>
						<td>
							<?php if($row['status'] == 0): ?>
								<span class="badge badge-primary">Pending/Open</span>
							<?php elseif($row['status'] == 1): ?>
								<span class="badge badge-info">Processing</span>
							<?php elseif($row['status'] == 2): ?>
								<span class="badge badge-success">Done</span>
							<?php elseif($row['status'] == 3): ?>
								<span class="badge badge-success">Received</span>
							<?php elseif($row['status'] == 4): ?>
								<span class="badge badge-info">Pull-Out</span>	
							<?php elseif($row['status'] == 5): ?>
								<span class="badge badge-secondary">Closed</span>
							<?php elseif($row['status'] == 6): ?>
								<span class="badge badge-secondary">P.R</span>
							<?php endif; ?>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_ticket" href="./index.php?page=view_ticket&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./index.php?page=edit_ticket&id=<?php echo $row['id'] ?>">Edit</a>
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
		$('#list').dataTable()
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

	$(document).ready(function () {
	$('#DynamicDataTable').DataTable({
		"scrollX": "30vh",
		"scrollY": "40vh",
		"scrollCollapse": true,
		dom: 'lBfrtip',
        buttons: ['colvis','copy', 'csv', 'excel', 'pdf',{
                extend: 'print',
                exportOptions: {
                    columns: [ '0,1,2,3,4,5,6,7,8']
                },
				footer: true,
				title:'<div style="text-align:center;"><h1><img src="wl.png" class="center" style="position:static; width:100px;" />WL FOODS SYSTEM</h1></div><div style="text-align:center;font-size:15px;"><br />#8 Furong Street W.L Compound, <br /><br /> Punturin, Valenzuela City 1447 <br /><br /><br /><br /></div>',
				customize: function (win){
					$(win.document.body)
                        .css( 'font-size', '10pt' )
                        .prepend(
                            
                        )
						.append(
							'<br>',
							'<a style="font-size:15px"><i>Checked By: </i> <b></a><a style="font-size:20px"><?php echo $_SESSION['login_firstname']," " ,$_SESSION['login_lastname'] ?></b></a>'
						);
						
				}
            }]
	});

	});
</script>