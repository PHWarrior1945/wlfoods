<?php include('db_connect.php'); ?>

<!-- 🔔 Floating Notification Bell -->
<?php 
  if($_SESSION['login_type'] == 1){
    $pending_qry = $conn->query("SELECT * FROM tickets WHERE status = 0 ORDER BY date_created DESC LIMIT 5");
    $pending_count = $conn->query("SELECT * FROM tickets WHERE status = 0")->num_rows;
  } elseif($_SESSION['login_type'] == 2){
    $pending_qry = $conn->query("SELECT t.* FROM tickets t
        INNER JOIN customers c ON c.id = t.customer_id
        INNER JOIN branches b ON b.id = c.branch_id
        WHERE t.status = 0 AND b.id = {$_SESSION['login_branch_id']}
        ORDER BY t.date_created DESC LIMIT 5");
    $pending_count = $conn->query("SELECT t.* FROM tickets t
        INNER JOIN customers c ON c.id = t.customer_id
        INNER JOIN branches b ON b.id = c.branch_id
        WHERE t.status = 0 AND b.id = {$_SESSION['login_branch_id']}")->num_rows;
  } elseif($_SESSION['login_type'] == 3){
    $pending_qry = $conn->query("SELECT * FROM tickets WHERE status = 0 AND customer_id = {$_SESSION['login_id']} ORDER BY date_created DESC LIMIT 5");
    $pending_count = $conn->query("SELECT * FROM tickets WHERE status = 0 AND customer_id = {$_SESSION['login_id']}")->num_rows;
  } else {
    $pending_qry = [];
    $pending_count = 0;
  }
?>

<style>
  .dashboard-tiles-row {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 2rem;
  }
  .dashboard-tile {
    flex: 1 1 220px;
    min-width: 220px;
    max-width: 300px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    transition: box-shadow 0.2s, transform 0.2s;
    margin-bottom: 1rem;
    cursor: pointer;
    text-decoration: none !important;
    color: inherit;
    display: block;
  }
  .dashboard-tile:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    transform: translateY(-2px) scale(1.02);
  }
  .dashboard-tile .info-box-icon {
    font-size: 2.2rem;
    border-radius: 12px 12px 0 0;
    padding: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .dashboard-tile .info-box-content {
    padding: 1rem;
    text-align: center;
  }
  .dashboard-tile .info-box-text {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
  }
  .dashboard-tile .info-box-number {
    font-size: 1.5rem;
    font-weight: bold;
    color: #333;
  }
  @media (max-width: 768px) {
    .dashboard-tiles-row {
      flex-direction: column;
      gap: 0.5rem;
    }
    .dashboard-tile {
      max-width: 100%;
      min-width: 0;
    }
  }
</style>

<div class="dropdown" style="position: fixed; top: 15px; right: 20px; z-index: 1050;">
  <a href="#" class="btn btn-light position-relative shadow" id="notifDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="View pending tickets">
    <i class="fas fa-bell fa-lg"></i>
    <?php if($pending_count > 0): ?>
      <span class="badge badge-danger position-absolute" style="top:0; right:0; font-size:0.8rem;">
        <?php echo $pending_count ?>
      </span>
    <?php endif; ?>
  </a>
  <div class="dropdown-menu dropdown-menu-right shadow" aria-labelledby="notifDropdown" style="width:300px; max-height:400px; overflow-y:auto;">
    <h6 class="dropdown-header">Pending Tickets</h6>
    <?php if($pending_count > 0 && $pending_qry): ?>
      <?php while($row = $pending_qry->fetch_assoc()): ?>
        <a class="dropdown-item text-truncate" href="index.php?page=view_ticket&id=<?php echo $row['id'] ?>">
          <i class="fas fa-ticket-alt mr-2"></i> Ticket #<?php echo $row['id'] ?>
          <br>
          <small class="text-muted"><?php echo date("M d, Y h:i A", strtotime($row['date_created'])) ?></small>
        </a>
        <div class="dropdown-divider"></div>
      <?php endwhile; ?>
      <a class="dropdown-item text-center text-primary font-weight-bold" href="index.php?page=ticket_pending">View All Pending</a>
    <?php else: ?>
      <span class="dropdown-item text-muted">No pending tickets</span>
    <?php endif; ?>
  </div>
</div>

<!-- Welcome Card -->
<div class="col-12">
  <div class="card">
    <div class="card-body">
      Welcome <?php echo $_SESSION['login_name'] ?>! 
    </div>  
  </div>
</div>

<!-- Dashboard Tiles (for Admin) -->
<?php if($_SESSION['login_type'] == 1): ?>
<div class="dashboard-tiles-row">
  <a href="./index.php?page=ticket_close" class="dashboard-tile" title="View closed tickets">
    <div class="info-box-icon bg-warning elevation-1"><i class="fas fa-ticket-alt"></i></div>
    <div class="info-box-content">
      <span class="info-box-text">Close Tickets</span>
      <span class="info-box-number"><?php echo $conn->query("SELECT * FROM `tickets` where status = 5;")->num_rows; ?></span>
    </div>
  </a>
  <a href="./index.php?page=ticket_pending" class="dashboard-tile" title="View pending tickets">
    <div class="info-box-icon bg-success elevation-1"><i class="fas fa-ticket-alt"></i></div>
    <div class="info-box-content">
      <span class="info-box-text">Pending Tickets</span>
      <span class="info-box-number"><?php echo $conn->query("SELECT * FROM `tickets` where status = 0;")->num_rows; ?></span>
    </div>
  </a>
  <a href="./index.php?page=ticket_process" class="dashboard-tile" title="View tickets in process">
    <div class="info-box-icon bg-info elevation-1"><i class="fas fa-ticket-alt"></i></div>
    <div class="info-box-content">
      <span class="info-box-text">On-Process Tickets</span>
      <span class="info-box-number"><?php echo $conn->query("SELECT * FROM `tickets` where status = 1;")->num_rows; ?></span>
    </div>
  </a>
  <a href="./index.php?page=ticket_pull" class="dashboard-tile" title="View pull-out tickets">
    <div class="info-box-icon bg-orange elevation-1"><i class="fas fa-ticket-alt"></i></div>
    <div class="info-box-content">
      <span class="info-box-text">Pull-Out</span>
      <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets where status = 4")->num_rows; ?></span>
    </div>
  </a>
  <a href="./index.php?page=ticket_received" class="dashboard-tile" title="View received tickets">
    <div class="info-box-icon bg-lightblue elevation-1"><i class="fas fa-ticket-alt"></i></div>
    <div class="info-box-content">
      <span class="info-box-text">Received</span>
      <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets where status = 3")->num_rows; ?></span>
    </div>
  </a>
  <a href="./index.php?page=ticket_pr" class="dashboard-tile" title="View product requisition tickets">
    <div class="info-box-icon bg-teal elevation-1"><i class="fas fa-ticket-alt"></i></div>
    <div class="info-box-content">
      <span class="info-box-text">P.R <span style="font-size:0.9rem;">(Product Requisition)</span></span>
      <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets where status = 6")->num_rows; ?></span>
    </div>
  </a>
  <a href="./index.php?page=ticket_done" class="dashboard-tile" title="View completed tickets">
    <div class="info-box-icon bg-danger elevation-1"><i class="fas fa-ticket-alt"></i></div>
    <div class="info-box-content">
      <span class="info-box-text">Tickets Done</span>
      <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets where status = 2")->num_rows; ?></span>
    </div>
  </a>
  <a href="./index.php?page=ticket_list" class="dashboard-tile" title="View all tickets">
    <div class="info-box-icon bg-primary elevation-1"><i class="fas fa-ticket-alt"></i></div>
    <div class="info-box-content">
      <span class="info-box-text">Tickets Total</span>
      <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets")->num_rows; ?></span>
    </div>
  </a>
</div>
<?php endif; ?>

<?php
$sql = "SELECT * from inventory";
$result = $conn->query($sql);
?>

<div class="row">
   <!-- Pie chart -->
  <?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?> 
    <div class="col-12 col-sm-30 col-md-30">
      <div class="info-box mb-auto">
        <?php 
          if($_SESSION['login_type'] == 1):
            $new_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='0'");
            $old_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='1'");
            $repair_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='2'");
            $defective_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='3'");
            $disposable_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='4'");
          elseif($_SESSION['login_type'] == 2):
            $new_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='0' AND branch_id='".$_SESSION['login_branch_id']."'");
            $old_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='1' AND branch_id='".$_SESSION['login_branch_id']."'");
            $repair_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='2' AND branch_id='".$_SESSION['login_branch_id']."'");
            $defective_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='3' AND branch_id='".$_SESSION['login_branch_id']."'");
            $disposable_qry = $conn->query("SELECT COUNT(id) AS count FROM inventory WHERE status_id='4' AND branch_id='".$_SESSION['login_branch_id']."'");
          endif;

          $new= $new_qry->fetch_assoc();
          $old= $old_qry->fetch_assoc();
          $repair= $repair_qry->fetch_assoc();
          $defective= $defective_qry->fetch_assoc();
          $disposable= $disposable_qry->fetch_assoc();
        ?>

        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
        <script type="text/javascript">
          google.charts.load('current', {'packages':['corechart']});
          google.charts.setOnLoadCallback(drawChart);

          function drawChart() {
            var data = google.visualization.arrayToDataTable([ 
              ['Status_id', 'id'],
              ['New <?php echo $new['count']?>',<?php echo $new['count']?>],
              ['Old <?php echo $old['count']?>',<?php echo $old['count']?>],
              ['Defective <?php echo $defective['count']?>',<?php echo $defective['count']?>],
              ['For Repair <?php echo $repair['count']?>',<?php echo $repair['count']?>],
              ['Disposal <?php echo $disposable['count']?>',<?php echo $disposable['count']?>]
            ]);

            var options = {
              title: 'Device Inventory'
            };

            var chart = new google.visualization.PieChart(document.getElementById('piechart'));
            chart.draw(data, options);
          }
        </script>
        <div id="piechart" style="width: 900px; height: 200px;"></div>
      </div>
    </div>
  <?php endif; ?>
</div>

<!-- (rest of your info-boxes, stats, and reports remain untouched) -->
<?php include('db_connect.php') ?>
<!-- Info boxes -->
<?php if($_SESSION['login_type'] == 1): ?>
        <div class="row">
           <div class="col-12 col-sm-6 col-md-3">
		  <a href="./index.php?page=ticket_close" class="nav-link nav-ticket_close tree-item">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-ticket-alt"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Close Tickets</span>
                <span class="info-box-number"><?php echo $conn->query("SELECT * FROM `tickets` where status = 5;")->num_rows; ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
		  </a>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
              <a href="./index.php?page=ticket_pending" class="nav-link nav-ticket_pending tree-item">
			<div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-ticket-alt"></i></span>
               <div class="info-box-content">
                <span class="info-box-text">Pending Tickets</span>
                <span class="info-box-number"><?php echo $conn->query("SELECT * FROM `tickets` where status = 0;")->num_rows; ?></span>
    
              </li>
              </div>
			 
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
		   </a>
          <!-- /.col -->
			
          <!-- fix for small devices only -->
		 
          <div class="clearfix hidden-md-up"></div>
          <div class="col-12 col-sm-6 col-md-3">
		   <a href="./index.php?page=ticket_process" class="nav-link nav-ticket_process tree-item">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-ticket-alt"></i></i></span>

             <div class="info-box-content">
                <span class="info-box-text">On-Process Tickets</span>
                <span class="info-box-number"><?php echo $conn->query("SELECT * FROM `tickets` where status = 1;")->num_rows; ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
		  </a>
		 
		  <div class="col-12 col-sm-6 col-md-3">
		  <a href="./index.php?page=ticket_pull" class="nav-link nav-ticket_l tree-item">
            <div class="info-box">
				<span class="info-box-icon bg-orange elevation-1"><i class="fas fa-ticket-alt"></i></span>
              <div class="info-box-content">
               <span class="info-box-text">Pull-Out</span>
                <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets where status = 4")->num_rows; ?></span>
			  
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
		  </a>
       
		  <div class="col-12 col-sm-6 col-md-3">
		  <a href="./index.php?page=ticket_received" class="nav-link nav-ticket_l tree-item">
            <div class="info-box">
				<span class="info-box-icon bg-lightblue elevation-1"><i class="fas fa-ticket-alt"></i></span>
              <div class="info-box-content">
                 <span class="info-box-text">Received</span>
                <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets where status = 3")->num_rows; ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
		  </a>
		  
		  <div class="col-12 col-sm-6 col-md-3">
		  <a href="./index.php?page=ticket_pr" class="nav-link nav-ticket_l tree-item">
            <div class="info-box">
				<span class="info-box-icon bg-teal elevation-1"><i class="fas fa-ticket-alt"></i></span>
              <div class="info-box-content">
                 <span class="info-box-text">P.R<font size="1">(Product Requesition)</font></br></span>
                <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets where status = 6")->num_rows; ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
		   <div class="col-12 col-sm-6 col-md-3">
		  <a href="./index.php?page=ticket_done" class="nav-link nav-ticket_l tree-item">
            <div class="info-box">
				<span class="info-box-icon bg-danger elevation-1"><i class="fas fa-ticket-alt"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Tickets Done</span>
                <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets where status = 2")->num_rows; ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
		   <div class="col-12 col-sm-6 col-md-3">
		  <a href="./index.php?page=ticket_list" class="nav-link nav-ticket_l tree-item">
            <div class="info-box">
				<span class="info-box-icon bg-primary elevation-1"><i class="fas fa-ticket-alt"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Tickets Total</span>
                <span class="info-box-number"><?php echo $conn->query("SELECT * FROM tickets where status = status")->num_rows; ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
		  </a>
		  </a>
		  </a>
		 
		 
		  </a>
          <!-- /.col -->
				
		</div>
		
		
<?php else: ?>
	 <div class="col-12">
          <div class="card">
          	<div class="card-body">
          		Welcome <?php echo $_SESSION['login_name'] ?>!
				
          </div>
      </div>
	  <div>
	  <div class="col-lg-12">
	<div class="card card-outline card-info">
		<div class="card-body">
			<table class="table table-hover table-bordered" id="list"> 
				<colgroup>
					<col width="5%">
					<col width="15%">
					<col width="15%">
					<col width="30%">
					<col width="15%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
				</colgroup>
				<thead>
					<tr>
						<th>Ticket#</th>
						<th>Date Created</th>
						<th>Date Accomplish</th>
						<th>User</th>
						<th>Subject</th>
						<th>Branch</th>
						<th>Location</th>
						<th>Description</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$where = '';
					if($_SESSION['login_type'] == 2)
						$where .= " where t.department_id = {$_SESSION['login_department_id']} ";
					if($_SESSION['login_type'] == 3)
						$where .= " where t.customer_id = {$_SESSION['login_id']} ";
					$qry = $conn->query("SELECT t.*,concat(c.lastname,', ',c.firstname,' ',c.middlename) as cname FROM tickets t inner join customers c on c.id= t.customer_id $where order by unix_timestamp(t.date_created)desc");
					while($row= $qry->fetch_assoc()):
						$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
						unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
						$desc = strtr(html_entity_decode($row['description']),$trans);
						$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
					?>
					<tr>
						
						<th class="text-center"><?php echo $row['id']?></th>
						<td><b><?php echo date(" M D-d,Y h:i:sa",strtotime($row['date_created'])) ?></b></td>
						<td><b><?php echo date(" M D-d,Y h:i:sa",strtotime($row['date_finish'])) ?></b></td>
						<td><b><?php echo ucwords($row['cname']) ?></b></td>
						<td><b><?php echo $row['subject'] ?></b></td>
						<td><b><?php echo $row['branch'] ?></b></td>
						<td><b><?php echo $row['location'] ?></b></td>
						<td><b class="truncate"><?php echo strip_tags($desc) ?></b></td>
						<td>
							<?php if($row['status'] == 0): ?>
								<span class="badge badge-primary">Pending/Open</span>
							<?php elseif($row['status'] == 1): ?>
								<span class="badge badge-Info">Processing</span>
							<?php elseif($row['status'] == 2): ?>
								<span class="badge badge-success">Done</span>
							<?php elseif($row['status'] == 3): ?>
								<span class="badge badge-success">Received</span>
							<?php elseif($row['status'] == 4): ?>
								<span class="badge badge-info">Pull-Out</span>	
							<?php elseif($row['status'] == 5): ?>
								<span class="badge badge-secondary">Closed</span>
							<?php elseif($row['status'] == 6): ?>
								<span class="badge badge-secondary">P.R</span>
							<?php endif; ?>
						</td>
						<td class="text-center">
							<button type="button" aria-expanded="true">
		                     
		                   
		                  <a class="dropdown-item view_ticket" href="./index.php?page=view_ticket&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      </button>
		                      
		                  
						</td>
					</tr>	
				<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script>
	  
	  </div>
<?php endif; ?>
<script>
$(document).ready(function(){
		$('#list').dataTable()
	$('.delete_ticket').click(function(){
	_conf("Are you sure to delete this ticket?","delete_ticket",[$(this).attr('data-id')])
	})
	})
	function delete_ticket($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_ticket',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
</script>