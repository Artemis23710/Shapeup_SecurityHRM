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
	array( 'db' => '`u`.`total_special_ot_hours`', 'dt' => 'total_special_ot_hours', 'field' => 'total_special_ot_hours'),
	array( 'db' => '`u`.`total_shift_hours`', 'dt' => 'total_shift_hours', 'field' => 'total_shift_hours'),
	array( 'db' => '`u`.`OIC_total`', 'dt' => 'OIC_total', 'field' => 'OIC_total' ),
    array( 'db' => '`u`.`CSO_total`', 'dt' => 'CSO_total', 'field' => 'CSO_total' ),
    array( 'db' => '`u`.`ArmedGuard_total`', 'dt' => 'ArmedGuard_total', 'field' => 'ArmedGuard_total' ),
    array( 'db' => '`u`.`SSO_total`', 'dt' => 'SSO_total', 'field' => 'SSO_total' ),
    array( 'db' => '`u`.`JSO_total`', 'dt' => 'JSO_total', 'field' => 'JSO_total' ),
    array( 'db' => '`u`.`LSO_total`', 'dt' => 'LSO_total', 'field' => 'LSO_total' ),
	array( 'db' => '`u`.`OIC_special_ot_`', 'dt' => 'OIC_special_ot_', 'field' => 'OIC_special_ot_' ),
	array( 'db' => '`u`.`CSO_special_ot_`', 'dt' => 'CSO_special_ot_', 'field' => 'CSO_special_ot_' ),
	array( 'db' => '`u`.`ArmedGuard_special_ot_`', 'dt' => 'ArmedGuard_special_ot_', 'field' => 'ArmedGuard_special_ot_' ),
	array( 'db' => '`u`.`SSO_special_ot_`', 'dt' => 'SSO_special_ot_', 'field' => 'SSO_special_ot_' ),
	array( 'db' => '`u`.`JSO_special_ot_`', 'dt' => 'JSO_special_ot_', 'field' => 'JSO_special_ot_' ),
	array( 'db' => '`u`.`LSO_special_ot_`', 'dt' => 'LSO_special_ot_', 'field' => 'LSO_special_ot_' ),
	array( 'db' => '`u`.`clientrequestid`', 'dt' => 'clientrequestid', 'field' => 'clientrequestid' ),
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

$selectedbranch = $_POST['selectedbranch'];
$selectedmonth = $_POST['selectedmonth'];

list($seletedyear, $selectmonth) = explode('-', $selectedmonth);

$joinQuery = "FROM ( SELECT 
	SUM(CASE WHEN att.`jobtitle_id` = 26 AND  att.`shift_id` = 2  THEN 1 ELSE 0 END) AS `OIC_day`,
	SUM(CASE WHEN att.`jobtitle_id` = 26 AND att.`shift_id` = 3 THEN 1 ELSE 0 END) AS `OIC_night`,
	SUM(CASE WHEN att.`jobtitle_id` = 26 THEN 1 ELSE 0 END) AS `OIC_total`,
	SUM(CASE WHEN att.`jobtitle_id` = 27 AND  att.`shift_id` = 2  THEN 1 ELSE 0 END) AS `CSO_day`,
	SUM(CASE WHEN att.`jobtitle_id` = 27 AND att.`shift_id` = 3 THEN 1 ELSE 0 END) AS `CSO_night`,
	SUM(CASE WHEN att.`jobtitle_id` = 27 THEN 1 ELSE 0 END) AS `CSO_total`,
	SUM(CASE WHEN att.`jobtitle_id` = 28 AND  att.`shift_id` = 2  THEN 1 ELSE 0 END) AS `ArmedGuard_day`,
	SUM(CASE WHEN att.`jobtitle_id` = 28 AND att.`shift_id` = 3 THEN 1 ELSE 0 END) AS `ArmedGuard_night`,
	SUM(CASE WHEN att.`jobtitle_id` = 28 THEN 1 ELSE 0 END) AS `ArmedGuard_total`,
	SUM(CASE WHEN att.`jobtitle_id` = 29 AND  att.`shift_id` = 2  THEN 1 ELSE 0 END) AS `SSO_day`,
	SUM(CASE WHEN att.`jobtitle_id` = 29 AND att.`shift_id` = 3 THEN 1 ELSE 0 END) AS `SSO_night`,
	SUM(CASE WHEN att.`jobtitle_id` = 29 THEN 1 ELSE 0 END) AS `SSO_total`,
	SUM(CASE WHEN att.`jobtitle_id` = 30 AND  att.`shift_id` = 2  THEN 1 ELSE 0 END) AS `JSO_day`,
	SUM(CASE WHEN att.`jobtitle_id` = 30 AND att.`shift_id` = 3 THEN 1 ELSE 0 END) AS `JSO_night`,
	SUM(CASE WHEN att.`jobtitle_id` = 30 THEN 1 ELSE 0 END) AS `JSO_total`,
	SUM(CASE WHEN att.`jobtitle_id` = 31 AND  att.`shift_id` = 2  THEN 1 ELSE 0 END) AS `LSO_day`,
	SUM(CASE WHEN att.`jobtitle_id` = 31 AND att.`shift_id` = 3 THEN 1 ELSE 0 END) AS `LSO_night`,
	SUM(CASE WHEN att.`jobtitle_id` = 31 THEN 1 ELSE 0 END) AS `LSO_total`,
	SUM(CASE WHEN att.`jobtitle_id` = 26 THEN `special_ot_hours` ELSE 0 END) AS `OIC_special_ot_`,
    SUM(CASE WHEN att.`jobtitle_id` = 27 THEN `special_ot_hours` ELSE 0 END) AS `CSO_special_ot_`,
    SUM(CASE WHEN att.`jobtitle_id` = 28 THEN `special_ot_hours` ELSE 0 END) AS `ArmedGuard_special_ot_`,
    SUM(CASE WHEN att.`jobtitle_id` = 29 THEN `special_ot_hours` ELSE 0 END) AS `SSO_special_ot_`,
    SUM(CASE WHEN att.`jobtitle_id` = 30 THEN `special_ot_hours` ELSE 0 END) AS `JSO_special_ot_`,
    SUM(CASE WHEN att.`jobtitle_id` = 31 THEN `special_ot_hours` ELSE 0 END) AS `LSO_special_ot_`,
	emp.emp_etfno AS `epfno`,emp.service_no AS `serviceno`, emp.emp_name_with_initial AS `empname`, emp.`id` AS `empid`,
    COUNT(*) AS `total_work_days`,  SUM(empl.special_ot_hours) AS `total_special_ot_hours`,SUM(empl.shift_hours) AS `total_shift_hours`,att.request_id AS `clientrequestid`
	FROM `empattendances_locations` AS `empl`
	LEFT JOIN  `employees` AS `emp` ON (`emp`.`id` = `empl`.`emp_id`)
    LEFT JOIN  `customerbranches` AS `cb` ON (`cb`.`id` = `empl`.`customerbranch_id`)
    LEFT JOIN `subregions` AS `sr` ON (`sr`.`id` = `cb`.`subregion_id`)
	LEFT JOIN `empattendances` AS `att` ON (`att`.`id` = `empl`.`empattendances_id`)
    WHERE YEAR(`empl`.`attendance_date`) = '$seletedyear'
    AND MONTH(`empl`.`attendance_date`) = '$selectmonth'
    AND `empl`.`customerbranch_id` = '$selectedbranch'
	AND `att`.`status` = '1'
	GROUP BY `empl`.`emp_id`) AS `u`";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery)
);
