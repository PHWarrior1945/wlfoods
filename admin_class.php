<?php
session_start();
ini_set('display_errors', 1);
Class Action {
	private $db;

	public function __construct() {
		ob_start();
   	include 'db_connect.php';
    
    $this->db = $conn;
	}
	function __destruct() {
	    $this->db->close();
	    ob_end_flush();
	}

	function login(){
		extract($_POST);
		if($type ==1)
			$qry = $this->db->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where email = '".$username."' and password = '".md5($password)."' and role_id = '1'");
		elseif($type ==2)
			$qry = $this->db->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where email = '".$username."' and password = '".md5($password)."' and role_id = '2'");
		elseif($type ==3)
			$qry = $this->db->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where email = '".$username."' and password = '".md5($password)."' and role_id = '3'");
		elseif($type ==4)
			$qry = $this->db->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM customers where email = '".$username."' and password = '".md5($password)."' and role_id = '4'");
		
			if($qry->num_rows > 0){
			foreach ($qry->fetch_array() as $key => $value) {
				if($key != 'password' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
			$_SESSION['login_type'] = $type;
				return 1;
		}else{
			return 3;
		}
	}
	function logout(){
		session_destroy();
		foreach ($_SESSION as $key => $value) {
			unset($_SESSION[$key]);
		}
		header("location:login.php");
	}

	function save_user(){
		extract($_POST);
		$save = "";

		$grab = $this->db->query("SELECT * FROM customers where id=".$id);
		$row = $grab->fetch_assoc();

		//do this if user only wants to change pass and retain username
		if($row['email'] == $email){

			//check if password input field has value
			if(!$password == ""){

				//check if 2 passwords matched
				if($password == $cpass){
					$password = md5($password);
					$save = $this->db->query("UPDATE customers 
											SET password='$password'
											WHERE id = '$id'");
				}
				else{
					return 3; //password did not match
					exit;
				}
				
			}
			else {
				return 4; //no changes made
				exit;
			}
	
		}

		//do this if user wants to change both password and username
		else{

			//check if username already exist
			$check = $this->db->query("SELECT * FROM customers where email ='$email'")->num_rows;
			if($check > 0){
				return 2; //username already exist
				exit;
			}
			else{
				//check if user only wants to change username and retain password
				if(!$password == ""){

					//check if 2 passwords matched
					if($password == $cpass){
						$password = md5($password);
						$save = $this->db->query("UPDATE customers 
												SET email='$email',password='$password'
												WHERE id = '$id'");
					}
					else{
						return 3; //password did not match
						exit;
					}
					
				}
				else {
					$save = $this->db->query("UPDATE customers 
											SET email='$email'
											WHERE id = '$id'");
				}
			}	
		}

		if($save){
			return 1;
		}
	}
	function delete_user(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM users where id = ".$id);
		if($delete)
			return 1;
	}
	function save_page_img(){
		extract($_POST);
		if($_FILES['img']['tmp_name'] != ''){
				$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
				$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
				if($move){
					$protocol = strtolower(substr($_SERVER["SERVER_PROTOCOL"],0,5))=='https'?'https':'http';
					$hostName = $_SERVER['HTTP_HOST'];
						$path =explode('/',$_SERVER['PHP_SELF']);
						$currentPath = '/'.$path[1]; 
   						 // $pathInfo = pathinfo($currentPath); 

					return json_encode(array('link'=>$protocol.'://'.$hostName.$currentPath.'/admin/assets/uploads/'.$fname));

				}
		}
	}

	function save_customer(){
		extract($_POST);
		$data = "";

		$check = $this->db->query("SELECT * FROM customers where email ='$email' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		if($password != $cpass){
			return 3;
			exit;
		}
		if(empty($id)){
				$pw = md5($password);
				$save = $this->db->query("INSERT INTO customers (firstname,middlename,lastname,branch_id,
										department_id,position_id,location_id,role_id,email,password)
				VALUES ('$firstname','$middlename','$lastname','$branch_id','$department_id','$position_id',
						'$location_id','$role_id','$email','$pw')");
		}else{
			if(empty($password)){
				$save = $this->db->query("UPDATE customers SET firstname='$firstname', lastname='$lastname',
										middlename='$middlename',branch_id='$branch_id',email='$email',
										department_id='$department_id',position_id='$position_id',
										location_id='$location_id',role_id='$role_id' 
										WHERE id = '$id'");
			}
			else{
				$pw = md5($password);
				$save = $this->db->query("UPDATE customers SET firstname='$firstname', lastname='$lastname',
										middlename='$middlename',branch_id='$branch_id',email='$email',
										department_id='$department_id',position_id='$position_id',
										location_id='$location_id',role_id='$role_id',password='$pw'
										WHERE id = '$id'");
			}
		}

		if($save)
			return 1;
	}

	function update_customer(){
		extract($_POST);
			$save = $this->db->query("UPDATE customers SET firstname='$firstname', lastname='$lastname',
									middlename='$middlename',branch_id='$branch_id',email='$email',
									department_id='$department_id',position_id='$position_id',
									location_id='$location_id',role_id='$role_id' 
									WHERE id = '$id'");
		if($save)
			return 1;
		else
			return 2;
	}

	function delete_customer(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM customers where id = ".$id);
		if($delete){
			return 1;
		}
	}
	function save_purchasing(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','cpass')) && !is_numeric($k)){
				if($k =='password')
					$v = md5($v);
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		$check = $this->db->query("SELECT * FROM purchasing where email ='$email' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO purchasing set $data");
		}else{
			$save = $this->db->query("UPDATE purchasing set $data where id = $id");
		}

		if($save)
			return 1;
	}
	function delete_purchasing(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM purchasing where id = ".$id);
		if($delete){
			return 1;
		}
	}
	//branches
	function save_branch(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		$check = $this->db->query("SELECT * FROM branches where name ='$name' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO branches set $data");
		}else{
			$save = $this->db->query("UPDATE branches set $data where id = $id");
		}

		if($save)
			return 1;
	}
	function delete_branch(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM branches where id = ".$id);
		if($delete){
			return 1;
		}
	}

	//location
	function save_location(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		$check = $this->db->query("SELECT * FROM locations where name ='$name' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO locations set $data");
		}else{
			$save = $this->db->query("UPDATE locations set $data where id = $id");
		}

		if($save)
			return 1;
	}
	function delete_location(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM locations where id = ".$id);
		if($delete){
			return 1;
		}
	}


	//position
	function save_position(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		$check = $this->db->query("SELECT * FROM positions where name ='$name' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO positions set $data");
		}else{
			$save = $this->db->query("UPDATE positions set $data where id = $id");
		}

		if($save)
			return 1;
	}
	function delete_position(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM positions where id = ".$id);
		if($delete){
			return 1;
		}
	}
//department
	function save_department(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		$check = $this->db->query("SELECT * FROM departments where name ='$name' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO departments set $data");
		}else{
			$save = $this->db->query("UPDATE departments set $data where id = $id");
		}

		if($save)
			return 1;
	}
	function delete_department(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM departments where id = ".$id);
		if($delete){
			return 1;
		}
	}
	
	function save_ticket(){
		extract($_POST);
		$data = "";
		$admin_id = $_SESSION['login_id'];

		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if($k == 'description'){
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				}
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if(!isset($customer_id)){
			$data .= ", customer_id={$_SESSION['login_id']} ";
		}
		if($_SESSION['login_type'] == 1){
			$data .= ", admin_id={$_SESSION['login_id']} ";
		}
		if(empty($id)){
			if(empty($device_id)){
				$save = $this->db->query("INSERT INTO tickets (subject,description,status,customer_id,admin_id)
									VALUES ('$subject','$description','$status','$customer_id','$admin_id')");
			}
			else{
				$save = $this->db->query("INSERT INTO tickets (subject,description,status,customer_id,admin_id,
											device_id)
									VALUES ('$subject','$description','$status','$customer_id','$admin_id',
												'$device_id')");
			}
			
		}else{
			if(empty($device_id)){
				$save = $this->db->query("UPDATE tickets set subject = '$subject',description = '$description',
				status = '$status',customer_id = '$customer_id', admin_id = '$admin_id' where id = $id");
			}
			else{
				$save = $this->db->query("UPDATE tickets set subject = '$subject',description = '$description',
				status = '$status',customer_id = '$customer_id', admin_id = '$admin_id',
				device_id = '$device_id' where id = $id");
			}
		}

		if($save)
			return 1;
	}

	

	function update_ticket(){
		extract($_POST);
		$save="";
			if($status == 2){
				$save = $this->db->query("UPDATE tickets set status='$status', date_repair='$date_repair',repair_by='$repair_by' where id = $id");
			}
			else{
				$save = $this->db->query("UPDATE tickets set status='$status' where id = $id");
			}
			
		
		if($save)
			return 1;
	}

	function update_status_pullout(){
		extract($_POST);
		$save = $this->db->query("UPDATE pullout set status_id='$pullout_status' where id = $id");
		if($save)
			return 1;
	}
	

	function update_device(){
		extract($_POST);
		$save = $this->db->query("UPDATE inventory set status_id = '$status_id' where id = $id");
		if($save)
			return 1;
	}

	function delete_ticket(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tickets where id = ".$id);
		if($delete){
			return 1;
		}
	}

	//pullout
	function save_pullout(){
		extract($_POST);

		$save = $this->db->query("INSERT INTO pullout (subject,customer_id,pullout_by_id,pullout_device_id,
														pullout_date,description,status_id)
								VALUES ( '$subject','$customer_id','$pullout_by_id','$pullout_device_id',
										'$pullout_date','$description','1')");

		$update = $this->db->query("UPDATE inventory SET pullout_status_id = '1' WHERE id = $pullout_device_id");

		if($save && $update)
			return 1;
	}

	function update_pullout(){
		extract($_POST);
			$data = " '";
		if($_SESSION['login_type'] == 2)
			$data .= ", costumer_id={$_SESSION['login_id']} ";
		$save = $this->db->query("UPDATE pullout set status_id=$status_id where id = $id");
		$save2 = $this->db->query("UPDATE inventory set pullout_status_id = $status_id where id = $pullout_device_id");
		if($save && $save2)
			return 1;
	}

	function update_pullout_receive(){
		extract($_POST);
			$data = " '";
		if($_SESSION['login_type'] == 2)
			$data .= ", costumer_id={$_SESSION['login_id']} ";
		$save = $this->db->query("UPDATE pullout set status_id=$status_id, received_by=$received_by where id = $id");
		$save2 = $this->db->query("UPDATE inventory set pullout_status_id = $status_id where id = $pullout_device_id");
		if($save && $save2)
			return 1;
	}

	function edit_pullout(){
		extract($_POST);

		$update = $this->db->query("UPDATE pullout SET subject = '$subject', customer_id = '$customer_id',
		pullout_by_id = '$pullout_by_id', pullout_device_id = '$pullout_device_id', 
		pullout_date = '$pullout_date', received_by = '$received_by', description = '$description'
		WHERE id = $id");

		if($update)
			return 1;
	}

	function delete_pullout(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM pullout where id = ".$id);
		if($delete){
			return 1;
		}
	}
	//inventory
	function save_device(){
			
		$admin_id=$_SESSION['login_id'];
		extract($_POST);

		$save = "";
		if(empty($id)){
			
			$save = $this->db->query("INSERT INTO inventory (
									cnum, serial, dname, description, customer_id,branch_id,department_id,
									location_id,admin_id,status_id,category_id,date_purchase,position_id)
								VALUES (
									'$cnum', '$serial', '$dname', '$description', '$customer_id',
									'$branch_id','$department_id','$location_id','$admin_id',
									'$status_id','$category_id','$date_purchase','$position_id')");
		}else{
			$save = $this->db->query("UPDATE inventory set 
									cnum = '$cnum', serial = '$serial', dname = '$dname', 
									description = '$description', customer_id = '$customer_id',
									branch_id = '$branch_id', department_id = '$department_id',
									location_id = '$location_id', admin_id = '$admin_id',
									status_id = '$status_id', category_id = '$category_id',
									date_purchase = '$date_purchase', position_id = '$position_id'
									where id = $id");
		}

		if($save)
			return 1;
	}

	function delete_device(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM inventory where id = ".$id);
		if($delete){
			return 1;
		}
	}

	//comments
	function save_comment(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if($k == 'comment'){
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				}
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
			$data .= ", user_type={$_SESSION['login_type']} ";
			$data .= ", user_id={$_SESSION['login_id']} ";
		if(empty($id)){
			$save = $this->db->query("INSERT INTO comments set $data");
		}else{
			$save = $this->db->query("UPDATE comments set $data where id = $id");
		}

		if($save)
			return 1;
	}
	function delete_comment(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM comments where id = ".$id);
		if($delete){
			return 1;
		}
	}

	function save_comment_pullout(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if($k == 'comment'){
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				}
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
			$data .= ", user_type={$_SESSION['login_type']} ";
			$data .= ", user_id={$_SESSION['login_id']} ";
		if(empty($id)){
			$save = $this->db->query("INSERT INTO comments_pullout set $data");
		}else{
			$save = $this->db->query("UPDATE comments_pullout set $data where id = $id");
		}

		if($save)
			return 1;
	}
	function delete_comment_pullout(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM comments_pullout where id = ".$id);
		if($delete){
			return 1;
		}
	}

	function save_comment_purchase(){
		extract($_POST);
		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO comments_purchase (user_id, user_type, purchase_number, comment)
										VALUES ('{$_SESSION['login_id']}','{$_SESSION['login_type']}','$purchase_number','$comment')");
		}else{
			$save = $this->db->query("UPDATE comments_purchase set comment='$comment' where id = $id");
		}

		if($save)
			return 1;
	}
	function delete_comment_purchase(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM comments_purchase where id = ".$id);
		if($delete){
			return 1;
		}
	}	

	function grab_branchname(){
		$branch_id = $_GET['branch'];
		$grab = $this->db->query("SELECT name FROM branches where id=".$branch_id);
		$row = $grab->fetch_assoc();
		if($grab){
			return $row['name'];
		}
	}

	function grab_departmentname(){
		$department_id = $_GET['department'];
		$grab = $this->db->query("SELECT name FROM departments where id=".$department_id);
		$row = $grab->fetch_assoc();
		if($grab){
			return $row['name'];
		}
	}

	function grab_locationname(){
		$location_id = $_GET['location'];
		$grab = $this->db->query("SELECT name FROM locations where id=".$location_id);
		$row = $grab->fetch_assoc();
		if($grab){
			return $row['name'];
		}
	}

	function grab_positionname(){
		$position_id = $_GET['position'];
		$grab = $this->db->query("SELECT name FROM positions where id=".$position_id);
		$row = $grab->fetch_assoc();
		if($grab){
			return $row['name'];
		}
	}

	function grab_inventory(){
		$customer_id = $_GET['customer'];
		$grab = $this->db->query("SELECT * FROM inventory where id=".$customer_id);
		$row = $grab->fetch_assoc();
		if($grab){
			if($grab->num_rows > 0){
				return $row;
			}else {
				return 2;
			}
			
		}
	}

	function save_purchase(){			
		$purchase_number = $_GET['purchase_number'];
		$customer_id = $_GET['customer_id'];
		$noted_by = $_GET['noted_by'];
		$date_requested = $_GET['date_requested'];
		$array_quantity = $_GET['array_quantity'];
		$array_unit = $_GET['array_unit'];
		$array_description = $_GET['array_description'];

		//check if purchase number is unique
		$check = $this->db->query("SELECT COUNT(*) as cout FROM purchase WHERE purchase_number = '$purchase_number'");
		$check_row = $check->fetch_assoc();

		if($check_row['cout']>0){
			return 2;
		}

		for($i=0; $i<=count($array_quantity)-1; $i++){
			$save = $this->db->query("INSERT INTO purchase (purchase_number,customer_id,noted_by,date_requested,
									product_quantity,product_unit,product_description)
							VALUES ('$purchase_number','$customer_id','$noted_by','$date_requested',
								'$array_quantity[$i]','$array_unit[$i]','$array_description[$i]')");
			if(!$save){
				return 3;
			}
		}
		
		if($save){
			return 1;
		}
			
	}

	function delete_purchase(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM purchase where purchase_number = ".$purchase_number);
		$delete1 = $this->db->query("DELETE FROM comments_purchase where purchase_number = ".$purchase_number);
		if($delete && $delete1){
			return 1;
		}
	}

	function update_purchase_status(){			
		extract($_POST);
			$save = $this->db->query("UPDATE purchase 
									set po_number = '$po_number',
										product_quantity = '$product_quantity',
										product_unit = '$product_unit',
										product_description = '$product_description',
										purchase_status = '$purchase_status'
									where id = $id");
		if($save)
			return 1;
	}

	function check_image(){
		extract($_POST);

		if(!isset($_FILES["fileToUpload"]["name"])){
			return 4;
		}

		$target_file = basename($_FILES["fileToUpload"]["name"]);
		$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

		// Allow certain file formats
		if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
			return 2;
		}

		// Check if image file is an actual image or fake
		$check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
		if(!$check) {
			return 3;
		}
		return 1;
	}

	function upload_pr(){	
		extract($_POST);
		$temp = explode(".", $_FILES["fileToUpload"]["name"]);
		$newfilename = $purchase_number . '.' . end($temp);
		$target_dir = "image/pr/";
		$target_file = $target_dir . $newfilename;
		$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

		if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
			return 1;
		}
		else {
			return 2;
		}
	}
	


		
}