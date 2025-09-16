<?php include'db_connect.php' ?>

	<div class="col-lg-12">
	<div class="card card-outline card-info" >
	<div class="card-header" >	
	<a href="index.php?page=new_device"><button class=" btn-primary btn-sm float-right">Add Device</button></a><br>

		<div class=" card-body" >

		<?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?>
				<select class="form-select float-right mx-1" name="device_filter" id="device_filter">
				<option selected value="">ALL DEVICES</option>
				<?php
					$branch = $conn->query("SELECT * FROM categories ORDER BY name ASC");
					while($row = $branch->fetch_assoc()):
				?>
					<option value='<?php echo $row['name'] ?>'><?php echo ucwords($row['name']) ?></option>
				<?php endwhile; ?>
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


		

			
		<table class="table tablel-reponsive table-bordered" id="DynamicDataTable" > 
		<colgroup>
					<col width="5%">
					<col width="15%">
					<col width="15%">
					<col width="15%">
					<col width="10%">
					<col width="15%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
					<col width="30%">
					<col width="10%">
					<col width="10%">
				</colgroup>
				<thead>
					
					<tr>
						<th>#</th>
						
						<th>Control Number</th>
						<th>Serial</th>
						<th>Device Name</th>
						<th>User</th>
						<th>Branch</th>
						<th>Department</th>
						<th>Position</th>
						<th>Location</th>
						<th>Category</th>
						<th>Status</th>
						<th>Description</th>
						<th>Purchase Date</th>
						<th>Action</th>
						<th>db#</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$i = 1;
						if($_SESSION['login_type'] == 1): 
							$qry = $conn->query("SELECT * FROM inventory order by id desc");
						elseif($_SESSION['login_type'] == 2):
							$qry = $conn->query("SELECT * FROM inventory where branch_id='".$_SESSION['login_branch_id']."' order by id desc");
						elseif($_SESSION['login_type'] == 3):
								$qry = $conn->query("SELECT * FROM inventory where customer_id='".$_SESSION['login_id']."' order by id desc");
						endif; 

						while($row= $qry->fetch_assoc()):
						?>
						<tr>
							<th class="text-center"><?php echo $i++ ?></th>
							<td><b><?php echo ucwords($row['cnum']) ?></b></td>
							<td><b><?php echo $row['serial'] ?></b></td>
							<td><b><?php echo $row['dname'] ?></b></td>

							<?php 
								$user_qry = $conn->query("SELECT CONCAT(lastname,',',firstname,' ',middlename) AS name FROM customers where id='".$row['customer_id']."'");
								$branch_qry = $conn->query("SELECT name FROM branches where id='".$row['branch_id']."'");
								$department_qry = $conn->query("SELECT name FROM departments where id='".$row['department_id']."'");
								$position_qry = $conn->query("SELECT name FROM positions where id='".$row['position_id']."'");
								$location_qry = $conn->query("SELECT name FROM locations where id='".$row['location_id']."'");
								$category_qry = $conn->query("SELECT name FROM categories where id='".$row['category_id']."'");
								$status_qry = $conn->query("SELECT name FROM status where id='".$row['status_id']."'");

								$user_row= $user_qry->fetch_assoc();
								$branch_row= $branch_qry->fetch_assoc();
								$department_row= $department_qry->fetch_assoc();
								$position_row= $position_qry->fetch_assoc();
								$location_row= $location_qry->fetch_assoc();
								$category_row= $category_qry->fetch_assoc();
								$status_row= $status_qry->fetch_assoc();
						
							?>

							<td><b><?php echo $user_row['name'] ?></b></td>
							<td><b><?php echo $branch_row['name'] ?></b></td>
							<td><b><?php echo $department_row['name'] ?></b></td>
							<td><b><?php echo $position_row['name'] ?></b></td>				
							<td><b><?php echo $location_row['name'] ?></b></td>
							
							<td><b><?php echo $category_row['name'] ?></b></td>
							<td><b><?php echo $status_row['name'] ?></b></td>
							<td><b><?php echo $row['description'] ?></b></td>

							<td><b><?php echo $row['date_purchase'] ?></b></td>

							<td class="text-center">
								<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
								Action
								</button>
								<div class="dropdown-menu" style="">
								<a class="dropdown-item" href="./index.php?page=view_device&id=<?php echo $row['id'] ?>">View</a>
								<?php if($_SESSION['login_type'] != 3): ?>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="./index.php?page=edit_device&id=<?php echo $row['id'] ?>">Edit</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item delete_device" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
								<?php endif; ?>
								</div>
							</td>
							<td><b><?php echo $row['id'] ?></b></td>


							</tr>
							<?php endwhile; ?>
					</tbody>




				
			</table>
					</div>
			</div>
		
		
		
	
	</div>
	</div>

<script>
	$(document).ready(function(){
		$('#list').dataTable()
	
	$('.edit_device').click(function(){
		uni_modal("Edit device","new_device.php?id="+$(this).attr('data-id'))
	})
	$('.delete_device').click(function(){
	_conf("Are you sure to delete this device?","delete_device",[$(this).attr('data-id')])
	})
	
	})

	function delete_device($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_device',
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
		const currentDate = new Date().toDateString();
		var table = $('#DynamicDataTable').DataTable({
		
		"scrollX": "30vh",
		"scrollY": "40vh",
		"scrollCollapse": true,
		"columnDefs": [
			{ "visible": false, "targets": 14, "searchable": false }],
		dom: 'lBfrtip',
        buttons: ['colvis','copy', 'csv', 'excel', 'pdf',{
                extend: 'print',
				
                exportOptions: {
                    columns: [ '1,2,3,4,5,6,7,8,9,10,11,12'],
					stripHtml: false
                },
				footer: true,
				
				title:'<div style="text-align:center;"><h1><img src="wl.png" class="center" style="position:static; width:100px;" /></div><div style="text-align:center;"><h1>WL FOODS DEVICE INVENTORY</h1><h2></div><div style="text-align:center;font-size:25px;"> Prepared By: Computer Technician</div></h2><div style="text-align:right;font-size:25px;">Date: <u>'+currentDate+'</u><br></div>',
				
				customize: function (win){

				var last = null;
                var current = null;
                var bod = [];
 
                var css = '@page { size: landscape; }',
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
					
					$(win.document.body)
                        .css( 'font-size', '12pt' )
                        .prepend(
                            
                        )
						.append(
							'<br>',
							'<a style="font-size:15px"><i>Checked By: </i> <b></a><a style="font-size:20px"><?php echo $_SESSION['login_firstname']," " ,$_SESSION['login_lastname'] ?></b></a>'
						);
						
				}
            }]
	});
		$('.dataTables_length').addClass('bs-select');

		table.on('dblclick', 'tbody tr', function () {
    	var data = table.row(this).data();
		data = data[14].replace(/<\/?[^>]+(>|$)/g, "");
		location.href = "./index.php?page=view_device&id='"+data+"'";
		});

		$('select').on('change', function () {
			if(this.id == "branch_filter"){
				table.column(5).search(this.value).draw();
			}
			else if(this.id == "department_filter"){
				if(this.value == ""){
					table.column(6).search(this.value).draw();
				}
				else{
					table.column(6).search("^" + this.value + "$", true, false).draw();
				}
			}
			else if(this.id == "position_filter"){
				if(this.value == ""){
					table.column(7).search(this.value).draw();
				}
				else{
					table.column(7).search("^" + this.value + "$", true, false).draw();
				}
			}
			else if(this.id == "device_filter"){
				if(this.value == ""){
					table.column(9).search(this.value).draw();
				}
				else{
					table.column(9).search("^" + this.value + "$", true, false).draw();
				}
			}

		
		
		})
	});

	
</script>