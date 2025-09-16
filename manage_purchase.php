<?php include 'db_connect.php' ?>
<?php 
$qry = $conn->query("SELECT * FROM purchase where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
?>
<div class="container-fluid">
	<form action="" id="update-purchase">
		<input type="hidden" value="<?php echo $id ?>" name='id'>
		<div class="form-group">

			<label for="" class="control-label">Purchase Order Number</label>
			<input type="number" name="po_number" id="po_number" class="form-control form-control-sm" required value="<?php echo isset($po_number) ? $po_number : '' ?>">
			
			<label for="" class="control-label">Quantity</label>
			<input type="number" name="product_quantity" id="product_quantity" class="form-control form-control-sm" required value="<?php echo isset($product_quantity) ? $product_quantity : '' ?>">
			
			
			<label for="" class="control-label">Unit</label>
			<select required onchange="setData()" name="product_unit" id="product_unit" class="custom-select custom-select-1">
							<option value="Unit" <?php echo isset($product_unit) && $product_unit == "Unit" ? "selected" : '' ?>>Unit</option>
							<option value="Set" <?php echo isset($product_unit) && $product_unit == "Set" ? "selected" : '' ?>>Set</option>
							<option value="Pcs" <?php echo isset($product_unit) && $product_unit == "Pcs" ? "selected" : '' ?>>Pcs</option>
							<option value="Box" <?php echo isset($product_unit) && $product_unit == "Box" ? "selected" : '' ?>>Box</option>
							<option value="Meter" <?php echo isset($product_unit) && $product_unit == "Meter" ? "selected" : '' ?>>Meter</option>
							<option value="Roll" <?php echo isset($product_unit) && $product_unit == "Roll" ? "selected" : '' ?>>Roll</option>
			</select>
			
			<label for="" class="control-label">Description</label>
			<input type="text" name="product_description" id="product_description" class="form-control form-control-sm" required value="<?php echo isset($product_description) ? $product_description : '' ?>">
			
			<label for="" class="control-label">Status</label>
			<select name="purchase_status" id="purchase_status" class="custom-select custom-select-sm">
			<?php
					$purchase_status_qry = $conn->query("SELECT * FROM purchase_status ORDER BY id ASC");
					while($purchase_status_row = $purchase_status_qry->fetch_assoc()):
			?>
					<option value="<?php echo $purchase_status_row['id'] ?>" <?php echo isset($purchase_status) && $purchase_status == $purchase_status_row['id'] ? "selected" : '' ?>><?php echo ucwords($purchase_status_row['name']) ?></option>
			<?php endwhile; ?>
			</select>
		</div>
	</form>
</div>
<script>
	$('#update-purchase').submit(function(e){
		e.preventDefault()
		start_load()
		// $('#msg').html('')

		$.ajax({
				url:'ajax.php?action=update_purchase_status',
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
		
	})
</script>