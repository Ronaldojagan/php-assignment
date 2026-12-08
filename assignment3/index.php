<?php
$template = '@Name@ ipsum dolor sit amet, consectetur adipiscing elit. Praesent in mollis magna. Donec eu elit pellentesque, maximus nisl vitae, cursus velit. Sed Loremnibh sed elit auctor tincidunt. Donec tempor est id nunc ullamcorper rhoncus. Phasellus nec arcu et dui varius ullamcorper commodo quis ligula. Etiam ultrices nisi @email@, ut euismod elit tempor sed. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque auctor turpis vel nisi fermentum, a sodales magna egestas. Vestibulum lobortis elit sed neque rhoncus, sit amet @mobile@ magna blandit. @designation@ nec leo ac diam euismod fringilla.';
$name = 'RRRR';
$email = 'RRR@RRR.com';
$mobile = '9988775566';
$designation = 'Software Developer';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $template = $_POST['template'] ?? $template;
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $designation = $_POST['designation'] ?? '';
}

$outputString = strtr($template, [
    '@Name@' => $name,
    '@email@' => $email,
    '@mobile@' => $mobile,
    '@designation@' => $designation,
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignment 3 - String Placeholder Replacement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold" href="../index.php">Assignments</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment1/index.php">1. Student Details</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment2/index.html">2. Todo List</a></li>
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary" href="index.php">3. String Replace</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment4/index.php">4. Date Days</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment5/index.php">5. HTML Replace</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment6/index.php">6. Triplet Sum</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <h1 class="h3 mb-1">String Placeholder Replacement</h1>
    <p class="text-muted mb-4">Replace @Name@, @email@, @mobile@, and @designation@ in the template string.</p>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h2 class="h5 mb-3">Inputs</h2>
        <form method="POST" action="">
          <div class="mb-3">
            <label for="template" class="form-label fw-semibold">Template String</label>
            <textarea class="form-control" id="template" name="template" rows="5"><?= htmlspecialchars($template, ENT_QUOTES, 'UTF-8') ?></textarea>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="name" class="form-label fw-semibold">Name (@Name@)</label>
              <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-6">
              <label for="email" class="form-label fw-semibold">Email (@email@)</label>
              <input type="text" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-6">
              <label for="mobile" class="form-label fw-semibold">Mobile (@mobile@)</label>
              <input type="text" class="form-control" id="mobile" name="mobile" value="<?= htmlspecialchars($mobile, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-6">
              <label for="designation" class="form-label fw-semibold">Designation (@designation@)</label>
              <input type="text" class="form-control" id="designation" name="designation" value="<?= htmlspecialchars($designation, ENT_QUOTES, 'UTF-8') ?>">
            </div>
          </div>

          <button type="submit" class="btn btn-primary">Replace Placeholders</button>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5 mb-3">Output</h2>
        <div class="p-3 bg-light border rounded"><?= htmlspecialchars($outputString, ENT_QUOTES, 'UTF-8') ?></div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
