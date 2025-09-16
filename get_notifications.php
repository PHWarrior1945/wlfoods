<?php
include('db_connect.php');
session_start();

$response = ['count' => 0, 'tickets' => []];

if($_SESSION['login_type'] == 1){
    $pending_sql = "SELECT t.id, t.subject, t.date_created 
                    FROM tickets t 
                    WHERE t.status = 0 
                    ORDER BY t.date_created DESC LIMIT 5";
    $pending_count = $conn->query("SELECT * FROM tickets WHERE status = 0")->num_rows;
} elseif($_SESSION['login_type'] == 2){
    $pending_sql = "SELECT t.id, t.subject, t.date_created 
                    FROM tickets t
                    INNER JOIN customers c ON c.id = t.customer_id
                    INNER JOIN branches b ON b.id = c.branch_id
                    WHERE t.status = 0 AND b.id = {$_SESSION['login_branch_id']}
                    ORDER BY t.date_created DESC LIMIT 5";
    $pending_count = $conn->query("SELECT * 
                    FROM tickets t
                    INNER JOIN customers c ON c.id = t.customer_id
                    INNER JOIN branches b ON b.id = c.branch_id
                    WHERE t.status = 0 AND b.id = {$_SESSION['login_branch_id']}")->num_rows;
} elseif($_SESSION['login_type'] == 3){
    $pending_sql = "SELECT t.id, t.subject, t.date_created 
                    FROM tickets t 
                    WHERE t.status = 0 AND t.customer_id = {$_SESSION['login_id']}
                    ORDER BY t.date_created DESC LIMIT 5";
    $pending_count = $conn->query("SELECT * FROM tickets WHERE status = 0 AND customer_id = {$_SESSION['login_id']}")->num_rows;
} else {
    $pending_sql = "";
    $pending_count = 0;
}

if($pending_sql != ""){
    $res = $conn->query($pending_sql);
    while($row = $res->fetch_assoc()){
        $response['tickets'][] = [
            'id' => $row['id'],
            'subject' => $row['subject'],
            'date' => date("M d, Y H:i", strtotime($row['date_created']))
        ];
    }
}

$response['count'] = $pending_count;
header('Content-Type: application/json');
echo json_encode($response);
