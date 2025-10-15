<?php 
	session_start();

	//Check If user is already logged in
	if(isset($_SESSION['username_barbershop_Xw211qAAsq4']) && isset($_SESSION['password_barbershop_Xw211qAAsq4']))
	{
        //Page Title
        $pageTitle = 'Admin Browser';

        //Includes
        include 'connect.php';
        include 'Includes/functions/functions.php'; 
        include 'Includes/templates/header.php';

?>
	<!-- Begin Page Content -->
	<div class="container-fluid">
		
		<!-- Page Heading -->
		<div class="d-sm-flex align-items-center justify-content-between mb-4">
			<h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <a href="generate_appointments_pdf.php" target="_blank" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
    <i class="fas fa-download fa-sm text-white-50"></i>
    Generate Report
</a>
		</div>

		<!-- Content Row -->
		<div class="row">

			<div class="col-xl-3 col-md-6 mb-4">
				<div class="card border-left-primary shadow h-100 py-2">
					<div class="card-body">
				  		<div class="row no-gutters align-items-center">
							<div class="col mr-2">
					  			<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
					  				Total Clients
					  			</div>
					  			<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo countItems("client_id","clients")?></div>
							</div>
							<div class="col-auto">
					  			<i class="bs bs-boy fa-2x text-gray-300"></i>
							</div>
				  		</div>
					</div>
			  	</div>
			</div>

			<div class="col-xl-3 col-md-6 mb-4">
				<div class="card border-left-success shadow h-100 py-2">
					<div class="card-body">
				  		<div class="row no-gutters align-items-center">
							<div class="col mr-2">
					  			<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
					  				Total Services
					  			</div>
					  			<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo countItems("service_id","services")?></div>
							</div>
							<div class="col-auto">
					  			<i class="bs bs-scissors-1 fa-2x text-gray-300"></i>
							</div>
				  		</div>
					</div>
			  	</div>
			</div>

			<div class="col-xl-3 col-md-6 mb-4">
				<div class="card border-left-info shadow h-100 py-2">
					<div class="card-body">
				  		<div class="row no-gutters align-items-center">
							<div class="col mr-2">
					  			<div class="text-xs font-weight-bold text-info text-uppercase mb-1">
					  				Employees
					  			</div>
					  			<div class="row no-gutters align-items-center">
									<div class="col-auto">
						  				<div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo countItems("employee_id","employees")?></div>
									</div>
					  			</div>
							</div>
							<div class="col-auto">
					  			<i class="bs bs-man fa-2x text-gray-300"></i>
							</div>
				  		</div>
					</div>
			  	</div>
			</div>

			<div class="col-xl-3 col-md-6 mb-4">
				<div class="card border-left-warning shadow h-100 py-2">
					<div class="card-body">
				  		<div class="row no-gutters align-items-center">
							<div class="col mr-2">
					  			<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
					  				Appointments
					  			</div>
					  			<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo countItems("appointment_id","appointments")?></div>
							</div>
							<div class="col-auto">
					  			<i class="fas fa-calendar fa-2x text-gray-300"></i>
							</div>
				 		</div>
					</div>
			  	</div>
			</div>
		</div>

		<!-- Appointment Tables -->
        <div class="card shadow mb-4">
            <div class="card-header tab" style="padding: 0px !important;background: #36b9cc!important">
            	<button class="tablinks active" onclick="openTab(event, 'Upcoming')">
            		Upcoming Bookings
            	</button>
                <button class="tablinks" onclick="openTab(event, 'All')">
                	All Bookings
                </button>
                <button class="tablinks" onclick="openTab(event, 'Canceled')">
                	Canceled Bookings
                </button>
            </div>
            <div class="card-body">
            	<div class="table-responsive">
                	<table class="table table-bordered tabcontent" id="Upcoming" style="display:table" width="100%" cellspacing="0">
                  		<thead>
                                <tr>
                                    <th>
                                        Queue
                                    </th>
                                    <th>
                                        Client
                                    </th>
                                    <th>
                                        Appointment For
                                    </th>
                                    <th>
                                        Booked Services
                                    </th>
                                    <th>
                                        Start Time
                                    </th>
                                    <th>
                                        End Time Expected
                                    </th>
                                    <th>
                                        Employee
                                    </th>
                                    <th>
                                        Payment
                                    </th>
                                    <th>
                                        Manage
                                    </th>
                                </tr>
                            </thead>
                            <tbody>

                            <?php
                    // Assuming $con (database connection) is available from an include
                    // and session_start() is handled elsewhere if this is part of a larger page.
                    // For this snippet, I'll add a minimal session_start() for safety.
                    if (session_status() == PHP_SESSION_NONE) {
                        session_start();
                    }
                    include "connect.php"; // Assuming connect.php defines $con

                    $stmt = $con->prepare("SELECT a.*, c.first_name as client_first_name, c.last_name as client_last_name, e.first_name as employee_first_name, e.last_name as employee_last_name
                                            FROM appointments a
                                            JOIN clients c ON a.client_id = c.client_id
                                            JOIN employees e ON a.employee_id = e.employee_id
                                            WHERE start_time >= ?
                                            AND canceled = 0
                                            ORDER BY start_time;");
                    $stmt->execute(array(date('Y-m-d H:i:s')));
                    $rows = $stmt->fetchAll();
                    $count = $stmt->rowCount();
                    
                    if($count == 0)
                    {
                        echo "<tr>";
                            echo "<td colspan='7' style='text-align:center;'>"; // Adjusted colspan to 7 for new structure
                                echo "List of your upcoming bookings will be presented here";
                            echo "</td>";
                        echo "</tr>";
                    }
                    else
                    {
                        foreach($rows as $row)
                        {
                            echo "<tr>";
                                echo "<td>";
                                    echo "NT00" . $row['appointment_id']; // <<< --- CHANGE IS HERE
                                echo "</td>";
                                echo "<td>";
                                // Display client's full name
                                echo htmlspecialchars($row['client_first_name'] . ' ' . $row['client_last_name']);
                            echo "</td>";
                            echo "<td>";
                                // Display 'Appointment For' name, defaulting to client's name if not specified
                                echo !empty($row['appointment_for_name']) ? htmlspecialchars($row['appointment_for_name']) : htmlspecialchars($row['client_first_name'] . ' ' . $row['client_last_name']);
                            echo "</td>";
                                echo "<td>";
                                    $stmtServices = $con->prepare("SELECT service_name
                                                                    FROM services s, services_booked sb
                                                                    WHERE s.service_id = sb.service_id
                                                                    AND appointment_id = ?");
                                    $stmtServices->execute(array($row['appointment_id']));
                                    $rowsServices = $stmtServices->fetchAll();
                                    foreach($rowsServices as $rowsService)
                                    {
                                        echo "- " . htmlspecialchars($rowsService['service_name']);
                                        // Check if there are more services, if so, add a line break
                                        if (next($rowsServices) == true)  echo " <br> ";
                                    }
                                echo "</td>";
                                echo "<td>";
                                echo date("Y-m-d H:i", strtotime($row['start_time'])); // Format Start Time
                                echo "</td>";
                                echo "<td>";
                                    echo date("H:i", strtotime($row['end_time_expected'])); // Format End Time
                                echo "</td>";
                                echo "<td>";
                                    // Display employee's full name
                                    echo htmlspecialchars($row['employee_first_name'] . ' ' . $row['employee_last_name']);
                                echo "</td>";
                                echo "<td>";
                                echo ($row['paid'] == 1) ? '<span class="badge badge-success">Done</span>' : '<span class="badge badge-warning">Not Yet</span>';
                                echo "</td>";
                                echo "<td>";
                                    $cancel_data = "cancel_appointment_".$row["appointment_id"];
                                    ?>
                                               		<ul class="list-inline m-0">

                                                        <!-- CANCEL BUTTON -->

                                                        <li class="list-inline-item" data-toggle="tooltip" title="Cancel Appointment">
                                                            <button class="btn btn-danger btn-sm rounded-0" type="button" data-toggle="modal" data-target="#<?php echo $cancel_data; ?>" data-placement="top">
                                                                <i class="fas fa-calendar-times"></i>
                                                            </button>

                                                            <!-- CANCEL MODAL -->
                                                            <div class="modal fade" id="<?php echo $cancel_data; ?>" tabindex="-1" role="dialog" aria-labelledby="<?php echo $cancel_data; ?>" aria-hidden="true">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title">Cancel Appointment</h5>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <p>Are you sure you want to cancel this appointment?</p>
                                                                            <div class="form-group">
                                                                                <label>Tell Us Why?</label>
                                                                                <textarea class="form-control" id=<?php echo "appointment_cancellation_reason_".$row['appointment_id'] ?>></textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                                                                            <button type="button" data-id = "<?php echo $row['appointment_id']; ?>" class="btn btn-danger cancel_appointment_button">Yes, Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </li>
                                                    </ul>

                                               		<?php
                                                echo "</td>";
                                            echo "</tr>";
                                        }
                                    }

                                ?>

                            </tbody>
                	</table>
                	<table class="table table-bordered tabcontent" id="All" width="100%" cellspacing="0">
                  		<thead>
                            <tr>
                                <th>
                                    Queue
                                </th>
                                <th>
                                    Client
                                </th>
                                <th>
                                    Appointment For
                                </th>
                                <th>
                                    Booked Services
                                </th>
                                <th>
                                    Start Time
                                </th>
                                <th>
                                    End Time Expected
                                </th>
                                <th>
                                    Client
                                </th>
                                <th>
                                    Employee
                                </th>
                                <th>
                                    Payment
                                </th>
                                <th>
                                    Status
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                    // Ensure $con (database connection) is available from an include
                    // and session_start() is handled elsewhere if this is part of a larger page.
                    if (session_status() == PHP_SESSION_NONE) {
                        session_start();
                    }
                    include "connect.php"; // Assuming connect.php defines $con

                    // Optimized query to fetch client and employee names directly
                    $stmt = $con->prepare("SELECT a.*, 
                                                c.first_name AS client_first_name, 
                                                c.last_name AS client_last_name,
                                                e.first_name AS employee_first_name, 
                                                e.last_name AS employee_last_name
                                            FROM appointments a 
                                            JOIN clients c ON a.client_id = c.client_id
                                            JOIN employees e ON a.employee_id = e.employee_id
                                            ORDER BY start_time DESC;"); // Ordered by start_time DESC for "All" (most recent first)
                    $stmt->execute();
                    $rows = $stmt->fetchAll();
                    $count = $stmt->rowCount();

                    if($count == 0)
                    {
                        echo "<tr>";
                            // Adjusted colspan to 7 to account for new "Queue" and "Status" columns
                            echo "<td colspan='7' style='text-align:center;'>"; 
                                echo "List of all bookings will be presented here";
                            echo "</td>";
                        echo "</tr>";
                    }
                    else
                    {
                        foreach($rows as $row)
                        {
                            echo "<tr>";
                                echo "<td>";
                                    echo "NT00" . $row['appointment_id']; // Display appointment_id as Queue
                                echo "</td>";
                                echo "<td>";
                                // Display client's full name
                                echo htmlspecialchars($row['client_first_name'] . ' ' . $row['client_last_name']);
                                echo "</td>";
                                echo "<td>";
                                // Display 'Appointment For' name, defaulting to client's name if not specified
                                echo !empty($row['appointment_for_name']) ? htmlspecialchars($row['appointment_for_name']) : htmlspecialchars($row['client_first_name'] . ' ' . $row['client_last_name']);
                                echo "</td>";
                                echo "<td>";
                                    $stmtServices = $con->prepare("SELECT service_name
                                                                    FROM services s, services_booked sb
                                                                    WHERE s.service_id = sb.service_id
                                                                    AND appointment_id = ?");
                                    $stmtServices->execute(array($row['appointment_id']));
                                    $rowsServices = $stmtServices->fetchAll();
                                    foreach($rowsServices as $rowsService)
                                    {
                                        echo htmlspecialchars($rowsService['service_name']);
                                        if (next($rowsServices) == true) echo " + ";
                                    }
                                echo "</td>";
                                echo "<td>";
                                echo date("Y-m-d H:i", strtotime($row['start_time'])); // Formatted Start Time
                                echo "</td>";
                                echo "<td>";
                                    echo date("H:i", strtotime($row['end_time_expected'])); // Formatted End Time
                                echo "</td>";
                                echo "<td>";
                                    // Display client's full name from the main query
                                    echo htmlspecialchars($row['client_first_name'] . ' ' . $row['client_last_name']);
                                echo "</td>";
                                echo "<td>";
                                    // Display employee's full name from the main query
                                    echo htmlspecialchars($row['employee_first_name'] . ' ' . $row['employee_last_name']);
                                echo "</td>";
                                echo "<td>";
                                echo ($row['paid'] == 1) ? '<span class="badge badge-success">Done</span>' : '<span class="badge badge-warning">Not Yet</span>';
                                echo "</td>";
                                echo "<td>";
                                    echo $row['canceled'] ? 'Canceled' : 'Active'; // Display booking status
                                echo "</td>";
                            echo "</tr>";
                        }
                    }
                ?>

                            
                        </tbody>
                	</table>
                	<table class="table table-bordered tabcontent" id="Canceled" width="100%" cellspacing="0">
                  		<thead>
                            <tr>
                                <th>
                                    Queue
                                </th>
                                <th>
                                    Start Time
                                </th>
                                <th>
                                    Client
                                </th>
                                <th>
                                    Cancellation Reason
                                </th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                                $stmt = $con->prepare("SELECT * 
                                                FROM appointments a , clients c
                                                where canceled = 1
                                                and a.client_id = c.client_id
                                                ");
                                $stmt->execute(array());
                                $rows = $stmt->fetchAll();
                                $count = $stmt->rowCount();

                                if($count == 0)
                                {

                                    echo "<tr>";
                                        echo "<td colspan='5' style='text-align:center;'>";
                                            echo "List of your canceled bookings will be presented here";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                                else
                                {

                                    foreach($rows as $row)
                                    {
                                        echo "<tr>";
                                            echo "<td>";
                                                echo "NT00" . $row['appointment_id']; // Display appointment_id as Queue
                                            echo "</td>";
                                            echo "<td>";
                                                echo $row['start_time'];
                                            echo "</td>";
                                            echo "<td>";
                                                echo $row['first_name'] . " " . $row['last_name'];
                                            echo "</td>";
                                            echo "<td>";
                                                
                                                echo $row['cancellation_reason'];
                                                    
                                            echo "</td>";
                                        echo "</tr>";
                                    }
                                }

                            ?>

                        </tbody>
                	</table>
              	</div>
            </div>
        </div>
	</div>


<?php
        
		//Include Footer
		include 'Includes/templates/footer.php';
	}
	else
    {
    	header('Location: login.php');
        exit();
    }

?>
