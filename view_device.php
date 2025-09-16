<?php include 'db_connect.php' ?>
<?php 
$qry = $conn->query("SELECT inventory.*,concat(customers.lastname,', ',customers.firstname,' ',customers.middlename) as cname, 
branches.name as branch_name, 
departments.name as department_name, 
locations.name as location_name,
categories.name as category_name,
pullout_status.name as pullout_status

FROM inventory 
inner join customers on customers.id= inventory.customer_id 
inner join branches on branches.id = inventory.branch_id 
inner join departments on departments.id = inventory.department_id  
inner join locations on locations.id = inventory.location_id  
inner join categories on categories.id = inventory.category_id  
inner join pullout_status on pullout_status.id = inventory.pullout_status_id

 where  inventory.id = ".$_GET['id'])->fetch_array();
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
					<h3 class="card-title badge badge-primary ">Control Number: <?php echo $cnum ?> </h3>

					<button onclick="window.print()"class=" btn-primary btn-sm float-right">Print</button>
				</div>
				
				<div class="card-body">
					
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-6">
								<label for="" class="control-label border-bottom border-primary">Date Purchased</label>
								<p class="ml-2 d-list"><b><?php echo $date_purchase ?></b></p>
								<label for="" class="control-label border-bottom border-danger">Device Name</label>
								<p class="ml-2 d-list"><b><?php echo $dname ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Serial</label>
								<p class="ml-2 d-list"><b><?php echo $serial ?></b></p>
								<label for="" class="control-label border-bottom border-danger">Category</label>
								<p class="ml-2 d-list"><b><?php echo $category_name ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Pull Out Status</label>
								<p class="ml-2 d-list"><b><?php echo $pullout_status ?></b></p>
							</div>
							<div class="col-md-6">
								<label for="" class="control-label border-bottom border-danger">Status</label>
								<p class="ml-2 d-list">

								<?php $status_qry = $conn->query("SELECT name from status where id='".$status_id."'");
									   $status_row= $status_qry->fetch_assoc(); ?>

								<span class="badge badge-secondary"><?php echo $status_row['name'] ?></span>
									
									<?php if($_SESSION['login_type'] != 3): ?>
									<span class="badge btn-outline-primary btn update_status" data-id = '<?php echo $id ?>'>Update Status</span>
									<?php endif; ?>
								</p>
								<label for="" class="control-label border-bottom border-primary">User</label>
								<p class="ml-2 d-list"><b><?php echo $cname ?></b></p>
								<label for="" class="control-label border-bottom border-danger">Branch</label>
								<p class="ml-2 d-list"><b><?php echo $branch_name?></b></p>
								<label for="" class="control-label border-bottom border-primary">Department</label>
								<p class="ml-2 d-list"><b><?php echo $department_name ?></b></p>
								<label for="" class="control-label border-bottom border-danger">Location</label>
								<p class="ml-2 d-list"><b><?php echo $location_name ?></b></p>
								
							</div>
						</div>
						<hr class="border-primary">
						<div>
						<label for="" class="control-label  ">DESCRIPTION:</label>
							<?php echo html_entity_decode($description) ?>
						</div>
					</div>
			
		
		






<script>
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
		uni_modal("Update Device Status","manage_device.php?id="+$(this).attr('data-id'))
	})
	$('#manage-comment').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_comment',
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
			url:'ajax.php?action=delete_comment',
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