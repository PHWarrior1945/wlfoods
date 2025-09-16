<?php include 'db_connect.php' ?>
<?php 
$qry = $conn->query("SELECT * FROM pullout where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
?>
<div class="container-fluid">
	<form action="" id="update-pullout">
		<input type="hidden" value="<?php echo $id ?>" name='id'>
		<input type="hidden" value="<?php echo $pullout_device_id ?>" name='pullout_device_id'>

		<div class="form-group">
			<label for="" class="control-label">Status</label>
			<select name="status_id" id="status_id" onchange="receive(this)" class="custom-select custom-select-sm">
			<?php
					$pullout_status_qry = $conn->query("SELECT * FROM pullout_status ORDER BY id ASC");
					while($pullout_status_row = $pullout_status_qry->fetch_assoc()):
			?>
					<option value="<?php echo $pullout_status_row['id'] ?>" <?php echo isset($status_id) && $status_id == $pullout_status_row['id'] ? "selected" : '' ?>><?php echo ucwords($pullout_status_row['name']) ?></option>
			<?php endwhile; ?>
			</select>
			<?php if($status_id == 2): ?>
				<div id="hidden">
					<label for="" class="control-label">Received By</label>
					<select name="received_by" id="received_by" class="custom-select custom-select-sm">
						<option selected disabled value=""></option>
					<?php
							$department_id_qry = $conn->query("SELECT id FROM departments WHERE name='COMPUTER TECHNICIAN'");
							$department_id_row= $department_id_qry->fetch_assoc();
							
							$received_by_qry = $conn->query("SELECT *,CONCAT(lastname,',',firstname,' ',middlename) AS name FROM customers WHERE department_id = '".$department_id_row['id']."' ORDER BY id ASC");
							while($received_by_row = $received_by_qry->fetch_assoc()):
					?>
							<option value="<?php echo $received_by_row['id'] ?>" <?php echo isset($received_by) && $received_by == $received_by_row['id']  ? "selected" : '' ?>><?php echo ucwords($received_by_row['name']) ?></option>
					<?php endwhile; ?>
					</select>
				</div>
			<?php else: ?>
				<div id="hidden" hidden>
					<label for="" class="control-label">Received By</label>
					<select name="received_by" id="received_by" class="custom-select custom-select-sm">
						<option selected disabled value=""></option>
					<?php
							$department_id_qry = $conn->query("SELECT id FROM departments WHERE name='COMPUTER TECHNICIAN'");
							$department_id_row= $department_id_qry->fetch_assoc();
							
							$received_by_qry = $conn->query("SELECT *,CONCAT(lastname,',',firstname,' ',middlename) AS name FROM customers WHERE department_id = '".$department_id_row['id']."' ORDER BY id ASC");
							while($received_by_row = $received_by_qry->fetch_assoc()):
					?>
							<option value="<?php echo $received_by_row['id'] ?>" <?php echo isset($received_by) && $received_by == $received_by_row['id']  ? "selected" : '' ?>><?php echo ucwords($received_by_row['name']) ?></option>
					<?php endwhile; ?>
					</select>
				</div>
			<?php endif; ?>
			
		</div>
	</form>
</div>
<script>
	$('#update-pullout').submit(function(e){
		e.preventDefault()
		start_load()
		// $('#msg').html('')

		var status_id = document.getElementById('status_id').value;
		if(status_id == 2){
			$.ajax({
				url:'ajax.php?action=update_pullout_receive',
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
					else{
						alert_toast(resp,"error");
						setTimeout(function(){
							location.reload()
						},2000)
					}
				}
			})
		}
		else{
			$.ajax({
				url:'ajax.php?action=update_pullout',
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
					else{
						alert_toast(resp,"error");
						setTimeout(function(){
							location.reload()
						},2000)
					}
				}
			})
		}
	})

	function receive(choice) {
		let p = document.getElementById('hidden');
		if (choice.value == 2) {
			p.removeAttribute("hidden");
			
		} else {
			p.setAttribute("hidden", true);
		}
	}
	
</script>