<?php
// Career details
class Career {
    private $id, $field, $title, $skills, $course;
    function __construct($id, $field, $title, $skills, $course) {
        $this->id = $id; $this->field = $field; $this->title = $title;
        $this->skills = $skills; $this->course = $course;
    }
    function getId() { return $this->id; }
    function getField() { return $this->field; }
    function getTitle() { return $this->title; }
    function getSkills() { return $this->skills; }
    function getCourse() { return $this->course; }
    function setCourse($course) { $this->course = $course; }
}
// Show the careers table
function displayCareers($items) {
    echo '<div class="table-responsive"><table class="table table-bordered table-striped"><thead class="table-dark"><tr><th>ID</th><th>Field</th><th>Career</th><th>Skills</th><th>Short course</th><th>Edit</th></tr></thead><tbody>';
    foreach ($items as $career) {
        echo '<tr><td>'.safe($career->getId()).'</td><td>'.safe($career->getField()).'</td><td>'.safe($career->getTitle()).'</td><td>'.safe($career->getSkills()).'</td><td>'.safe($career->getCourse()).'</td><td><a href="edit_career.php?id='.urlencode($career->getId()).'">Edit</a></td></tr>';
    }
    if (count($items) === 0) echo '<tr><td colspan="6">No matching careers.</td></tr>';
    echo '</tbody></table></div>';
}
?>