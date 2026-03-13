<?php

session_start();
include 'config/db.php';

/* SHOW ERRORS (FOR DEBUGGING) */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* LOGIN CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$conn->begin_transaction();

try {

$staff_id = $_SESSION['id'];

/* =========================
   CLIENT INFORMATION
========================= */

$c_last = $_POST['c_last'] ?? '';
$c_first = $_POST['c_first'] ?? '';
$c_middle = $_POST['c_middle'] ?? '';
$c_ext = $_POST['c_ext'] ?? '';
$c_street = $_POST['c_street'] ?? '';
$c_barangay = $_POST['c_barangay'] ?? '';
$c_city = $_POST['c_city'] ?? '';
$c_province = $_POST['c_province'] ?? '';
$c_region = $_POST['c_region'] ?? '';
$c_mobile = $_POST['c_mobile'] ?? '';
$c_birthdate = $_POST['c_birthdate'] ?? null;
$c_age = $_POST['c_age'] ?? null;
$c_sex = $_POST['c_sex'] ?? '';
$c_civil = $_POST['c_civil'] ?? '';
$c_occupation = $_POST['c_occupation'] ?? '';
$c_income = $_POST['c_income'] ?? 0;
$c_relationship = $_POST['c_relationship'] ?? '';

$client_id = NULL;

if($c_last != "" || $c_first != ""){

$stmt = $conn->prepare("
INSERT INTO clients
(last_name,first_name,middle_name,ext,
street_address,barangay,city,province,region,
mobile_number,birthdate,age,sex,civil_status,
occupation,monthly_income,relationship_to_beneficiary)

VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"sssssssssssisssds",
$c_last,$c_first,$c_middle,$c_ext,
$c_street,$c_barangay,$c_city,$c_province,$c_region,
$c_mobile,$c_birthdate,$c_age,$c_sex,$c_civil,
$c_occupation,$c_income,$c_relationship
);

$stmt->execute();
$client_id = $conn->insert_id;

}

/* =========================
   BENEFICIARY INFORMATION
========================= */

$b_last = $_POST['b_last'];
$b_first = $_POST['b_first'];
$b_middle = $_POST['b_middle'] ?? '';
$b_ext = $_POST['b_ext'] ?? '';
$b_street = $_POST['b_street'] ?? '';
$b_barangay = $_POST['b_barangay'] ?? '';
$b_city = $_POST['b_city'] ?? '';
$b_province = $_POST['b_province'] ?? '';
$b_region = $_POST['b_region'] ?? '';
$b_mobile = $_POST['b_mobile'] ?? '';
$b_birthdate = $_POST['b_birthdate'] ?? null;
$b_age = $_POST['b_age'] ?? null;
$b_sex = $_POST['b_sex'] ?? '';
$b_civil = $_POST['b_civil'] ?? '';
$b_occupation = $_POST['b_occupation'] ?? '';
$b_income = $_POST['b_income'] ?? 0;

$stmt = $conn->prepare("
INSERT INTO beneficiaries
(client_id,last_name,first_name,middle_name,ext,
street_address,barangay,city,province,region,
mobile_number,birthdate,age,sex,civil_status,
occupation,monthly_income)

VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"issssssssssissssd",
$client_id,
$b_last,$b_first,$b_middle,$b_ext,
$b_street,$b_barangay,$b_city,$b_province,$b_region,
$b_mobile,$b_birthdate,$b_age,$b_sex,$b_civil,
$b_occupation,$b_income
);

$stmt->execute();
$beneficiary_id = $conn->insert_id;

/* =========================
   SECTORS
========================= */

if(!empty($_POST['sector'])){

foreach($_POST['sector'] as $sector){

$stmt = $conn->prepare("
INSERT INTO beneficiary_sectors
(beneficiary_id,sector_name)
VALUES (?,?)
");

$stmt->bind_param("is",$beneficiary_id,$sector);
$stmt->execute();

}

}

/* =========================
   SUBCATEGORIES
========================= */

if(!empty($_POST['subcategory'])){

foreach($_POST['subcategory'] as $sub){

$stmt = $conn->prepare("
INSERT INTO beneficiary_subcategories
(beneficiary_id,subcategory_name)
VALUES (?,?)
");

$stmt->bind_param("is",$beneficiary_id,$sub);
$stmt->execute();

}

}

/* =========================
   FAMILY MEMBERS
========================= */

if(!empty($_POST['fam_name'])){

for($i=0;$i<count($_POST['fam_name']);$i++){

$name = $_POST['fam_name'][$i];
$relation = $_POST['fam_relation'][$i];
$age = $_POST['fam_age'][$i];
$occupation = $_POST['fam_occupation'][$i];
$income = $_POST['fam_income'][$i];

if($name != ""){

$stmt = $conn->prepare("
INSERT INTO family_composition
(beneficiary_id,full_name,relationship_to_beneficiary,age,occupation,monthly_income)
VALUES (?,?,?,?,?,?)
");

$stmt->bind_param(
"isissd",
$beneficiary_id,$name,$relation,$age,$occupation,$income
);

$stmt->execute();

}

}

}

/* =========================
   INTAKE RECORD
========================= */

$aics = isset($_POST['aics']) ? 1 : 0;
$akap = isset($_POST['akap']) ? 1 : 0;

$others_program = $_POST['others_program'] ?? '';
$visit_type = $_POST['visit_type'] ?? '';
$client_source = $_POST['client_source'] ?? '';
$intake_date = $_POST['intake_date'] ?? null;
$purpose = $_POST['purpose'] ?? '';
$amount = $_POST['amount'] ?? 0;

$stmt = $conn->prepare("
INSERT INTO general_intake
(beneficiary_id,aics,akap,others_program,
visit_type,client_source,intake_date,
purpose_of_assistance,amount_needed)

VALUES (?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"iiisssssd",
$beneficiary_id,$aics,$akap,$others_program,
$visit_type,$client_source,$intake_date,
$purpose,$amount
);

$stmt->execute();

/* =========================
   SAVE SUCCESS
========================= */

$conn->commit();

header("Location: beneficiary.php?success=1");
exit();

} catch (Exception $e) {

$conn->rollback();
echo "Database Error: ".$e->getMessage();

}

}

?>