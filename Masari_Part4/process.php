<?php
// Check submitted forms
require 'layout.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); pageTop('Form Result');showError('Submit a form to view its result.');pageBottom();exit; }
$type = $_POST['form_type'] ?? '';
$allowed = ['register','login','feedback','advisor','contact','compare','calculator'];
pageTop('Form Result');
if (!in_array($type,$allowed,true)) {showError('Unknown form.');pageBottom();exit;}
$fields = [];
foreach ($_POST as $key=>$value) {
   if ($key === 'form_type' || stripos($key, 'password') !== false || $key === 'regConfirm') continue;
    if (is_array($value)) $value=implode(', ',array_map('strval',$value));
    $fields[$key]=trim((string)$value);
}
try {
    // Check the form values
    if ($type==='contact' && (strlen($fields['contactName']??'')<2 || !filter_var($fields['contactEmail']??'',FILTER_VALIDATE_EMAIL) || strlen($fields['contactMessage']??'')<3)) throw new Exception('Complete the contact name, valid email and message.');
    if ($type==='advisor' && (strlen($fields['advisorSubject']??'')<2 || strlen($fields['advisorQuestion']??'')<5)) throw new Exception('Enter an advisor subject and question.');
    if ($type==='feedback') {
       if (strlen($fields['feedbackName']??'')<3 || !filter_var($fields['feedbackEmail']??'', FILTER_VALIDATE_EMAIL) || strlen($fields['feedbackComment']??'')<15) throw new Exception('Feedback details are incomplete.');
    }
    if ($type==='register' || $type==='login') {
       if (!filter_var($_POST[$type==='login'?'loginEmail':'regEmail']??'',FILTER_VALIDATE_EMAIL)) throw new Exception('Enter a valid email address.');
       // Check demo login and registration
       if ($type==='register' && ($_POST['regPassword']??'')!==($_POST['regConfirm']??'')) throw new Exception('Passwords do not match.');
    }
    if ($type==='calculator') {
       $target=(float)($_POST['calcTarget']??0); $weekly=(float)($_POST['calcWeekly']??0);
       if ($target<=0||$target>1000||$weekly<=0||$weekly>80) throw new Exception('Enter valid target and weekly hours.');
       $total=$target*(($_POST['calcLevel']??'')==='some'?0.8:1)*(isset($_POST['calcPractice'])?1.2:1);
       $fields['Estimated weeks']=(string)ceil($total/$weekly);
    }
    if ($type==='compare') {
       if (empty($fields['majorA']) || empty($fields['majorB']) || $fields['majorA']===$fields['majorB']) throw new Exception('Choose two different majors.');
    }
    echo '<div class="alert alert-success">Form submitted successfully.</div>';
    echo '<div class="table-responsive"><table class="table table-striped table-bordered"><thead class="table-dark"><tr><th>Field</th><th>Value</th></tr></thead><tbody>';
    foreach ($fields as $key=>$value) echo '<tr><td>'.safe($key).'</td><td>'.safe($value).'</td></tr>';
    echo '</tbody></table></div>';
    // Show majors from database
    $db=connectDB();
    if ($type==='compare') {
        $st=runQuery($db,'SELECT name,field,description FROM majors WHERE name IN (?,?)',[$fields['majorA'],$fields['majorB']],'ss');
    } else {
        $st=runQuery($db,'SELECT name,field,description FROM majors ORDER BY name LIMIT 5');
    }
    echo '<h2 class="h5 mt-4">Majors from MySQL</h2><div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Major</th><th>Field</th><th>Description</th></tr></thead><tbody>';
    $dbResults=$st->get_result();
    while($r=$dbResults->fetch_assoc()) echo '<tr><td>'.safe($r['name']).'</td><td>'.safe($r['field']).'</td><td>'.safe($r['description']).'</td></tr>';
    echo '</tbody></table></div><p class="small text-secondary">Demo only. No account or email is created.</p>';
} catch(Throwable $e){showError($e->getMessage());}
echo '<p><a href="index.html">Back to Home</a></p>'; pageBottom(); ?>