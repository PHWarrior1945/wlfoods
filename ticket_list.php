<?php 
include'db_connect.php';


$address_qry = $conn->query("SELECT address1, address2
FROM branches
WHERE id = ".$_SESSION['login_branch_id']);
$print_address = $address_qry->fetch_assoc();
$address1 = $print_address['address1'];
$address2 = $print_address['address2'];
?>


<div class="col-lg-12">
	<div class="card card-outline card-info">
	<div class="card-header" >	
	<a href="index.php?page=new_ticket"><button class=" btn-primary btn-sm float-right">Add Ticket</button></a><br>
	
		<input type="hidden" name="address1" value="<?php echo isset($address1) ? $address1 : '' ?>">
	<input type="hidden" name="address2" value="<?php echo isset($address2) ? $address2 : '' ?>">

		<div class="card-body">
		<?php if($_SESSION['login_type'] == 1): ?>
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
				<colgroup>
					<col width="5%">
					<col width="15%">
					<col width="15%">
					<col width="15%">
					<col width="20%">
					<col width="15%">
					<col width="25%">
					<col width="10%">
					<col width="10%">
				</colgroup>
				<thead>
					<tr>
						<th>Ticket #</th>
						<th>Date Created</th>
						<th>User</th>
						<th>Branch</th>
						<th>Department</th>
						<th>Location</th>
						<th>Subject</th>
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
						$where .= " where b.id = {$_SESSION['login_branch_id']} ";
					if($_SESSION['login_type'] == 3)
						$where .= " where t.customer_id = {$_SESSION['login_id']} ";
					$qry = $conn->query("SELECT t.* 
					FROM tickets t 
					INNER JOIN customers c ON c.id = t.customer_id
					INNER JOIN branches b ON b.id = c.branch_id
					$where 
					ORDER BY t.date_created desc");
					while($row= $qry->fetch_assoc()):
						$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
						unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
						$desc = strtr(html_entity_decode($row['description']),$trans);
						$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);

						$user_qry = $conn->query("SELECT *,CONCAT(lastname,', ',firstname,' ',middlename) as cname FROM customers WHERE id = ".$row['customer_id']);
						$user_row = $user_qry->fetch_assoc();

						$branch_qry = $conn->query("SELECT name as bname FROM branches WHERE id = ".$user_row['branch_id']);
						$department_qry = $conn->query("SELECT name as dname FROM departments WHERE id = ".$user_row['department_id']);
						$location_qry = $conn->query("SELECT name as lname FROM locations WHERE id = ".$user_row['location_id']);

						$branch_row = $branch_qry->fetch_assoc();
						$department_row = $department_qry->fetch_assoc();
						$location_row = $location_qry->fetch_assoc();
					?>
					
					<tr>
					<td><b><?php echo ucwords($row['id']) ?></b></td>
						<td><b><?php echo date("M d, Y - h:i:sa",strtotime($row['date_created'])) ?></b></td>
						<td><b><?php echo ucwords($user_row['cname']) ?></b></td>
						<td><b><?php echo ucwords($branch_row['bname']) ?></b></td>
						<td><b><?php echo ucwords($department_row['dname']) ?></b></td>
						<td><b><?php echo ucwords($location_row['lname']) ?></b></td>
						<td><b><?php echo $row['subject'] ?></b></td>
						
						<td><b class="truncate"><?php echo strip_tags($desc) ?></b></td>
						<td>
							<?php if($row['status'] == 0): ?>
								<span class="badge badge-primary">Pending/Open</span>
							<?php elseif($row['status'] == 1): ?>
								<span class="badge badge-Info">Processing</span>
							<?php elseif($row['status'] == 2): ?>
								<span class="badge badge-success">Done</span>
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
		$('#DynamicDataTable').dataTable()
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
		var table = $('#list').DataTable({
			order: [
				[0, 'desc']
			],
		"scrollX": "30vh",
		"scrollY": "40vh",
		"scrollCollapse": true,
		dom: 'lBfrtip',
        buttons: ['colvis','copy', 'csv', 'excel', 'pdf',{
                extend: 'print',
				
                exportOptions: {
                    columns: [ '1,2,3,4,5,6,7,8'],
					stripHtml: false
                },
				footer: true,
				title:'<div style="text-align:center;"><h1><img src="wl.png" class="center" style="position:static; width:100px;" />WL FOODS SYSTEM</h1></div><div style="text-align:center;font-size:15px;"><br />'+getAddress(1)+'<br><br>'+getAddress(2)+'<br><br></div>',
				customize: function (win){

				var last = null;
                var current = null;
                var bod = [];
 
                var css = '@page { size: portrait; }',
                    head = win.document.head || win.document.getElementsByTagName('head')[0],
                    style = win.document.createElement('style');
 
                style.type = 'text/css';
                style.media = 'print';
 
                if (style.styleSheet)
                {
                  style.styleSheet.cssText = css;
                }
                else
                {
                  style.appendChild(win.document.createTextNode(css));
                }
 
                head.appendChild(style);
					/*
					$(win.document.body)
                        .css( 'font-size', '10pt' )
                        .prepend(
                            
                        )
						.append(
							'<br>',
							'<a style="font-size:15px"><i>Checked By: </i> <b></a><a style="font-size:20px"><?php echo $_SESSION['login_firstname']," " ,$_SESSION['login_lastname'] ?></b></a>'
						);
						*/
				}
            }]

			
	});
		$('.dataTables_length').addClass('bs-select');

		table.on('dblclick', 'tbody tr', function () {
    	var data = table.row(this).data();
		data = data[0].replace(/<\/?[^>]+(>|$)/g, "");
		location.href = "./index.php?page=view_ticket&id='"+data+"'";
		});


		$('select').on('change', function () {
			if(this.id == "branch_filter"){
				table.column(3).search(this.value).draw();
			}
		})


		
	});

	function getAddress(i){
		if(i==1){
			var address1 = '<?php echo $address1 ?>';
			return address1;
		}
		else if(i==2){
			var address2 = '<?php echo $address2 ?>';
			return address2;
		}
	}
	
</script>