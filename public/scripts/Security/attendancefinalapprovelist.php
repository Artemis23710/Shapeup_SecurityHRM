<?php

/*
 * DataTables example server-side processing script.
 *
 * Please note that this script is intentionally extremely simply to show how
 * server-side processing can be implemented, and probably shouldn't be used as
 * the basis for a large complex system. It is suitable for simple use cases as
 * for learning.
 *
 * See http://datatables.net/usage/server-side for full details on the server-
 * side processing requirements of DataTables.
 *
 * @license MIT - http://datatables.net/license_mit
 */

/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * Easy set variables
 */

// DB table to use
$table = 'empattendances_locations';

// Table's primary key
$primaryKey = 'id';

// Array of database columns which should be read and sent back to DataTables.
// The `db` parameter represents the column name in the database, while the `dt`
// parameter represents the DataTables column identifier. In this case simple
// indexes
$columns = array(
	array( 'db' => '`u`.`empid`', 'dt' => 'empid', 'field' => 'empid'),
	array( 'db' => '`u`.`epfno`', 'dt' => 'epfno', 'field' => 'epfno'),
	array( 'db' => '`u`.`serviceno`', 'dt' => 'serviceno', 'field' => 'serviceno'),
	array( 'db' => '`u`.`empname`', 'dt' => 'empname', 'field' => 'empname'),
	array( 'db' => '`u`.`total_work_days`', 'dt' => 'total_work_days', 'field' => 'total_work_days'),
	array( 'db' => '`u`.`total_leaves`', 'dt' => 'total_leaves', 'field' => 'total_leaves'),
	array( 'db' => '`u`.`total_absent`', 'dt' => 'total_absent', 'field' => 'total_absent'),
	array( 'db' => '`u`.`total_extraot_hours`', 'dt' => 'total_extraot_hours', 'field' => 'total_extraot_hours'),
	array( 'db' => '`u`.`total_shift_hours`', 'dt' => 'total_shift_hours', 'field' => 'total_shift_hours'),
	array( 'db' => '`u`.`total_saturdayshifts`', 'dt' => 'total_saturdayshifts', 'field' => 'total_saturdayshifts'),
	array( 'db' => '`u`.`total_specialdaysshifts`', 'dt' => 'total_specialdaysshifts', 'field' => 'total_specialdaysshifts')
);

// SQL server connection information
require('../config.php');

$sql_details = array(
	'user' => $db_username,
	'pass' => $db_password,
	'db'   => $db_name,
	'host' => $db_host
);

/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

// require( 'ssp.class.php' );
require('../ssp.customized.class.php' );

$selectedsubregion = $_POST['subregion'];
$selectedmonth = $_POST['selected_month'];

list($seletedyear, $selectmonth) = explode('-', $selectedmonth);

$firstDay = date('Y-m-01', strtotime($selectedmonth));
$lastDay = date('Y-m-t', strtotime($selectedmonth));

$joinQuery = "FROM (SELECT 
						empl.epf_no AS `epfno`,
						empl.serviceno AS `serviceno`,
						emp.emp_name_with_initial AS `empname`, 
						emp.`id` AS `empid`,
						SUM(empl.`client_approve_workshift`) AS `total_work_days`,
						SUM(empl.`total_leave`) AS `total_leaves`,
						SUM(empl.`total_absent`) AS `total_absent`,
						SUM(empl.`client_approve_othours`) AS `total_extraot_hours`,
						SUM(empl.`total_shift_hours`) AS `total_shift_hours`,
						atte.total_saturday AS `total_saturdayshifts`,
						atte.total_specialdays AS `total_specialdaysshifts`
						FROM 
						`cilentapproveattenadnce` AS `empl`
						LEFT JOIN  
						`employees` AS `emp` ON (`emp`.`id` = `empl`.`employee_id`)
						LEFT JOIN  
						`customerbranches` AS `cb` ON (`cb`.`id` = `empl`.`clientbranchid`)
						LEFT JOIN 
						`subregions` AS `sr` ON (`sr`.`id` = `cb`.`subregion_id`)
						LEFT JOIN (
						SELECT 
							empl.`emp_id`, 
							SUM(CASE WHEN emp.`holiday_id` = '4' THEN 1 ELSE 0 END) AS total_saturday,
							SUM(CASE WHEN emp.`holiday_id` = '2' THEN 1 ELSE 0 END) AS total_specialdays
						FROM 
							`empattendances_locations` empl 
						LEFT JOIN 
							`empattendances` emp ON empl.`empattendances_id` = emp.`id` 
						LEFT JOIN 
							`customerbranches` cb ON empl.`customerbranch_id` = cb.`id` 
						WHERE 
							empl.`attendance_date` BETWEEN '$firstDay' AND '$lastDay'
							AND cb.`subregion_id` = '$selectedsubregion' 
							AND emp.`status` = '1'
						GROUP BY 
							empl.`emp_id`
						) AS atte ON atte.emp_id = empl.employee_id
						WHERE 
						`empl`.`attenance_year` = '$seletedyear'
						AND `empl`.`attenance_month` = '$selectmonth'
						AND `sr`.`id` = '$selectedsubregion'
						AND `empl`.`status` = '1'
						GROUP BY 
						`empl`.`employee_id`) AS `u`";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery)
);
