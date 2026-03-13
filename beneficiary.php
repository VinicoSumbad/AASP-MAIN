<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'MSWDO') {
    echo "<tr><td colspan='8' class='text-center'>Access Denied</td></tr>";
    exit();
}


/* FETCH BARANGAYS */
$barangays = [];
$bQuery = "SELECT DISTINCT barangay FROM beneficiaries ORDER BY barangay ASC";
$bResult = mysqli_query($conn, $bQuery);

while($bRow = mysqli_fetch_assoc($bResult)){
    $barangays[] = $bRow['barangay'];
}

/* FETCH SECTORS */
$sectors = [];
$sQuery = "SELECT DISTINCT sector_name FROM beneficiary_sectors ORDER BY sector_name ASC";
$sResult = mysqli_query($conn, $sQuery);

while($sRow = mysqli_fetch_assoc($sResult)){
    $sectors[] = $sRow['sector_name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Beneficiaries - MSWDO</title>

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<link rel="stylesheet" href="css/style.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>

<div class="content">

<?php include 'includes/topbar.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="container-fluid mt-3">

<div class="d-flex justify-content-between align-items-center mb-2">

<h4>Beneficiary List</h4>

<div class="d-flex gap-2">

<a href="add_beneficiary.php" class="btn btn-primary btn-sm">
<i class="bi bi-person-plus"></i> Add Beneficiary
</a>

<button id="btnPrint" class="btn btn-secondary btn-sm">
<i class="bi bi-printer"></i> Print List
</button>

</div>
</div>


<div class="card shadow p-3">

<!-- FILTERS -->
<div class="row g-2 mb-3">

<div class="col-md-3">
<input type="text" id="search" placeholder="Search name or barangay..." class="form-control">
</div>

<div class="col-md-2">
<select id="barangay" class="form-control">
<option value="">All Barangays</option>
<?php foreach($barangays as $bName): ?>
<option value="<?= htmlspecialchars($bName) ?>">
<?= htmlspecialchars($bName) ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-2">
<select id="sector" class="form-control">
<option value="">All Sectors</option>
<?php foreach($sectors as $sector): ?>
<option value="<?= htmlspecialchars($sector) ?>">
<?= htmlspecialchars($sector) ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-2">
<select id="income" class="form-control">
<option value="">Income Category</option>
<option value="No Regular Income">No Regular Income</option>
<option value="Below Minimum Wage">Below Minimum Wage</option>
<option value="Minimum Wage Earner">Minimum Wage Earner</option>
</select>
</div>

<div class="col-md-1">
<select id="fourps" class="form-control">
<option value="">4Ps</option>
<option value="1">Yes</option>
<option value="0">No</option>
</select>
</div>

<div class="col-md-1">
<select id="philhealth" class="form-control">
<option value="">PhilHealth</option>
<option value="1">Yes</option>
<option value="0">No</option>
</select>
</div>

<div class="col-md-1">
<select id="sortBy" class="form-control">
<option value="">Sort</option>
<option value="az">A-Z</option>
<option value="za">Z-A</option>
<option value="highest_income">Highest Income</option>
<option value="lowest_income">Lowest Income</option>
</select>
</div>

</div>

<!-- TABLE -->
<div id="beneficiaryTable"></div>

</div>

</div>
</div>


<script>

/* LOAD BENEFICIARIES */
function loadBeneficiaries(search='',barangay='',sector='',income='',fourps='',philhealth='',sort='',page=1){

$.ajax({

url:'beneficiary_table.php',
type:'GET',

data:{
search,
barangay,
sector,
income,
fourps,
philhealth,
sort,
page
},

success:function(data){

$('#beneficiaryTable').html(data);

/* FIXED REDIRECT */
$('.beneficiary-row').click(function(){

window.location =
'view_beneficiary_info.php?id=' + $(this).data('id');

});

}

});

}


/* INITIAL LOAD */
loadBeneficiaries();


/* FILTER EVENTS */

$('#search,#barangay,#sector,#income,#fourps,#philhealth,#sortBy')
.on('input change',function(){

loadBeneficiaries(

$('#search').val(),
$('#barangay').val(),
$('#sector').val(),
$('#income').val(),
$('#fourps').val(),
$('#philhealth').val(),
$('#sortBy').val(),
1

);

});


/* PAGINATION */

$(document).on('click','.pagination a',function(e){

e.preventDefault();

loadBeneficiaries(

$('#search').val(),
$('#barangay').val(),
$('#sector').val(),
$('#income').val(),
$('#fourps').val(),
$('#philhealth').val(),
$('#sortBy').val(),
$(this).data('page')

);

});


/* PRINT */

$('#btnPrint').on('click',function(){

const search = $('#search').val();
const barangay = $('#barangay').val();
const sector = $('#sector').val();
const income = $('#income').val();
const fourps = $('#fourps').val();
const philhealth = $('#philhealth').val();
const sort = $('#sortBy').val();

const url =
`print_beneficiaries.php?search=${encodeURIComponent(search)}
&barangay=${encodeURIComponent(barangay)}
&sector=${encodeURIComponent(sector)}
&income=${encodeURIComponent(income)}
&fourps=${encodeURIComponent(fourps)}
&philhealth=${encodeURIComponent(philhealth)}
&sort=${encodeURIComponent(sort)}`;

window.open(url,'_blank');

});

</script>

</body>
</html>
