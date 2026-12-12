<?php
require 'layout.php'; pageTop('Edit Career');
try {
 $db=connectDB(); $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
 if (!$id) $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
 if (!$id) throw new Exception('Choose a career from the Careers page first.');
 if ($_SERVER['REQUEST_METHOD']==='POST') {
    $course=trim($_POST['course']??'');
    if ($course==='' || strlen($course)>120) throw new Exception('Enter a short course (up to 120 characters).');
    runQuery($db,'UPDATE careers SET course=? WHERE id=?',[$course,$id],'si');
    echo '<div class="alert alert-success">Short course updated.</div>';
 }
 $st=runQuery($db,'SELECT * FROM careers WHERE id=?',[$id],'i');
 $row=$st->get_result()->fetch_assoc();
 if (!$row) throw new Exception('Career not found.');
 echo '<p>Update the course for <strong>'.safe($row['title']).'</strong>.</p>';
 echo '<form method="post" class="card card-body"><input type="hidden" name="id" value="'.safe($id).'"><label class="form-label" for="course">Short course</label><input class="form-control mb-3" id="course" name="course" value="'.safe($row['course']).'" required maxlength="120"><button class="btn btn-dark">Save update</button></form>';
} catch(Throwable $e){showError($e->getMessage());}
echo '<p class="mt-3"><a href="careers.php">Back to Careers</a></p>'; pageBottom(); ?>