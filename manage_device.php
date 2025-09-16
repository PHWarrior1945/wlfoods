<?php include 'db_connect.php' ?>
<?php 
$qry = $conn->query("SELECT * FROM inventory where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
?>
<div class="container-fluid">
	<form action="" id="update-device">
		<input type="hidden" value="<?php echo $id ?>" name='id'>
		<div class="form-group">
			<label for="" class="control-label">Status</label>
			<select required name="status_id" id="status_id" class="custom-select custom-select-sm select2">
				<option disabled value=""></option>
					<?php
						$status_qry = $conn->query("SELECT * FROM status");
						while($row = $status_qry->fetch_assoc()):
					?>
					<option value='<?php echo $row['id'] ?>' <?php echo isset($status_id) && $status_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
				<?php endwhile; ?>
			</select>	
		</div>
	</form>
</div>
<script>
	$('#update-device').submit(function(e){
		e.preventDefault()
		start_load()
		// $('#msg').html('')
		$.ajax({
			url:'ajax.php?action=update_device',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully updated.',"success");
					setTimeout(function(){
						location.reload()
					},1500)
				}
			}
		})
	})
</script>