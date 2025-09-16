<?php
if(!isset($conn)){
	include 'db_connect.php';
}

?>
<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form id="manage_purchase" method="post" enctype="multipart/form-data">
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
				<input type="hidden" name="array_length" id ="array_length" value="1"> 
				<input type="hidden" name="product_array" id ="product_array" value="0"> 

			<div class="row">
				<div class="col-sm">
					<div class="form-group">
						<label for="" class="control-label">P.R Number</label>
						<input type="number" name="purchase_number" id="purchase_number" class="form-control form-control-sm" required value="<?php echo isset($purchase_number) ? $purchase_number : '' ?>">
					</div>
					<div class="form-group">
							<label for="" class="control-label">Requested By</label>
							<br>
							<select onchange="filter_user()" class="form-select-sm float-right mx-1" name="department_filter" id="department_filter">
								<option selected value="">ALL DEPARTMENTS</option>
									<?php
										$department = $conn->query("SELECT * FROM departments ORDER BY name ASC");
										while($row = $department->fetch_assoc()):
									?>
								<option value='<?php echo $row['id'] ?>'><?php echo ucwords($row['name']) ?></option>
									<?php endwhile; ?>
							</select>
							<?php if($_SESSION['login_type'] == 1): ?>
								<select onchange="filter_user()" class="form-select-sm float-right mx-1" name="branch_filter" id="branch_filter">
									<option selected value="">ALL BRANCHES</option>
									<?php
										$branch = $conn->query("SELECT * FROM branches ORDER BY id ASC");
										while($row = $branch->fetch_assoc()):
									?>
										<option value='<?php echo $row['id'] ?>'><?php echo ucwords($row['name']) ?></option>
									<?php endwhile; ?>
								</select>
							<?php endif; ?>
							<br>
							<select required name="customer_id" id="customer_id" class="custom-select custom-select-sm select2">
								<option selected disabled value=""></option>
							<?php
								if($_SESSION['login_type'] == 1):
									$department = $conn->query("SELECT *,concat(firstname,', ',middlename,' ',lastname) as name FROM customers order by concat(firstname,' ',middlename,' ',lastname) asc");
								elseif($_SESSION['login_type'] == 2):
									$department = $conn->query("SELECT *,concat(firstname,', ',middlename,' ',lastname) as name FROM customers where branch_id = '".$_SESSION['login_branch_id']."' order by concat(lastname,' ',middlename,' ',firstname) asc");

								endif;	
								while($row = $department->fetch_assoc()):
							?>
							
								<option value='<?php echo $row['id'] ?>,<?php echo $row['branch_id'] ?>,<?php echo $row['department_id'] ?>,<?php echo $row['location_id'] ?>,<?php echo $row['position_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>

							<select hidden name="initial_customer_id" id="initial_customer_id" class="custom-select custom-select-sm select2">
							<?php
								if($_SESSION['login_type'] == 1):
									$department = $conn->query("SELECT *,concat(firstname,', ',middlename,' ',lastname) as name FROM customers order by concat(firstname,' ',middlename,' ',lastname) asc");
								elseif($_SESSION['login_type'] == 2):
									$department = $conn->query("SELECT *,concat(firstname,', ',middlename,' ',lastname) as name FROM customers where branch_id = '".$_SESSION['login_branch_id']."' order by concat(lastname,' ',middlename,' ',firstname) asc");

								endif;	
								while($row = $department->fetch_assoc()):
							?>
							
								<option value='<?php echo $row['id'] ?>,<?php echo $row['branch_id'] ?>,<?php echo $row['department_id'] ?>,<?php echo $row['location_id'] ?>,<?php echo $row['position_id'] ?>' <?php echo isset($customer_id) && $customer_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
							<?php endwhile; ?>
							</select>
					</div>
					<div class="form-group">
						<label for="" class="control-label">Noted By</label>
						<input type="text" name="noted_by" id="noted_by" class="form-control form-control-sm" value="<?php echo isset($noted_by) ? $noted_by : '' ?>">			
					</div>
					<div>
						<label class="col-md-3 control-label">Requested Date</label>
							<input required type="date" name="date_requested" id="date_requested" type="text" class="form-control"  value="<?php echo isset($date_requested) ? $date_requested : '' ?>" />
					</div>

		

    </div>
    <div class="col-sm">
		
			<label class="control-label">Product</label>

			<div id="products" class="container" style="overflow:scroll; height:300px;">
				<div class="row">
					<div class="col-sm-2">
						<input required type="number" class="form-control" id="product_quantity_0" name="product_quantity_0" value="" placeholder="Qty">
					</div>
					<div class="col-sm-2.5">
						<select required onchange="setData()" name="product_unit_0" id="product_unit_0" class="custom-select custom-select-1">
							<option selected value="Unit">Unit</option>
							<option value="Set">Set</option>
							<option value="Pcs">Pcs</option>
							<option value="Box">Box</option>
							<option value="Meter">Meter</option>
								<option value="Roll">Roll</option>
						</select>
					</div>
					<div class="col-sm">
						<input required type="text" class="form-control" id="product_description_0" name="product_description_0" value="" placeholder="Description">
					</div>
					<div class="col-sm-1">
						<button class="btn btn-success mr-2" type="button" onclick="add_products()"><b>+</b></button>						
					</div>
					<br>	<br>
				</div>
			</div>
			
								Select image to upload:
  				<input required type="file" name="fileToUpload" id="fileToUpload" accept="image/png, image/jpeg" >
    	</div>
	</div>
	<br>
				<div class="col-lg-12 text-right justify-content-center d-flex">
						<button class="btn btn-primary mr-2" type="submit" name="submit">Save</button>
					<button class="btn btn-secondary" onClick="Javascript:window.location.href = './index.php?page=new_purchase';">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>

	var product_count = 0;
	let product_array = [0];

	let array_quantity = [];
	let array_unit = [];
	let array_description = [];

	$('#manage_purchase').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		
		$('#msg').html('')

		purchase_number = document.getElementById('purchase_number').value;
		customer_id = document.getElementById('customer_id').value;
		noted_by = document.getElementById('noted_by').value;
		date_requested = document.getElementById('date_requested').value;
		
		array_quantity = [];
		array_unit = [];
		array_description = [];

		for(var i=0; i<=product_array.length-1; i++){
			array_quantity.push(document.getElementById('product_quantity_'+product_array[i]).value);
			array_unit.push(document.getElementById('product_unit_'+product_array[i]).value);
			array_description.push(document.getElementById('product_description_'+product_array[i]).value);
		}

			$.ajax({    
			type: "GET",
			url:'ajax.php?action=save_purchase',     
			data: { 
				purchase_number: purchase_number,
				customer_id: customer_id,
				noted_by: noted_by,
				date_requested: date_requested,
				array_quantity: array_quantity,
				array_unit: array_unit,
				array_description: array_description
			 },  
			success:function(resp){
					if(resp == 1){
						start_load()
						upload_image();
					}
					else if(resp == 2){
						alert_toast('Purchase number already exists.',"error");
					}
					else{
						alert_toast(resp,"error");
					}
				}
			});
	

		
	})

	$(document).ready(function(){
		var elements = document.getElementById("manage_purchase").elements;
		for (var i = 0, element; element = elements[i++];) {
			if (element.type === "select-one"){
				if(element.id == "customer_id"){
					console.log(element.id);
					$("#"+element.id).select2();
				}		
			}
		}
	})

	$("#fileToUpload").on('change', function(){
		var form = document.forms.manage_purchase;	

		if(!document.getElementById('fileToUpload').value==""){
			//check if image is valid
			$.ajax({
				url:'ajax.php?action=check_image',
				data: new FormData($(form)[0]),
				cache: false,
				contentType: false,
				processData: false,
				method: 'POST',
				type: 'POST',
					success:function(resp){
						if(resp == 1){
							
						}
						else if(resp == 2){
							alert_toast("File selected must be of type JPG or PNG.","error");
							document.getElementById('fileToUpload').value= null;
						}
						else if(resp == 3){
							alert_toast("File selected is not an image.","error");
							document.getElementById('fileToUpload').value= null;
						}
						else if(resp == 4){
							alert_toast("Invalid file selected.","error");
							document.getElementById('fileToUpload').value= null;
						}
					}
			})
		}
	});

	function setData(){
			customer_id = document.getElementById('customer_id').value.split(',')[0];
			branch_id = document.getElementById('customer_id').value.split(',')[1];
			department_id = document.getElementById('customer_id').value.split(',')[2];
			location_id = document.getElementById('customer_id').value.split(',')[3];
		
    		document.getElementById('branch_id').setAttribute('value',branch_id);
			document.getElementById('department_id').setAttribute('value',department_id);
			document.getElementById('location_id').setAttribute('value',location_id);

			//delete all option from select menu then insert option with selected & disabled attributes
			document.getElementById("pullout_device_id").innerHTML = "";
			$('#pullout_device_id').append($('<option>', {
						value: "",
						text: "",
						disabled: true,
						selected: true
					}));

			$("#pullout_device_id_initial > option").each(function() {
				if(this.value.split(',')[1] == customer_id){
					
					$('#pullout_device_id').append($('<option>', {
						value: this.value.split(',')[0],
						text: this.text
					}));
					//alert(customer_id);
				/*
					//$("#pull_device_id").append('<option value='this.value.split(',')[0]'>'this.text'</option>');
					*/
				}
				
			});
	}
	
	function add_products() {
		product_count++;
		var objTo = document.getElementById('products')
		var divtest = document.createElement("div");
		divtest.setAttribute("class", "form-group removeclass"+product_count);
		var rdiv = 'removeclass'+product_count;
		//divtest.innerHTML = '<br><div class="col-sm-2 nopadding float-left"><input required type="number" class="form-control" id="product_quantity_'+product_count+'" name="product_quantity_'+product_count+'" value="" placeholder="Qty"></div><div class="col-sm-2.5 nopadding float-left"><select required onchange="setData()" name="product_unit_'+product_count+'" id="product_unit_'+product_count+'" class="custom-select custom-select-1" placeholder="Unit"><option selected value="Unit">Unit</option><option value="Pcs">Pcs</option><option value="Box">Box</option><option value="Meter">Meter</option><option value="Roll">Roll</option></select></div><div class="col-sm-5 nopadding float-left"><input required type="text" class="form-control" id="product_description_'+product_count+'" name="product_description_'+product_count+'" value="" placeholder="Description"></div><div class="col-sm-1 nopadding float-left"><button class="btn btn-danger mr-2" type="button" onclick="remove_products('+product_count+')"><b>-</b></button></div>';
		//divtest.innerHTML = '<div class="col-sm-2 nopadding float-left"><input required type="number" class="form-control" id="product_quantity_'+product_count+'" name="product_quantity_'+product_count+'" value="" placeholder="Qty"></div><div class="col-sm-2.5 nopadding float-left"><select required onchange="setData()" name="product_unit_'+product_count+'" id="product_unit_'+product_count+'" class="custom-select custom-select-1" placeholder="Unit"><option selected value="Unit">Unit</option><option value="Pcs">Pcs</option><option value="Box">Box</option><option value="Meter">Meter</option><option value="Roll">Roll</option></select></div><div class="col-sm-5 nopadding float-left"><input required type="text" class="form-control" id="product_description_'+product_count+'" name="product_description_'+product_count+'" value="" placeholder="Description"></div><div class="col-sm-1 nopadding float-left"><button class="btn btn-danger mr-2" type="button" onclick="remove_products('+product_count+')"><b>-</b></button></div>';
		divtest.innerHTML = '<div class="row"><div class="col-sm-2"><input required type="number" class="form-control" id="product_quantity_'+product_count+'" name="product_quantity_'+product_count+'" value="" placeholder="Qty"></div><div class="col-sm-2.5"><select required onchange="setData()" name="product_unit_'+product_count+'" id="product_unit_'+product_count+'" class="custom-select custom-select-1"><option selected value="Unit">Unit</option><option value="Set">Set</option><option value="Pcs">Pcs</option><option value="Box">Box</option><option value="Meter">Meter</option><option value="Roll">Roll</option></select></div><div class="col-sm"><input required type="text" class="form-control" id="product_description_'+product_count+'" name="product_description_'+product_count+'" value="" placeholder="Description"></div><div class="col-sm-1"><button class="btn btn-danger mr-2" type="button" onclick="remove_products('+product_count+')"><b>-</b></button></div></div>';

		objTo.appendChild(divtest)
		product_array.push(product_count);

		document.getElementById('array_length').setAttribute('value',product_array.length);
		document.getElementById('product_array').setAttribute('value',"");
		product_array.forEach(create_input_array);


	}

	function remove_products(rid) {
			$('.removeclass'+rid).remove();
			for(var i=0; i<=product_array.length-1; i++){
				if(product_array[i] == rid){
					product_array.splice(i, 1)
				}
			}
			document.getElementById('array_length').setAttribute('value',product_array.length);
			document.getElementById('product_array').setAttribute('value',"");
			product_array.forEach(create_input_array);

	}

	function create_input_array(item){
		if(document.getElementById('product_array').value == ""){
			document.getElementById('product_array').setAttribute('value',item);
		}
		else{
			$str = document.getElementById('product_array').value;
			document.getElementById('product_array').setAttribute('value',$str+','+item);
		}
	}


	function filter_user(){
		var branch_id = document.getElementById('branch_filter').value;
		var department_id = document.getElementById('department_filter').value;


		//delete all option from select then insert selected & disabled option
		document.getElementById("customer_id").innerHTML = "";
		
			$('#customer_id').append($('<option>', {
						value: "",
						text: "",
						disabled: true,
						selected: true
					}));

		if(branch_id == "" && department_id == ""){
			$("#initial_customer_id > option").each(function() {
					$('#customer_id').append($('<option>', {
						value: this.value,
						text: this.text
					}));
			});
		}
		else if(branch_id == "" && !department_id == ""){
			$("#initial_customer_id > option").each(function() {
				if(this.value.split(',')[2] == department_id){
					
					$('#customer_id').append($('<option>', {
						value: this.value,
						text: this.text
					}));
				}
				
			});
		}
		else if(!branch_id == "" && department_id == ""){
			$("#initial_customer_id > option").each(function() {
				if(this.value.split(',')[1] == branch_id){
					
					$('#customer_id').append($('<option>', {
						value: this.value,
						text: this.text
					}));
				}
				
			});
		}
		else if(!branch_id == "" && !department_id == ""){
			$("#initial_customer_id > option").each(function() {
				if(this.value.split(',')[1] == branch_id && this.value.split(',')[2] == department_id){
					
					$('#customer_id').append($('<option>', {
						value: this.value,
						text: this.text
					}));
				}
				
			});
		}

	}

	function upload_image(){
		var form = document.forms.manage_purchase;

		//upload image
		$.ajax({
			url:'ajax.php?action=upload_pr',
			data: new FormData($(form)[0]),
			cache: false,
			contentType: false,
			processData: false,
			method: 'POST',
			type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved.',"success");
					setTimeout(function(){
						location.replace('index.php?page=new_purchase')
					},750)
				}
				else{
					alert_toast(resp,"error");
				}
			}
		})
	}
</script>