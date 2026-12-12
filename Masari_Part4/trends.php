<?php
require 'layout.php'; pageTop('Employment Trends');
try {
 $db=connectDB();
 if ($_SERVER['REQUEST_METHOD']==='POST') {
   $major=trim($_POST['employmentMajor']??'');
   $a=filter_var($_POST['employment2022']??null,FILTER_VALIDATE_INT);
   $b=filter_var($_POST['employment2023']??null,FILTER_VALIDATE_INT);
   $c=filter_var($_POST['employment2024']??null,FILTER_VALIDATE_INT);
   if (!$major || $a===false||$b===false||$c===false||min($a,$b,$c)<0) throw new Exception('Enter the major and three nonnegative whole numbers.');
   runQuery($db,'INSERT INTO employment(major,year2022,year2023,year2024) VALUES(?,?,?,?)',[$major,$a,$b,$c],'siii');
   echo '<div class="alert alert-success">Employment data added successfully.</div>';
 }
 $search=trim($_GET['search']??'');$like='%'.$search.'%';
 $st=runQuery($db,'SELECT * FROM employment WHERE major LIKE ? ORDER BY major',[$like],'s');$rows=$st->get_result()->fetch_all(MYSQLI_ASSOC);
 echo '<div class="alert alert-warning">Sample data for practice, not official employment statistics.</div>';
 echo '<form class="card card-body mb-4" method="get"><label class="form-label" for="search">Search by major</label><div class="row g-2"><div class="col-md-9"><input class="form-control" name="search" id="search" value="'.safe($search).'" placeholder="e.g. Nursing"></div><div class="col-md-3"><button class="btn btn-dark w-100">Search</button></div></div></form>';
 echo '<div class="table-responsive"><table class="table table-bordered table-striped"><thead class="table-dark"><tr><th>Major</th><th>2022</th><th>2023</th><th>2024</th><th>Change 2023–2024</th></tr></thead><tbody>';
 foreach($rows as $r) echo '<tr><td>'.safe($r['major']).'</td><td>'.safe($r['year2022']).'</td><td>'.safe($r['year2023']).'</td><td>'.safe($r['year2024']).'</td><td>'.safe($r['year2024']-$r['year2023']).'</td></tr>';
 if (!$rows) echo '<tr><td colspan="5">No results.</td></tr>';
 echo '</tbody></table></div>';
 // Bootstrap progress bars show a simple visual comparison, without any custom CSS.
 echo '<section class="card card-body my-3"><h2 class="h5">Employment comparison (2024)</h2>';
 foreach($rows as $r){$width=min(100,round($r['year2024']/5));echo '<div class="mb-2"><strong>'.safe($r['major']).'</strong> ('.safe($r['year2024']).')<div><progress class="w-100" value="'.(int)$r['year2024'].'" max="500">'.safe($r['year2024']).'</progress></div></div>';}
 echo '<p class="small text-secondary"></p></section>';
} catch(Throwable $e){showError($e->getMessage());}
?>
<section class="card card-body mt-4"><h2 class="h5">Add employment data</h2><form method="post" action="trends.php"><div class="row g-2"><div class="col-md-6"><label class="form-label" for="employmentMajor">Major</label><input class="form-control" name="employmentMajor" id="employmentMajor" required></div>
<?php foreach ([2022,2023,2024] as $year): ?><div class="col-md-2"><label class="form-label" for="year<?= $year ?>"><?= $year ?></label><input class="form-control" type="number" min="0" required name="employment<?= $year ?>" id="year<?= $year ?>"></div><?php endforeach; ?></div><button class="btn btn-dark mt-3">Add data</button></form></section>
<section class="card card-body mt-4"><h2 class="h5">Employment by sector (sample percentages)</h2>
<div class="table-responsive"><table class="table table-bordered table-striped"><thead class="table-dark"><tr><th>Type</th><th>Sector</th><th>Share</th></tr></thead><tbody>
<tr><td>Public</td><td>Government ministries</td><td>35%</td></tr>
<tr><td>Public</td><td>Education and health</td><td>20%</td></tr>
<tr><td>Private</td><td>Banking and business services</td><td>20%</td></tr>
<tr><td>Private</td><td>Oil, gas and energy</td><td>15%</td></tr>
<tr><td>Private</td><td>Technology and other</td><td>10%</td></tr>
</tbody></table></div></section>
<?php pageBottom(); ?>