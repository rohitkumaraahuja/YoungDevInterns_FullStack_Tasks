<?php include __DIR__ . '/partials/header.php'; ?>
<?php include __DIR__ . '/partials/nav.php'; ?>
<header class="hero text-dark py-5">
  <div class="container py-5">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <h1 class="display-5 fw-bold">Welcome to QUEST  University Nawabshah</h1>
        <p class="lead mt-3">Innovative programs, research excellence, and a vibrant campus community. Discover your path with us.</p>
        <a href="/university_website/public/courses.php" class="btn btn-primary btn-lg me-2">Explore Courses</a>
        <a href="/university_website/public/departments.php" class="btn btn-outline-light btn-lg">Our Departments</a>
      </div>
    </div>
  </div>
</header>

<section class="container my-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card card-soft h-100 p-4">
        <h5 class="fw-semibold"><i class="fa-solid fa-building-columns me-2"></i> Top Departments</h5>
        <p class="text-muted small">Browse our diverse academic departments advancing knowledge and practice.</p>
        <a class="stretched-link" href="/university_website/public/departments.php">View Departments</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-soft h-100 p-4">
        <h5 class="fw-semibold"><i class="fa-solid fa-book-open-reader me-2"></i> Featured Courses</h5>
        <p class="text-muted small">From Computer Science to Business, find courses that fit your goals.</p>
        <a class="stretched-link" href="/university_website/public/courses.php">View Courses</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-soft h-100 p-4">
        <h5 class="fw-semibold"><i class="fa-solid fa-user-tie me-2"></i> Our Faculty</h5>
        <p class="text-muted small">Experienced, caring educators and researchers dedicated to student success.</p>
        <a class="stretched-link" href="/university_website/public/faculty.php">Meet Faculty</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
