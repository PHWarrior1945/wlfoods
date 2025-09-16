<?php include 'db_connect.php' ?>
<?php 
$qry = $conn->query("SELECT t.*,concat(c.lastname,', ',c.firstname,' ',c.middlename)
 as cname, b.name 
 as bname, d.name
 as dname , l.name
 as lname
 FROM tickets t 
 inner join customers c on c.id= t.customer_id 
 inner join branches b on b.id = c.branch_id 
 inner join departments d on d.id = c.department_id  
 inner join locations l on l.id = c.location_id  
 where  t.id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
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
					<h3 class="card-title badge badge-primary ">Ticket Number# : <?php echo $id ?> </h3>
					<button onclick="window.print()"class=" btn-primary btn-sm float-right">Print</button>
				</div>
				
				<div class="card-body">
					
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-6">
								<label for="" class="control-label border-bottom border-primary">Date Created</label>
								<p class="ml-2 d-list"><b><?php echo $date_created ?></b></p>
								<label for="" class="control-label border-bottom border-danger">Subject/Error</label>
								<p class="ml-2 d-list"><b><?php echo $subject ?></b></p>
								<label for="" class="control-label border-bottom border-danger">Device name</label>
								<?php  
									$dev_qry = $conn->query("SELECT dname FROM inventory WHERE id = '".$device_id."'");
									$dev_row= $dev_qry->fetch_assoc();
									if($dev_row==null){
										$dev_row['dname'] = '';
									}
								?>
								<p class="ml-2 d-list"><b><?php echo $dev_row['dname'] ?></b></p>
								<label for="" class="control-label border-bottom border-primary">User</label>
								<p class="ml-2 d-list"><b><?php echo $cname ?></b></p>
								
								<label for="" class="control-label border-bottom border-danger">Location</label>
								<p class="ml-2 d-list"><b><?php echo $lname ?></b></p>
								
							</div>
							<div class="col-md-6">
								<label for="" class="control-label border-bottom border-primary">Status</label>
								<p class="ml-2 d-list">
									<?php if($status == 0): ?>
										<span class="badge badge-primary">Pending/Open</span>
									<?php elseif($status == 1): ?>
										<span class="badge badge-lightblue">Processing</span>
									<?php elseif($status == 2): ?>
										<span class="badge badge-success">Done</span>
									<?php elseif($status == 3): ?>
										<span class="badge badge-success">Closed</span>
									<?php endif; ?>

									<?php if($_SESSION['login_type'] != 3): ?>
									<span class="badge btn-outline-primary btn update_status" data-id = '<?php echo $id ?>'>Update Status</span>
									<?php endif; ?>
								</p>
								<label for="" class="control-label border-bottom border-danger">Need Support From</label>
								<p class="ml-2 d-list"><b><?php echo $bname?></b></p>
								
								<label for="" class="control-label border-bottom border-danger">Computer Technician</label>
								<?php 
								
								
								$user_qry = $conn->query("SELECT CONCAT(lastname,',',firstname,' ',middlename) AS name FROM customers where id='".$repair_by."'");
								$user_row= $user_qry->fetch_assoc();

								if($user_row==null):
								?>						
									<p class="ml-2 d-list"><b><?php echo "" ?></b></p>
								<?php else: ?>
									<p class="ml-2 d-list"><b><?php echo $user_row['name'] ?></b></p>
								<?php endif; ?>
								<label for="" class="control-label border-bottom border-danger">Date Repair</label>
								<p class="ml-2 d-list"><b><?php echo $date_repair ?></b></p>
							</div>
						</div>
						<hr class="border-primary">
						<div>
						<label for="" class="control-label  ">DESCRIPTION:</label>
							<?php echo html_entity_decode($description) ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="col-md-4">
			<div class="card card-outline card-primary">
				<div class="card-header">
					<h3 class="card-title">Comment/s</h3>
				</div>
				
				<div class="card-body p-0 py-2">
					<div class="container-fluid">
						<?php 
						$comments = $conn->query("SELECT * FROM comments where ticket_id = '$id' order by unix_timestamp(date_created) asc");
						while($row = $comments->fetch_assoc()):
							if($row['user_type'] == 1)
								$uname = $conn->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where id = {$row['user_id']}")->fetch_array()['name'];
							if($row['user_type'] == 2)
								$uname = $conn->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where id = {$row['user_id']}")->fetch_array()['name'];
							if($row['user_type'] == 3)
								$uname = $conn->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where id = {$row['user_id']}")->fetch_array()['name'];
						?>
						
						<div class="card card-outline card-info">
							<div class="card-header">
								<h5 class="card-title"><?php echo ucwords($uname) ?></h5>
								<div class="card-tools">
									<span class="text-muted"><?php echo date("M d, Y h:i:sa",strtotime($row['date_created'])) ?></span>
									<?php if($row['user_type'] == $_SESSION['login_type'] && $row['user_id'] == $_SESSION['login_id']): ?>
									<span class="dropleft">
										<a class="fa fa-ellipsis-v text-muted" href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></a>
										<div class="dropdown-menu" style="">
									        <a class="dropdown-item edit_comment" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Edit</a>
									        <div class="dropdown-divider"></div>
									        <a class="dropdown-item delete_comment" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
						<form action="" id="manage-comment">
							<div class="form-group">
								<input type="hidden" name="id" value="">
								<input type="hidden" name="ticket_id" value="<?php echo $id ?>">
								<label for="" class="control-label">New Comment</label>
								<textarea name="comment" id="" cols="30" rows="" class="fom-control summernote2" required></textarea>
								
							</div>


							<button class="btn btn-primary btn-sm float-right mr-1">Save</button>

							
							<div id="divToPrint" style="display:none;">
							<div style="width:200px;height:300px;background-color:teal;">
							
									<?php echo $ticket_id; ?>      
  </div>
</div>






<script>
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
	$('.edit_comment').click(function(){
		uni_modal("Edit Comment","manage_comment.php?id="+$(this).attr('data-id'))
	})
	$('.update_status').click(function(){
		uni_modal("Update Ticket's Status","manage_ticket.php?id="+$(this).attr('data-id'))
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