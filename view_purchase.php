<?php include 'db_connect.php' ?>
<?php 

$qry = $conn->query("SELECT *,CONCAT(c.lastname,', ',c.firstname,' ',c.middlename)as cname,
b.name as bname,
d.name as dname,
l.name as lname
FROM purchase p 
inner join customers c on c.id = p.customer_id
inner join branches b on b.id = c.branch_id
inner join departments d on d.id = c.department_id
inner join locations l on l.id = c.location_id
where  p.purchase_number = ".$_GET['num'])->fetch_array();

foreach($qry as $k => $v){
	$$k = $v;
}

date_default_timezone_set('Asia/Kolkata'); 
$date_created=date("Y-m-d");
//echo $dt2;

?>
<style>
	.d-list {
	    display: list-item;
	}
</style>
<div class="col-lg-12">
	<div class="row">
		<div class="col-md-8">
			<div class="card card-outline card-success">
				<div class="card-header">
				<button onclick="window.print()"class=" btn-primary btn-sm float-right">Print</button>
					<h3 class="card-title badge badge-primary">Purchase Requisition Number : <?php echo $purchase_number ?> </h3>
				</div>
				<div class="card-body">
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-6">
								<label for="" class="control-label border-bottom border-primary">User</label>
								<p class="ml-2 d-list"><b><?php echo $cname ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Branch</label>
								<p class="ml-2 d-list"><b><?php echo $bname ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Department</label>
								<p class="ml-2 d-list"><b><?php echo $dname ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Location</label>
								<p class="ml-2 d-list"><b><?php echo $lname ?></b></p>

								
								
							</div>
							<div class="col-md-6">
								<label for="" class="control-label border-bottom border-primary">Noted By</label>
								<p class="ml-2 d-list"><b><?php echo $noted_by ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Date Requested</label>
								<p class="ml-2 d-list"><b><?php echo $date_requested ?></b></p>
								<label for="" class="control-label border-bottom border-primary">Date Created</label>
								<p class="ml-2 d-list"><b><?php echo $date_created ?></b></p>
							</div>
						</div>
						
						<hr class="border-primary">
						
						<div class="col-md-12">
								<label for="" class="control-label border-bottom border-primary">Product</label>
								<table class="table tablel-reponsive table-bordered" id="DynamicDataTable" > 
									<thead>
										
										<tr>
											<th>Purchase Order</th>
											<th>Quantity</th>
											<th>Unit</th>
											<th>Description</th>
											<th>Status</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
									
										<?php 
											$purchase_qry = $conn->query("SELECT purchase.*,purchase_status.name AS sname
																		FROM purchase 
																		INNER JOIN purchase_status ON purchase.purchase_status = purchase_status.id 
																		WHERE purchase.purchase_number = '$purchase_number'
																		ORDER BY purchase.id ASC");
											while($purchase_row= $purchase_qry->fetch_assoc()):
										?>
										<tr>
											<td><?php echo ucwords($purchase_row['po_number']) ?></td>
											<td><?php echo ucwords($purchase_row['product_quantity']) ?></td>
											<td><?php echo ucwords($purchase_row['product_unit']) ?></td>
											<td><?php echo ucwords($purchase_row['product_description']) ?></td>
											<?php if($purchase_row['sname']=="Pending"): ?>
												<td><p class="text-center"><span class="badge badge-secondary">Pending</span></td>	
											<?php elseif($purchase_row['sname']=="For PO"): ?>
												<td><p class="text-center"><span class="badge badge-primary">For PO</span></td>
											<?php elseif($purchase_row['sname']=="Purchased"): ?>
												<td><p class="text-center"><span class="badge badge-success">Purchased</span></td>
											<?php endif; ?>
											<?php if($_SESSION['login_type'] != 3): ?>
												<td><span class="badge btn-outline-primary btn update_status" data-id = '<?php echo $purchase_row['id'] ?>'>Update/Edit</span></p></td>
											<?php endif; ?>
										</tr>
										<?php endwhile; ?>
									</tbody>
								</table>
						
					</div>					

					</div>
				</div>
			</div>
		</div>
		
		<div class="col-md-4" >
			<div class="card card-outline card-primary">
				<div class="card-header">
					<h3 class="card-title">Comment</h3>
					
				</div>
				<div class="card-body p-0 py-2" style="overflow:scroll; height:300px;">
					<div class="container-fluid" >
						<?php 
						$comments = $conn->query("SELECT * FROM comments_purchase where purchase_number = '$purchase_number' order by unix_timestamp(date_created) asc");
						while($row = $comments->fetch_assoc()):
							if($row['user_type'] == 1)
								$uname = $conn->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where id = {$row['user_id']}")->fetch_array()['name'];
							if($row['user_type'] == 2)
								$uname = $conn->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where id = {$row['user_id']}")->fetch_array()['name'];
							if($row['user_type'] == 3)
								$uname = $conn->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where id = {$row['user_id']}")->fetch_array()['name'];
						?>
						<div class="card card-outline card-info" >
							<div class="card-header">
								<h5 class="card-title"><?php echo ucwords($uname) ?></h5>
								<div class="card-tools" >
									<span class="text-muted"><?php echo date("M d, Y h:i:sa",strtotime($row['date_created'])) ?></span>
									<?php if($row['user_type'] == $_SESSION['login_type'] && $row['user_id'] == $_SESSION['login_id']): ?>
									<span class="dropleft">
										<a class="fa fa-ellipsis-v text-muted" href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></a>
										<div class="dropdown-menu" style="">
									        <a class="dropdown-item edit_purchase_comment" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Edit</a>
									        <div class="dropdown-divider"></div>
									        <a class="dropdown-item delete_purchase_comment" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
									     </div>
									</span>	
								<?php endif; ?>
								</div>
							</div>
							<div class="card-body">
								<div>
									<?php echo html_entity_decode($row['comment']) ?>
								</div>
							</div>
						</div>
					<?php endwhile; ?>
					</div>
					<hr class="border-primary">
					<div class="px-2">
						<form action="" id="manage-purchase_comment">
							<div class="form-group">
								<input type="hidden" name="purchase_number" value="<?php echo isset($purchase_number) ? $purchase_number : '' ?>">
								<input type="hidden" name="id" value="">
								<input type="hidden" name="purchase_id" value="<?php echo $id ?>">
								<label for="" class="control-label">New Comment</label>
								<textarea name="comment" id="" cols="30" rows="" class="fom-control summernote2"></textarea>
								
							</div>
							<button class="btn btn-primary btn-sm float-right">Save</button>
							<div id="divToPrint" style="display:none;">
							<div style="width:200px;height:300px;background-color:teal;">
							
									<?php echo $purchase_id; ?>
  				</div>
  			</div>
		</div>
	</div>
</div>

<div>
	<div class="card card-outline card-primary">
		<div class="card-header">
			<h3 class="card-title">Image</h3>
		</div>
		<div class="card-body p-0 py-2">
			<div class="container-fluid">
			<a href="image/pr/<?php echo $purchase_number ?>" target="_blank"><img src="image/pr/<?php echo $purchase_number ?>" style='height: 100%; width: 100%; object-fit: contain'></a>
			<div>
		</div>
	</div>
</div>


<script>
	$(document).ready( function () {
	var table = $('#DynamicDataTable').DataTable({
		"columnDefs": [
			{"className": "dt-center", "targets": "_all"}
		],
		"ordering": false
	});
	} );


	$(function () {
    $('.summernote2').summernote({
		callbacks: {
			onImageUpload: function (data) {
				data.pop();
			}
		},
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
	$('.edit_purchase_comment').click(function(){
		uni_modal("Edit Comment","manage_purchase_comment.php?id="+$(this).attr('data-id'))
	})
	$('.update_status').click(function(){
		uni_modal("Update Purchase Status","manage_purchase.php?id="+$(this).attr('data-id'))
	})
	$('#manage-purchase_comment').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_comment_purchase',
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
				else{
					alert_toast(resp,"error");
					setTimeout(function(){
						location.reload()
					},2000)
				}
			}
		})
	})
	$('.delete_purchase_comment').click(function(){
	_conf("Are you sure to delete this comment?","delete_purchase_comment",[$(this).attr('data-id')])
	})
	function delete_purchase_comment($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_comment_purchase',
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