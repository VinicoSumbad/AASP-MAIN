<?php
session_start();
include __DIR__ . '/config/db.php';

/* RBAC: Only MSWDO can access this page */
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'MSWDO') {
    echo "<tr><td colspan='8' class='text-center'>Access Denied</td></tr>";
    exit();
}

/* FILTERS */

$search = $_GET['search'] ?? '';
$barangay = $_GET['barangay'] ?? '';
$page = max(1,(int)($_GET['page'] ?? 1));

$limit = 8;
$offset = ($page-1)*$limit;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Beneficiary</title>

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<link rel="stylesheet" href="css/style.css">

<style>

.step{display:none;}
.step.active{display:block;}

.step-buttons{margin-top:20px;}

.step-indicator{
font-weight:bold;
margin-bottom:10px;
}

/* FIX CHECKBOX SIZE */

.form-check{
display:flex;
align-items:center;
gap:6px;
margin-bottom:6px;
}

input[type="checkbox"].form-check-input{
width:16px !important;
height:16px !important;
padding:0 !important;
margin-top:0 !important;
}

.form-check-label{
margin-bottom:0;
cursor:pointer;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="content">

<?php include 'includes/topbar.php'; ?>

<div class="container-fluid mt-4">

<!-- HEADER WITH BACK BUTTON -->
<div class="d-flex justify-content-between align-items-center mb-4">

<h4 class="mb-0">Add Beneficiary Intake</h4>

<a href="beneficiary.php" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i> Back
</a>

</div>

<div class="card shadow p-4">

<div class="step-indicator">
Step <span id="stepNumber">1</span> of 5
</div>

<form method="POST" action="save_beneficiary.php">

<!-- STEP 1 CLIENT -->
<div class="step active">

<h5>Client Information (Optional)</h5>

<div class="form-check mb-3">
<input class="form-check-input" type="checkbox" id="samePerson">
<label class="form-check-label" for="samePerson">
Client is also the Beneficiary
</label>
</div>

<div class="row">

<div class="col-md-3 mb-3">
<label>Last Name</label>
<input type="text" name="c_last" id="c_last" class="form-control">
</div>

<div class="col-md-3 mb-3">
<label>First Name</label>
<input type="text" name="c_first" id="c_first" class="form-control">
</div>

<div class="col-md-3 mb-3">
<label>Middle Name</label>
<input type="text" name="c_middle" id="c_middle" class="form-control">
</div>

<div class="col-md-3 mb-3">
<label>Ext</label>
<input type="text" name="c_ext" id="c_ext" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Street</label>
<input type="text" name="c_street" id="c_street" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Barangay</label>
<input type="text" name="c_barangay" id="c_barangay" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>City</label>
<input type="text" name="c_city" id="c_city" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Province</label>
<input type="text" name="c_province" id="c_province" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Region</label>
<input type="text" name="c_region" id="c_region" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Mobile</label>
<input type="text" name="c_mobile" id="c_mobile" class="form-control" maxlength="11">
</div>

<div class="col-md-4 mb-3">
<label>Birthdate</label>
<input type="date" name="c_birthdate" id="c_birthdate" class="form-control">
</div>

<div class="col-md-2 mb-3">
<label>Age</label>
<input type="number" name="c_age" id="c_age" class="form-control">
</div>

<div class="col-md-3 mb-3">
<label>Sex</label>
<select name="c_sex" id="c_sex" class="form-control">
<option>Male</option>
<option>Female</option>
</select>
</div>

<div class="col-md-3 mb-3">
<label>Civil Status</label>
<input type="text" name="c_civil" id="c_civil" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Occupation</label>
<input type="text" name="c_occupation" id="c_occupation" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Monthly Income</label>
<input type="number" name="c_income" id="c_income" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Relationship to Beneficiary</label>
<input type="text" name="c_relationship" class="form-control">
</div>

</div>
</div>

<!-- STEP 2 BENEFICIARY -->
<div class="step">
<h5>Beneficiary Information</h5>

<div class="row">

<div class="col-md-3 mb-3">
<label>Last Name</label>
<input type="text" name="b_last" id="b_last" class="form-control" required>
</div>

<div class="col-md-3 mb-3">
<label>First Name</label>
<input type="text" name="b_first" id="b_first" class="form-control" required>
</div>

<div class="col-md-3 mb-3">
<label>Middle Name</label>
<input type="text" name="b_middle" id="b_middle" class="form-control">
</div>

<div class="col-md-3 mb-3">
<label>Ext</label>
<input type="text" name="b_ext" id="b_ext" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Street</label>
<input type="text" name="b_street" id="b_street" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Barangay</label>
<input type="text" name="b_barangay" id="b_barangay" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>City</label>
<input type="text" name="b_city" id="b_city" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Province</label>
<input type="text" name="b_province" id="b_province" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Region</label>
<input type="text" name="b_region" id="b_region" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Mobile</label>
<input type="text" name="b_mobile" id="b_mobile" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Birthdate</label>
<input type="date" name="b_birthdate" id="b_birthdate" class="form-control">
</div>

<div class="col-md-2 mb-3">
<label>Age</label>
<input type="number" name="b_age" id="b_age" class="form-control">
</div>

<div class="col-md-3 mb-3">
<label>Sex</label>
<select name="b_sex" id="b_sex" class="form-control">
<option>Male</option>
<option>Female</option>
</select>
</div>

<div class="col-md-3 mb-3">
<label>Civil Status</label>
<input type="text" name="b_civil" id="b_civil" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Occupation</label>
<input type="text" name="b_occupation" id="b_occupation" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Monthly Income</label>
<input type="number" name="b_income" id="b_income" class="form-control">
</div>

</div>
</div>

<!-- STEP 3 FAMILY -->
<div class="step">

<h5>Family Composition</h5>

<table class="table table-bordered">

<thead>
<tr>
<th>Name</th>
<th>Relationship</th>
<th>Age</th>
<th>Occupation</th>
<th>Income</th>
<th></th>
</tr>
</thead>

<tbody id="family_table"></tbody>

</table>

<button type="button" class="btn btn-info" onclick="addFamily()">Add Member</button>

</div>

<!-- STEP 4 GENERAL INTAKE -->
<div class="step">

<h5>General Intake</h5>

<div class="form-check">
<input class="form-check-input" type="checkbox" name="aics">
<label class="form-check-label">AICS</label>
</div>

<div class="form-check">
<input class="form-check-input" type="checkbox" name="akap">
<label class="form-check-label">AKAP</label>
</div>

<input type="text" name="others_program" class="form-control mt-2" placeholder="Other Program">

<select name="visit_type" class="form-control mt-2">
<option>New</option>
<option>Returning</option>
</select>

<select name="client_source" class="form-control mt-2">
<option>Walk-in</option>
<option>Referral</option>
</select>

<input type="date" name="intake_date" class="form-control mt-2">

<textarea name="purpose" class="form-control mt-2" placeholder="Purpose of Assistance"></textarea>

<input type="number" name="amount" class="form-control mt-2" placeholder="Amount Needed">

</div>

<!-- STEP 5 CLIENT SECTOR -->
<div class="step">

<h5>Client Sector</h5>

<h6>Target Sector</h6>

<div class="form-check"><input class="form-check-input" type="checkbox" name="sector[]" value="FHONA"><label class="form-check-label">FHONA</label></div>
<div class="form-check"><input class="form-check-input" type="checkbox" name="sector[]" value="WEDC"><label class="form-check-label">WEDC</label></div>
<div class="form-check"><input class="form-check-input" type="checkbox" name="sector[]" value="PWD"><label class="form-check-label">PWD</label></div>
<div class="form-check"><input class="form-check-input" type="checkbox" name="sector[]" value="CNSP"><label class="form-check-label">CNSP</label></div>
<div class="form-check"><input class="form-check-input" type="checkbox" name="sector[]" value="SC"><label class="form-check-label">Senior Citizen</label></div>
<div class="form-check"><input class="form-check-input" type="checkbox" name="sector[]" value="YNSP"><label class="form-check-label">YNSP</label></div>
<div class="form-check"><input class="form-check-input" type="checkbox" name="sector[]" value="PLHIV"><label class="form-check-label">PLHIV</label></div>

<hr>

<h6>Sub Category</h6>

<div class="form-check">
<input class="form-check-input" type="checkbox" name="subcategory[]" value="Solo Parent">
<label class="form-check-label">Solo Parent</label>
</div>

<div class="form-check">
<input class="form-check-input" type="checkbox" id="indigenousCheck">
<label class="form-check-label">Indigenous People</label>
</div>

<input type="text" name="indigenous_group" id="indigenousInput"
class="form-control mt-2"
placeholder="Specify Tribe"
disabled>

<div class="form-check mt-2">
<input class="form-check-input" type="checkbox" name="subcategory[]" value="Street Dwellers">
<label class="form-check-label">Street Dwellers</label>
</div>

<div class="form-check">
<input class="form-check-input" type="checkbox" name="subcategory[]" value="4Ps Beneficiary">
<label class="form-check-label">4Ps Beneficiary</label>
</div>

<input type="text" name="other_sector" class="form-control mt-2" placeholder="Other Sector">

</div>

<div class="step-buttons">

<button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>

<button type="button" class="btn btn-primary" id="nextBtn" onclick="nextStep()">Next</button>

<button type="submit" class="btn btn-success" id="submitBtn" style="display:none;">
Save Beneficiary
</button>

</div>

</form>

</div>
</div>
</div>

<script>

let currentStep=0;
const steps=document.querySelectorAll(".step");

function showStep(index){

steps.forEach((step,i)=>{
step.classList.remove("active");
if(i===index) step.classList.add("active");
});

document.getElementById("stepNumber").innerText=index+1;

let isLast=index===steps.length-1;

document.getElementById("submitBtn").style.display =
isLast?"inline-block":"none";

document.getElementById("nextBtn").style.display =
isLast?"none":"inline-block";

}

function nextStep(){
if(currentStep<steps.length-1){
currentStep++;
showStep(currentStep);
}
}

function prevStep(){
if(currentStep>0){
currentStep--;
showStep(currentStep);
}
}

function addFamily(){

let row=`<tr>

<td><input name="fam_name[]" class="form-control"></td>
<td><input name="fam_relation[]" class="form-control"></td>
<td><input name="fam_age[]" class="form-control"></td>
<td><input name="fam_occupation[]" class="form-control"></td>
<td><input name="fam_income[]" class="form-control"></td>

<td>
<button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()">
<i class="bi bi-trash"></i>
</button>
</td>

</tr>`;

document.getElementById("family_table").insertAdjacentHTML("beforeend",row);

}

function calculateAge(birthInput,ageInput){

let birthdate=new Date(birthInput.value);
let today=new Date();

let age=today.getFullYear()-birthdate.getFullYear();
let m=today.getMonth()-birthdate.getMonth();

if(m<0 || (m===0 && today.getDate()<birthdate.getDate())){
age--;
}

if(age<0) age=0;

ageInput.value=age;

}

document.getElementById("c_birthdate").addEventListener("change",function(){
calculateAge(this,document.getElementById("c_age"));
});

document.getElementById("b_birthdate").addEventListener("change",function(){
calculateAge(this,document.getElementById("b_age"));
});

document.getElementById("indigenousCheck").addEventListener("change",function(){
document.getElementById("indigenousInput").disabled=!this.checked;
});

</script>

</body>
</html>
