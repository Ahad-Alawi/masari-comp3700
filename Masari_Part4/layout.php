<?php
require_once __DIR__ . '/db.php';
function pageTop($title) {
    $main = ['Home'=>'index.html', 'Majors'=>'majors.php', 'Compare'=>'compare.html'];
    $more = ['Trends'=>'trends.php', 'Careers & Skills'=>'careers.php', 'Feedback'=>'questionnaire.html',
             'Calculator'=>'calculator.html', 'Fun Game'=>'funpage.html', 'Login / Register'=>'register.html',
             'My Account'=>'account.html', 'About'=>'about.html', 'Contact'=>'contact.html'];
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.safe($title).' | Masari</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light d-flex flex-column min-vh-100">';
    echo '<header><nav aria-label="Main navigation" class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm"><div class="container-fluid px-3 px-lg-5"><a class="navbar-brand d-flex align-items-center gap-2" href="index.html"><img src="images/logo.png" width="45" height="45" alt="Masari compass logo"><span>Masari <small class="d-none d-xl-inline text-white-50 fs-6">| Oman Graduate Employment Guide</small></span></a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="mainMenu"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">';
    foreach ($main as $label=>$url) {
        $active = ($title === $label || ($title === 'Majors Explorer' && $label === 'Majors')) ? ' active fw-bold text-warning' : ' text-white';
        echo '<li class="nav-item"><a class="nav-link'.$active.'" href="'.safe($url).'">'.safe($label).'</a></li>';
    }
    echo '<li class="nav-item dropdown"><button class="btn btn-outline-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" type="button">More pages</button><ul class="dropdown-menu dropdown-menu-end">';
    foreach ($more as $label=>$url) echo '<li><a class="dropdown-item'.($title === $label || ($title === 'Employment Trends' && $label === 'Trends') ? ' active' : '').'" href="'.safe($url).'">'.safe($label).'</a></li>';
    echo '</ul></li></ul></div></div></nav></header><main class="flex-grow-1"><div class="container py-4 py-md-5"><h1 class="display-6 fw-bold">'.safe($title).'</h1>';
}
function pageBottom() {
    echo '</div></main><footer class="bg-dark text-white-50 text-center py-4 mt-5"><div class="container"><p class="mb-1">&copy; 2026 Masari | COMP3700 Course Project, Sultan Qaboos University</p><p class="mb-0">Created by Ahad Nasser Al Alawi</p></div></footer><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';
}
function showError($message) { echo '<div class="alert alert-danger">'.safe($message).'</div>'; }
?>