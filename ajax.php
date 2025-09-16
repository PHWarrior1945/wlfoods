<?php
ob_start();
$action = $_GET['action'];
include 'admin_class.php';
$crud = new Action();
if($action == 'login'){
	$login = $crud->login();
	if($login)
		echo $login;
}
if($action == 'logout'){
	$logout = $crud->logout();
	if($logout)
		echo $logout;
}
if($action == 'save_user'){
	$save = $crud->save_user();
	if($save)
		echo $save;
}
if($action == 'save_page_img'){
	$save = $crud->save_page_img();
	if($save)
		echo $save;
}
if($action == 'delete_user'){
	$save = $crud->delete_user();
	if($save)
		echo $save;
}
if($action == "save_customer"){
	$save = $crud->save_customer();
	if($save)
		echo $save;
}
if($action == "delete_customer"){
	$delete = $crud->delete_customer();
	if($delete)
		echo $delete;
}
if($action == "save_purchasing"){
	$save = $crud->save_purchasing();
	if($save)
		echo $save;
}
if($action == "delete_purchasing"){
	$delete = $crud->delete_purchasing();
	if($delete)
		echo $delete;
}
if($action == "save_department"){
	$save = $crud->save_department();
	if($save)
		echo $save;
}
if($action == "delete_department"){
	$delete = $crud->delete_department();
	if($delete)
		echo $delete;
}
//inventory
if($action == "save_device"){
	$save = $crud->save_device();
	if($save)
			echo $save;
}
if($action == "delete_device"){
	$delete = $crud->delete_device();
	if($delete)
		echo $delete;
}
	//branhc
if($action == "save_branch"){
	$save = $crud->save_branch();
	if($save)
		echo $save;
}
if($action == "delete_branch"){
	$delete = $crud->delete_branch();
	if($delete)
		echo $delete;
	//location
}
if($action == "save_location"){
	$save = $crud->save_location();
	if($save)
		echo $save;
}
if($action == "delete_location"){
	$delete = $crud->delete_location();
	if($delete)
		echo $delete;

	//position
}
if($action == "save_position"){
	$save = $crud->save_position();
	if($save)
		echo $save;
}
if($action == "delete_position"){
	$delete = $crud->delete_position();
	if($delete)
		echo $delete;

}
if($action == "save_ticket"){
	$save = $crud->save_ticket();
	if($save)
		echo $save;
}
if($action == "delete_ticket"){
	$delete = $crud->delete_ticket();
	if($delete)
		echo $delete;
}

if($action == "delete_pullout"){
	$delete = $crud->delete_pullout();
	if($delete)
		echo $delete;
}

if($action == "save_pullout"){
	$save = $crud->save_pullout();
	if($save)
		echo $save;
}

if($action == "update_customer"){
	$save = $crud->update_customer();
	if($save)
		echo $save;
}

if($action == "update_ticket"){
	$save = $crud->update_ticket();
	if($save)
		echo $save;
}

if($action == "update_status_pullout"){
	$save = $crud->update_status_pullout();
	if($save)
		echo $save;
}
//
if($action == "save_pull"){
	$save = $crud->save_pull();
	if($save)
		echo $save;
}

if($action == "update_pullout"){
	$save = $crud->update_pullout();
	if($save)
		echo $save;
}

if($action == "update_pullout_receive"){
	$save = $crud->update_pullout_receive();
	if($save)
		echo $save;
}

if($action == "edit_pullout"){
	$save = $crud->edit_pullout();
	if($save)
		echo $save;
}
//
if($action == "save_comment"){
	$save = $crud->save_comment();
	if($save)
		echo $save;
}

if($action == "delete_comment"){
	$delete = $crud->delete_comment();
	if($delete)
		echo $delete;
}
if($action == "save_comment_pullout"){
	$save = $crud->save_comment_pullout();
	if($save)
		echo $save;
}
if($action == "delete_comment_pullout"){
	$delete = $crud->delete_comment_pullout();
	if($delete)
		echo $delete;
}


if($action == "grab_branchname"){
	$grab = $crud->grab_branchname();
	if($grab)
		echo $grab;
}

if($action == "grab_departmentname"){
	$grab = $crud->grab_departmentname();
	if($grab)
		echo $grab;
}

if($action == "grab_locationname"){
	$grab = $crud->grab_locationname();
	if($grab)
		echo $grab;
}

if($action == "grab_inventory"){
	$grab = $crud->grab_inventory();
	if($grab)
		echo $grab;
}

if($action == "grab_positionname"){
	$grab = $crud->grab_positionname();
	if($grab)
		echo $grab;
}

if($action == "update_device"){
	$save = $crud->update_device();
	if($save)
		echo $save;
}

if($action == "save_purchase"){
	$save = $crud->save_purchase();
	if($save)
			echo $save;
}
if($action == "delete_purchase"){
	$delete = $crud->delete_purchase();
	if($delete)
		echo $delete;
}
if($action == "save_purchase_comment"){
	$save = $crud->save_purchase_comment();
	if($save)
		echo $save;
}
if($action == "delete_purchase_comment"){
	$delete = $crud->delete_purchase_comment();
	if($delete)
		echo $delete;
}

if($action == "update_purchase_status"){
	$save = $crud->update_purchase_status();
	if($save)
		echo $save;
}

if($action == "save_comment_purchase"){
	$save = $crud->save_comment_purchase();
	if($save)
		echo $save;
}

if($action == "delete_comment_purchase"){
	$delete = $crud->delete_comment_purchase();
	if($delete)
		echo $delete;
}

if($action == "check_image"){
	$save = $crud->check_image();
	if($save)
		echo $save;
}

if($action == "upload_pr"){
	$save = $crud->upload_pr();
	if($save)
		echo $save;
}



ob_end_flush();
?>
