<?php
require 'layout.php'; pageTop('Majors Explorer');
try {
 $db=connectDB();
 if ($_SERVER['REQUEST_METHOD']==='POST') {
   $name=trim($_POST['newMajorName']??'');$field=trim($_POST['newMajorField']??'');$desc=trim($_POST['newMajorDescription']??'');
   if (strlen($name)<2 || !$field || strlen($desc)<5) throw new Exception('Enter a name, field, and description.');
   runQuery($db,'INSERT INTO majors(name,field,description) VALUES(?,?,?)',[$name,$field,$desc],'sss');
   echo '<div class="alert alert-success">Major added successfully.</div>';
 }
 $field=trim($_GET['field']??'');$major=trim($_GET['major']??'');
 $st=runQuery($db,'SELECT id,name,field,description FROM majors WHERE (?="" OR field=?) AND (?="" OR name=?) ORDER BY name',[$field,$field,$major,$major],'ssss');
 $rows=$st->get_result()->fetch_all(MYSQLI_ASSOC);
 $all=$db->query('SELECT name,field FROM majors ORDER BY name')->fetch_all(MYSQLI_ASSOC);
 echo '<p>Find a major by field or name.</p><form class="card card-body mb-4" method="get"><div class="row g-3"><div class="col-md-5"><label class="form-label" for="field">Field</label><select class="form-select" id="field" name="field"><option value="">All fields</option>';
 foreach(['Technology','Science','Business','Engineering','Health','Education'] as $f) echo '<option value="'.safe($f).'"'.($field===$f?' selected':'').'>'.safe($f).'</option>';
 echo '</select></div><div class="col-md-5"><label class="form-label" for="major">Major</label><select class="form-select" id="major" name="major"><option value="">All majors</option>';
 foreach($all as $r) echo '<option data-field="'.safe($r['field']).'" value="'.safe($r['name']).'"'.($major===$r['name']?' selected':'').'>'.safe($r['name']).'</option>';
 echo '</select></div><div class="col-md-2 d-flex align-items-end"><button class="btn btn-dark w-100">Search</button></div></div></form>';
 echo '<div class="row g-3">';
 foreach($rows as $r) echo '<div class="col-md-6"><div class="card h-100"><div class="card-body"><h2 class="h5">'.safe($r['name']).'</h2><p class="text-secondary">'.safe($r['field']).'</p><p>'.safe($r['description']).'</p></div></div></div>';
 if (!$rows) echo '<p class="alert alert-info">No matching majors.</p>';
 echo '</div>';
} catch(Throwable $e){showError($e->getMessage());}
?>
<section class="card card-body mt-4"><h2 class="h5">Add a major</h2><form action="majors.php" method="post"><div class="mb-3"><label class="form-label" for="newMajorName">Name</label><input class="form-control" id="newMajorName" name="newMajorName" required minlength="2"></div><div class="mb-3"><label class="form-label" for="newMajorField">Field</label><select class="form-select" id="newMajorField" name="newMajorField" required><option value="">Choose...</option><?php foreach(['Technology','Science','Business','Engineering','Health','Education'] as $field): ?><option><?= $field ?></option><?php endforeach; ?></select></div><div class="mb-3"><label class="form-label" for="newMajorDescription">Description</label><textarea class="form-control" id="newMajorDescription" name="newMajorDescription" required minlength="5"></textarea></div><button class="btn btn-dark">Add major</button></form></section>
<script>/* Filter the second dropdown when a field is chosen. The search itself runs in PHP. */
var fieldSelect=document.getElementById('field');
fieldSelect.addEventListener('change',function(){var selected=fieldSelect.value; var major=document.getElementById('major');major.value='';for(var i=1;i<major.options.length;i++){var opt=major.options[i];opt.hidden=selected!==''&&opt.getAttribute('data-field')!==selected;}});
</script>
<?php pageBottom(); ?>