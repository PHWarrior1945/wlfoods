<?php include 'db_connect.php' ?>
<?php
if(isset($_GET['id'])){
	$qry = $conn->query("SELECT * FROM branches where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
}
?>
<div class="container-fluid">
	<form action="" id="manage-branch">
		<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
		<div class="form-group">
			<label for="" class="control-label">Name</label>
			<input type="text" class="form-control form-control-sm" name="name" required value = '<?php echo isset($name)? $name: '' ?>'>
		</div>
		<div class="form-group">
			<label for="" class="control-label">Address Line 1</label>
			<textarea name="address1" id="address1" cols="30" rows="1" class="form-control"><?php echo isset($address1)? $address1: '' ?></textarea>
		</div>
		<div class="form-group">
			<label for="" class="control-label">Address Line 2</label>
			<textarea name="address2" id="address2" cols="30" rows="1" class="form-control"><?php echo isset($address2)? $address2: '' ?></textarea>
		</div>
	</form>
</div>
<script>
	$('#manage-branch').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		$.ajax({
			url:'ajax.php?action=save_branch',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved.',"success");
					setTimeout(function(){
						location.replace('index.php?page=branch_list')
					},750)
				}else if(resp == 2){
					$('#msg').html("<div class='alert alert-danger'>Branch already exist.</div>");
					$('[name="name"]').addClass("border-danger")
					end_load()
				}
			}
		})
	})
</script>