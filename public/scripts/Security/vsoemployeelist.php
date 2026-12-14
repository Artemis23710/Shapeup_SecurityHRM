<?php

// DB table to use
$table = 'employees';

// Table's primary key
$primaryKey = 'id';

// Array of database columns which should be read and sent back to DataTables.
// The `db` parameter represents the column name in the database, while the `dt`
// parameter represents the DataTables column identifier. In this case simple
// indexes
$columns = array(
	array( 'db' => '`u`.`empid`', 'dt' => 'empid', 'field' => 'empid'),
	array( 'db' => '`u`.`serviceno`', 'dt' => 'serviceno', 'field' => 'serviceno'),
	array( 'db' => '`u`.`empfullname`', 'dt' => 'empfullname', 'field' => 'empfullname' ),
	array( 'db' => '`u`.`empnic`', 'dt' => 'empnic', 'field' => 'empnic' ),
	array( 'db' => '`u`.`empage`', 'dt' => 'empage', 'field' => 'empage' ),
	array( 'db' => '`u`.`mobileno`', 'dt' => 'mobileno', 'field' => 'mobileno')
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



if(!empty($_POST['subregion'] && $_POST['today'])){
    $subregion = $_POST['subregion'];
    $today = $_POST['today'];

    $joinQuery = "FROM (SELECT
    subquery.mainid AS empid,
    subquery.service_no AS serviceno,
    subquery.subregion_id AS subregion,
    subquery.emp_fullname AS empfullname,
    subquery.emp_national_id AS empnic,
    subquery.subregion_id_to,
    subquery.emp_birthday AS birthday,
    subquery.emp_mobile AS mobileno,
    age.empage 
FROM (
    SELECT e.*, e.id AS mainid, et.emp_id AS employeeid, et.from_date AS fromdate, et.to_date AS todate, te.subregion_id_to, te.approve_status AS approvaltransfer
    , et.status AS deletestatus , te.status AS maindelete
    FROM employees e
    LEFT JOIN employeetransfer_details et ON e.id = et.emp_id
    LEFT JOIN employeetransfers te ON et.transfer_id = te.id
) AS subquery

LEFT JOIN (
    SELECT TIMESTAMPDIFF(YEAR, `emp_birthday`, CURDATE()) AS empage, emp_birthday
    FROM employees
) AS age ON subquery.emp_birthday = age.emp_birthday

WHERE subquery.subregion_id = '$subregion' OR subquery.subregion_id_to = '$subregion'
  AND subquery.fromdate <= '$today' AND subquery.todate >= '$today'
  AND subquery.approvaltransfer = '1' AND subquery.emp_category = '2' 
  AND subquery.deleted = '0' AND subquery.deletestatus = '1' AND subquery.maindelete = '1' GROUP BY emp_id ) AS u ";
}




 
echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery)
);
