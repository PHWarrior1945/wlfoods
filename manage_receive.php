<?php include 'db_connect.php' ?>
<?php 
$qry = $conn->query("SELECT * FROM tickets where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
?>
<div class="container-fluid">
	<form action="" id="update-ticket">
		<input type="hidden" value="<?php echo $id ?>" name='id'>
		<div class="form-group">
			<label for="" class="control-label">Status</label>
			<select name="status" id="" class="custom-select custom-select-sm">
				
				<option value="3" <?php echo $status == 3 ? 'selected' : ''; ?>>Recieved</option>
				<option value="4" <?php echo $status == 4 ? 'selected' : ''; ?>>Pull-Out</option>
				
			</select>
		</div>
	</form>
</div>
<script>
	$('#update-ticket').submit(function(e){
		e.preventDefault()
		start_load()
		// $('#msg').html('')
		$.ajax({
			url:'ajax.php?action=update_ticket',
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