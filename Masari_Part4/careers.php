<?php
require 'layout.php';
require 'career_class.php';
pageTop('Careers & Skills');
try {
 $db = connectDB();
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $field = trim($_POST['careerField'] ?? ''); $title = trim($_POST['careerName'] ?? '');
    $skills = trim($_POST['careerSkills'] ?? ''); $course = trim($_POST['careerCourse'] ?? '');
    if (!$field || !$title || !$skills || !$course || strlen($title)>90) throw new Exception('Complete all the career fields.');
    runQuery($db, 'INSERT INTO careers (field,title,skills,course) VALUES (?,?,?,?)', [$field,$title,$skills,$course], 'ssss');
    echo '<div class="alert alert-success">Career added successfully.</div>';
 }
 $search = trim($_GET['search'] ?? '');
 $like = '%'.$search.'%';
 $stmt = runQuery($db, 'SELECT id,field,title,skills,course FROM careers WHERE field LIKE ? OR title LIKE ? OR skills LIKE ? OR course LIKE ? ORDER BY id', [$like,$like,$like,$like], 'ssss');
 $result = $stmt->get_result(); $careers = [];
 while ($row=$result->fetch_assoc()) $careers[] = new Career($row['id'],$row['field'],$row['title'],$row['skills'],$row['course']);
 echo '<p>Explore careers and their skills.</p>';
 echo '<form method="get" class="card card-body mb-4"><label class="form-label" for="search">Search by career, field, skill or course</label><div class="row g-2"><div class="col-md-9"><input id="search" name="search" class="form-control" value="'.safe($search).'" placeholder="e.g. Excel"></div><div class="col-md-3"><button class="btn btn-dark w-100">Search</button></div></div></form>';
 displayCareers($careers);
 echo '<p class="text-secondary">Showing '.count($careers).' careers.</p>';
} catch (Throwable $e) { showError($e->getMessage()); }
?>
<section class="card card-body mt-4"><h2 class="h5">Add a career</h2><form method="post" action="careers.php"><div class="row g-3">
<?php foreach (['careerField'=>'Field','careerName'=>'Career name','careerSkills'=>'Useful skills','careerCourse'=>'Short course'] as $id=>$label): ?>
<div class="col-md-6"><label class="form-label" for="<?= $id ?>"><?= $label ?></label><input class="form-control" id="<?= $id ?>" name="<?= $id ?>" required maxlength="120"></div>
<?php endforeach; ?></div><button class="btn btn-dark mt-3">Add career</button></form></section>
<section class="card card-body mt-4"><h2 class="h5">Skills employers may ask for</h2>
<ul class="mb-0"><li>Communication and teamwork</li><li>Problem solving</li><li>Computer and data skills</li><li>Time management</li></ul></section>
<?php pageBottom(); ?>