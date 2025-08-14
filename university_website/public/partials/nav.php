<?php
// public/partials/nav.php
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/university_website/public/index.php">Quest University</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample07" aria-controls="navbarsExample07" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExample07">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/university_website/public/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/university_website/public/departments.php">Departments</a></li>
        <li class="nav-item"><a class="nav-link" href="/university_website/public/courses.php">Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="/university_website/public/faculty.php">Faculty</a></li>
        <li class="nav-item"><a class="nav-link" href="/university_website/public/contact.php">Contact</a></li>
      </ul>
      <div class="d-flex gap-2">
        <a href="/university_website/admin/index.php" class="btn btn-light btn-sm"><i class="fa-solid fa-right-to-bracket"></i> Admin</a>
      </div>
    </div>
  </div>
</nav>
