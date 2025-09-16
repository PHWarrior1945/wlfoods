<?php include 'db_connect.php' ?>
<?php 

$qry = $conn->query("SELECT c.*,concat(c.lastname,', ',c.firstname,' ',c.middlename) as cname, 
b.name as bname, 
d.name as dname,
l.name as lname,
r.name as rname

FROM customers c 
inner join branches b on b.id= c.branch_id 
inner join departments d on d.id = c.department_id
inner join locations l on l.id = c.location_id
inner join roles r on r.id = c.role_id

where c.id = ".$_GET['id'])->fetch_array();

foreach($qry as $k => $v){
	$$k = $v;
}
?>
<style>
	.d-list {
	    display: list-item;
	}
</style>

<div class="card card-outline card-success">
				<div class="card-header">
					<h3 class="card-title badge badge-primary ">User ID: <?php echo $id ?> </h3>

					<button onclick="window.print()"class=" btn-primary btn-sm float-right">Print</button>
				</div>
				
				<div class="card-body">
					
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-6">
								<label for="" class="control-label border-bottom border-primary">User</label>
								<p class="ml-2 d-list"><b><?php echo $cname ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Email</label>
								<p class="ml-2 d-list"><b><?php echo $email ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Role</label>
								<p class="ml-2 d-list"><b><?php echo $rname ?></b></p>
							</div>
							<div class="col-md-6">
								
								<label for="" class="control-label border-bottom border-primary">Branch</label>
								<p class="ml-2 d-list"><b><?php echo $bname?></b></p>
								<label for="" class="control-label border-bottom border-primary">Department</label>
								<p class="ml-2 d-list"><b><?php echo $dname ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Location</label>
								<p class="ml-2 d-list"><b><?php echo $lname ?></b></p>
								
							</div>
						</div>
						<hr class="border-primary">
						<div>
							<label for="" class="control-label  ">Devices Owned</label>
							<table class="table tablel-reponsive table-bordered" id="DynamicDataTable" > 
									<thead>
										
										<tr>
											<th>Control Number</th>
											<th>Serial</th>
											<th>Device Name</th>
											<th>Category</th>
											<th>Status</th>
											<th>Purchase Date</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										
										<?php 	
												$device_qry = $conn->query("SELECT i.*,
												c.name as cname,
												s.name as sname
												FROM inventory i
												INNER JOIN categories c ON c.id = i.category_id
												INNER JOIN status s ON s.id = i.status_id
												WHERE i.customer_id = ".$id);
												while($device_row= $device_qry->fetch_assoc()):									
										?>
										<tr>
										<td><p class="text-center"><?php echo $device_row['cnum'] ?></p></td>
										<td><p class="text-center"><?php echo $device_row['serial'] ?></p></td>
										<td><p class="text-center"><?php echo $device_row['dname'] ?></p></td>
										<td><p class="text-center"><?php echo $device_row['cname'] ?></p></td>
										<td><p class="text-center"><?php echo $device_row['sname'] ?></p></td>
										<td><p class="text-center"><?php echo $device_row['date_purchase'] ?></p></td>
										<td><p class="text-center"><a href="./index.php?page=view_device&id=<?php echo $device_row['id'] ?>"><button type="button" class="btn btn-default">View</button></a></p></td>
										</tr>
										<?php endwhile; ?>
										
										
									</tbody>
								</table>
						</div>
					</div>
			






<script>
	$(document).ready( function () {
	var table = $('#DynamicDataTable').DataTable({
		"columnDefs": [
			{"className": "dt-center", "targets": "_all"}
		],
		"language": {
        emptyTable: 'No devices owned.'
    }
	});
	} );

	$(function () {
    $('.summernote2').summernote({
        height: 150,
        toolbar: [
            [ 'style', [ 'style' ] ],
            [ 'font', [ 'bold', 'italic', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
            [ 'fontsize', [ 'fontsize' ] ],
            [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
            [ 'view', [ 'undo', 'redo'] ]
        ]
    })

  })
	$('.edit_comment').click(function(){
		uni_modal("Edit Comment","manage_comment.php?id="+$(this).attr('data-id'))
	})
	$('.update_status').click(function(){
		uni_modal("Update Pull-Out's Status","manage_pullout.php?id="+$(this).attr('data-id'))
	})
	$('#manage-comment').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_comment_pullout',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Comment successfully saved.',"success");
					setTimeout(function(){
						location.reload()
					},1500)
				}
			}
		})
	})
	$('.delete_comment').click(function(){
	_conf("Are you sure to delete this comment?","delete_comment",[$(this).attr('data-id')])
	})
	function delete_comment($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_comment_pullout',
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