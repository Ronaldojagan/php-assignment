<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">Assignments</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="assignment1/index.php">1. Student Details</a></li>
          <li class="nav-item"><a class="nav-link" href="assignment2/index.html">2. Todo List</a></li>
          <li class="nav-item"><a class="nav-link" href="assignment3/index.php">3. String Replace</a></li>
          <li class="nav-item"><a class="nav-link" href="assignment4/index.php">4. Date Days</a></li>
          <li class="nav-item"><a class="nav-link" href="assignment5/index.php">5. HTML Replace</a></li>
          <li class="nav-item"><a class="nav-link" href="assignment6/index.php">6. Triplet Sum</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <h1 class="h3 mb-1">Assignments</h1>
    <p class="text-muted mb-4">Select an assignment from the menu above or below.</p>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="card-title">1. Student Details</h5>
              <p class="card-text text-muted small">Student registration form with validation, auto age calculation, Ajax submit, and MySQL table.</p>
            </div>
            <a class="btn btn-primary mt-2 align-self-start" href="assignment1/index.php">Open</a>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="card-title">2. Todo List</h5>
              <p class="card-text text-muted small">Todo list app using a JavaScript array with add, edit, complete, and delete actions.</p>
            </div>
            <a class="btn btn-primary mt-2 align-self-start" href="assignment2/index.html">Open</a>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="card-title">3. String Placeholder Replacement</h5>
              <p class="card-text text-muted small">Replace @Name@, @email@, @mobile@, and @designation@ in a template string.</p>
            </div>
            <a class="btn btn-primary mt-2 align-self-start" href="assignment3/index.php">Open</a>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="card-title">4. Days Between Two Dates</h5>
              <p class="card-text text-muted small">Find the number of days between two dates and show it in numbers and words.</p>
            </div>
            <a class="btn btn-primary mt-2 align-self-start" href="assignment4/index.php">Open</a>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="card-title">5. HTML Content Find &amp; Replace</h5>
              <p class="card-text text-muted small">Find and replace text inside HTML content, including text split across inline tags.</p>
            </div>
            <a class="btn btn-primary mt-2 align-self-start" href="assignment5/index.php">Open</a>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="card-title">6. Triplet Sum Finder</h5>
              <p class="card-text text-muted small">Check whether a triplet in an array sums to a target value and display the result.</p>
            </div>
            <a class="btn btn-primary mt-2 align-self-start" href="assignment6/index.php">Open</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
