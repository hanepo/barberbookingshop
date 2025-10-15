<?php
date_default_timezone_set('Asia/Kuala_Lumpur'); // Ensure PHP uses Malaysia timezone for all date/time operations
session_start(); // Ensure session is started at the very top

include "connect.php";
include "Includes/functions/functions.php"; // Assuming test_input() is here
include "Includes/templates/header.php";
include "Includes/templates/navbar.php";

// Get client details from session if logged in
$logged_in_client_id = $_SESSION['client_id'] ?? null;
$logged_in_first_name = $_SESSION['first_name'] ?? '';
$logged_in_last_name = $_SESSION['last_name'] ?? '';
$logged_in_client_email = $_SESSION['client_email'] ?? '';

// If client is logged in, try to fetch their phone number if not already in session
$logged_in_phone_number = '';
if ($logged_in_client_id) {
    $stmt_fetch_phone = $con->prepare("SELECT phone_number FROM clients WHERE client_id = ?");
    $stmt_fetch_phone->execute([$logged_in_client_id]);
    $client_data_from_db = $stmt_fetch_phone->fetch(PDO::FETCH_ASSOC);
    if ($client_data_from_db) {
        $logged_in_phone_number = $client_data_from_db['phone_number'];
    }
}

?>

<link rel="stylesheet" href="Design/css/appointment-page-style.css">

<section class="booking_section">
    <div class="container">
        <?php
            if(isset($_POST['submit_book_appointment_form']) && $_SERVER['REQUEST_METHOD'] === 'POST')
            {
                // Selected SERVICES
                $selected_services = $_POST['selected_services'] ?? [];

                // Selected EMPLOYEE
                $selected_employee = $_POST['selected_employee'] ?? null;

                // Selected DATE+TIME
                $selected_date_time = explode(' ', $_POST['desired_date_time'] ?? '');
                $date_selected = $selected_date_time[0] ?? '';
                $start_time = $date_selected." ".($selected_date_time[1] ?? '');
                $end_time = $date_selected." ".($selected_date_time[2] ?? '');

                // Client Details from form (will be pre-filled if logged in)
                $client_first_name = test_input($_POST['client_first_name'] ?? '');
                $client_last_name = test_input($_POST['client_last_name'] ?? '');
                $client_phone_number = test_input($_POST['client_phone_number'] ?? '');
                $client_email = test_input($_POST['client_email'] ?? '');

                // NEW: Get the "appointment for" name
                $appointment_for_name = test_input($_POST['appointment_for_name'] ?? '');


                // Basic Validation
                if (empty($selected_services) || empty($selected_employee) || empty($start_time) || empty($client_first_name) || empty($client_last_name) || empty($client_email)) {
                    echo "<div class='alert alert-danger'>Please fill in all required fields and try again.</div>";
                } else {
                    $con->beginTransaction();
                    try
                    {
                        // Determine client_id for the appointment
                        $appointment_client_id = $logged_in_client_id; // Use logged-in ID if available

                        if (!$logged_in_client_id) {
                            // If NOT logged in, check if client exists by email, or insert new client
                            $stmtCheckClient = $con->prepare("SELECT client_id FROM clients WHERE client_email = ?");
                            $stmtCheckClient->execute([$client_email]);
                            $client_result = $stmtCheckClient->fetch();

                            if($client_result)
                            {
                                $appointment_client_id = $client_result["client_id"];
                            }
                            else
                            {
                                // Insert new client (for non-logged-in users only)
                                $stmtClient = $con->prepare("INSERT INTO clients(first_name, last_name, phone_number, client_email)
                                                                 VALUES (?, ?, ?, ?)");
                                $stmtClient->execute([$client_first_name, $client_last_name, $client_phone_number, $client_email]);
                                $appointment_client_id = $con->lastInsertId();
                            }
                        }
                        // Else, if logged_in_client_id is set, $appointment_client_id is already set.

                        // Insert appointment - UPDATED to include appointment_for_name
                        $stmt_appointment = $con->prepare("INSERT INTO appointments(client_id, employee_id, start_time, end_time_expected, appointment_for_name)
                                                             VALUES (?, ?, ?, ?, ?)");
                        $stmt_appointment->execute([$appointment_client_id, $selected_employee, $start_time, $end_time, $appointment_for_name]);

                        $appointment_id = $con->lastInsertId();

                        // Insert booked services
                        foreach($selected_services as $service)
                        {
                            $stmt = $con->prepare("INSERT INTO services_booked(appointment_id, service_id) VALUES(?, ?)");
                            $stmt->execute([$appointment_id, $service]);
                        }

                        echo "<div class='alert alert-success'>Great! Your booking has been successfully made.</div>";

                        $con->commit();
                    }
                    catch(Exception $e)
                    {
                        $con->rollBack();
                        echo "<div class='alert alert-danger'>".$e->getMessage()."</div>";
                    }
                }
            }
        ?>

        <form method="post" id="appointment_form" action="appointment.php">
            <div class="select_services_div tab_reservation" id="services_tab">
                <div class="alert alert-danger" role="alert" style="display: none">
                    Please, select at least one service!
                </div>
                <div class="text_header"><span>1. Choice of services</span></div>
                <div class="items_tab">
                    <?php
                        $stmt = $con->prepare("SELECT * FROM services");
                        $stmt->execute();
                        $rows = $stmt->fetchAll();
                        foreach($rows as $row)
                        {
                            echo "<div class='itemListElement'>
                                            <div class='item_details'>
                                                <div>{$row['service_name']}</div>
                                                <div class='item_select_part'>
                                                    <span class='service_duration_field'>{$row['service_duration']} min</span>
                                                    <div class='service_price_field'>
                                                        <span style='font-weight: bold;'>RM {$row['service_price']}</span>
                                                    </div>
                                                    <div class='select_item_bttn'>
                                                        <div class='btn-group-toggle' data-toggle='buttons'>
                                                            <label class='service_label item_label btn btn-secondary'>
                                                                <input type='checkbox' name='selected_services[]' value='{$row['service_id']}' autocomplete='off'>Select
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>";
                        }
                    ?>
                </div>
            </div>

            <div class="select_employee_div tab_reservation" id="employees_tab">
                <div class="alert alert-danger" role="alert" style="display: none">
                    Please, select your employee!
                </div>
                <div class="text_header"><span>2. Choice of employee</span></div>
                <div class="btn-group-toggle" data-toggle="buttons">
                    <div class="items_tab">
                        <?php
                            $stmt = $con->prepare("SELECT * FROM employees");
                            $stmt->execute();
                            $rows = $stmt->fetchAll();
                            foreach($rows as $row)
                            {
                                echo "<div class='itemListElement'>
                                                    <div class='item_details'>
                                                        <div>{$row['first_name']} {$row['last_name']}</div>
                                                        <div class='item_select_part'>
                                                            <div class='select_item_bttn'>
                                                                <label class='item_label btn btn-secondary'>
                                                                    <input type='radio' class='radio_employee_select' name='selected_employee' value='{$row['employee_id']}'>Select
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>";
                            }
                        ?>
                    </div>
                </div>
            </div>

            <div class="select_date_time_div tab_reservation" id="calendar_tab">
                <div class="alert alert-danger" role="alert" style="display: none">
                    Please, select time!
                </div>
                <div class="text_header"><span>3. Choice of Date and Time</span></div>
                <div class="calendar_tab" style="overflow-x: auto; overflow-y: visible;" id="calendar_tab_in">
                    <div id="calendar_loading">
                        <img src="Design/images/ajax_loader_gif.gif" style="display: block; margin-left: auto; margin-right: auto;">
                    </div>
                </div>
            </div>

            <div class="client_details_div tab_reservation" id="client_tab">
                <div class="text_header"><span>4. Client Details</span></div>
                <div>
                    <div class="form-group colum-row row">
                        <div class="col-sm-6">
                               <input type="text" name="client_first_name" id="client_first_name" class="form-control" placeholder="First Name" required value="<?php echo htmlspecialchars($logged_in_first_name); ?>">
                        </div>
                        <div class="col-sm-6">
                               <input type="text" name="client_last_name" id="client_last_name" class="form-control" placeholder="Last Name" required value="<?php echo htmlspecialchars($logged_in_last_name); ?>">
                        </div>
                        <div class="col-sm-6">
                               <input type="email" name="client_email" id="client_email" class="form-control" placeholder="E-mail" required value="<?php echo htmlspecialchars($logged_in_client_email); ?>">
                        </div>
                        <div class="col-sm-6">
                               <input type="text" name="client_phone_number" id="client_phone_number" class="form-control" placeholder="Phone number" value="<?php echo htmlspecialchars($logged_in_phone_number); ?>">
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 20px;">
    <label>Is this booking for yourself?</label><br>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="booking_for_option" id="for_self" value="self" checked onclick="toggleBookingNameField(false)">
        <label class="form-check-label" for="for_self">Yes, for myself</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="booking_for_option" id="for_someone_else" value="other" onclick="toggleBookingNameField(true)">
        <label class="form-check-label" for="for_someone_else">No, for someone else</label>
    </div>
</div>

<!-- Hidden input field that will only show if 'someone else' is selected -->
<div class="form-group" id="appointment_for_name_wrapper" style="display: none;">
    <label for="appointment_for_name">Name for this booking:</label>
    <input type="text" name="appointment_for_name" id="appointment_for_name" class="form-control" placeholder="Enter the person's name">
    <small class="form-text text-muted">Enter the name of the person you are booking for.</small>
</div>

                    </div>
            </div>

            <div style="overflow:auto; padding:30px 0px;">
                <div style="float:right;">
                    <input type="hidden" name="submit_book_appointment_form">
                    <button type="button" id="prevBtn" class="next_prev_buttons" style="background-color: #bbbbbb;" onclick="nextPrev(0)">Previous</button>
                    <button type="button" id="nextBtn" class="next_prev_buttons" onclick="nextPrev(1)">Next</button>
                </div>
            </div>

            <div style="text-align:center; margin-top:40px;">
                <span class="step"></span>
                <span class="step"></span>
                <span class="step"></span>
                <span class="step"></span>
            </div>
        </form>
    </div>
</section>


<script>
function toggleBookingNameField(show) {
    const nameWrapper = document.getElementById('appointment_for_name_wrapper');
    if (show) {
        nameWrapper.style.display = 'block';
    } else {
        nameWrapper.style.display = 'none';
        document.getElementById('appointment_for_name').value = ''; // Clear the field if hidden
    }
}
</script>

<?php include "Includes/templates/footer.php"; ?>