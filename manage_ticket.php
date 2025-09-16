<?php include 'db_connect.php' ?>
<?php 
$qry = $conn->query("SELECT * FROM tickets where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
date_default_timezone_set('Australia/Melbourne');
$date_repair = date('Y/m/d', time());
?>
<div class="container-fluid">
	<form action="" id="update-ticket">
		<input type="hidden" value="<?php echo $id ?>" name='id'>
		<input type="hidden" name="date_repair" value="<?php echo $date_repair?>" name='date_repair'>

		<div class="form-group">
			<label for="" class="control-label">Status</label>
			<select name="status" id="" class="custom-select custom-select-sm" onchange="toggle(this)">
				<option value="0" <?php echo $status == 0 ? 'selected' : ''; ?>>Pending/Open</option>
				<option value="1" <?php echo $status == 1 ? 'selected' : ''; ?>>Processing</option>
				<option value="2" <?php echo $status == 2 ? 'selected' : ''; ?>>Done</option>
				<option value="3" <?php echo $status == 3 ? 'selected' : ''; ?>>Closed</option>
			</select>
			
		</div>
		<div class="form-group">
			<?php if($status == 2): ?>
				<label for="" class="control-label" id="repair_by_lbl">Repaired By</label>
				<select name="repair_by" id="repair_by" class="custom-select custom-select-sm">
					<option selected disabled value=""></option>
				<?php
						$department_id_qry = $conn->query("SELECT id FROM departments WHERE name='COMPUTER TECHNICIAN'");
						$department_id_row= $department_id_qry->fetch_assoc();
						
						$repair_by_qry = $conn->query("SELECT *,CONCAT(lastname,',',firstname,' ',middlename) AS name FROM customers WHERE department_id = '".$department_id_row['id']."' ORDER BY id ASC");
						while($repair_by_row = $repair_by_qry->fetch_assoc()):
				?>
						<option value="<?php echo $repair_by_row['id'] ?>" <?php echo isset($repair_by) && $repair_by == $repair_by_row['id']  ? "selected" : '' ?>><?php echo ucwords($repair_by_row['name']) ?></option>
				<?php endwhile; ?>
				</select>

			<?php else: ?>
				<label hidden for="" class="control-label" id="repair_by_lbl">Repaired By</label>
				<select hidden name="repair_by" id="repair_by" class="custom-select custom-select-sm">
					<option selected disabled value=""></option>
				<?php
						$department_id_qry = $conn->query("SELECT id FROM departments WHERE name='COMPUTER TECHNICIAN'");
						$department_id_row= $department_id_qry->fetch_assoc();
						
						$repair_by_qry = $conn->query("SELECT *,CONCAT(lastname,',',firstname,' ',middlename) AS name FROM customers WHERE department_id = '".$department_id_row['id']."' ORDER BY id ASC");
						while($repair_by_row = $repair_by_qry->fetch_assoc()):
				?>
						<option value="<?php echo $repair_by_row['id'] ?>" <?php echo isset($repair_by) && $repair_by == $repair_by_row['id']  ? "selected" : '' ?>><?php echo ucwords($repair_by_row['name']) ?></option>
				<?php endwhile; ?>
				</select>
			<?php endif; ?>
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
				else{
					alert_toast(resp,"error");
					setTimeout(function(){
						location.reload()
					},5000)
				}
			}
		})
	})

	function toggle(data){

		var value = data.value;
		var lbl = document.getElementById('repair_by_lbl');
		var slt = document.getElementById('repair_by');

		if(value == 2){
			lbl.hidden = false;
			slt.hidden = false;
		}
		else{
			lbl.hidden = true;
			slt.hidden = true;
		}
		
		
		

	}
</script>