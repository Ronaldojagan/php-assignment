<?php
$arrayInput = '12, 3, 4, 1, 6, 9';
$targetInput = '24';

function findTripletSum($a, $val, &$triplet = null)
{
    $n = count($a);
    for ($i = 0; $i < $n - 2; $i++) {
        for ($j = $i + 1; $j < $n - 1; $j++) {
            for ($k = $j + 1; $k < $n; $k++) {
                if (abs(($a[$i] + $a[$j] + $a[$k]) - $val) < 1e-9) {
                    $triplet = [$a[$i], $a[$j], $a[$k]];
                    return true;
                }
            }
        }
    }

    $triplet = null;
    return false;
}

function parseNumberList($raw, &$errorOut)
{
    $cleaned = trim($raw, "{}[] \t\n\r\0\x0B");
    if ($cleaned === '') {
        $errorOut[] = 'Please enter at least 3 numbers.';
        return [];
    }

    $parts = preg_split('/[\s,]+/', $cleaned, -1, PREG_SPLIT_NO_EMPTY);
    $numbers = [];
    foreach ($parts as $part) {
        if (!is_numeric($part)) {
            $errorOut[] = "Invalid number: '$part'.";
            return [];
        }
        $numbers[] = strpos($part, '.') !== false ? (float) $part : (int) $part;
    }

    if (count($numbers) < 3) {
        $errorOut[] = 'Array must have at least 3 numbers.';
    }

    return $numbers;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $arrayInput = $_POST['array_input'] ?? $arrayInput;
    $targetInput = trim($_POST['target_val'] ?? $targetInput);
}

$errors = [];
$a = parseNumberList($arrayInput, $errors);
$val = null;

if ($targetInput === '' || !is_numeric($targetInput)) {
    $errors[] = 'Target value must be a valid number.';
} else {
    $val = strpos($targetInput, '.') !== false ? (float) $targetInput : (int) $targetInput;
}

$found = false;
$triplet = null;
if (empty($errors) && $val !== null) {
    $found = findTripletSum($a, $val, $triplet);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignment 6 - Triplet Sum</title>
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
          <li class="nav-item"><a class="nav-link" href="../assignment3/index.php">3. String Replace</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment4/index.php">4. Date Days</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment5/index.php">5. HTML Replace</a></li>
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary" href="index.php">6. Triplet Sum</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <h1 class="h3 mb-1">Triplet Sum Finder</h1>
    <p class="text-muted mb-4">Check if any three numbers in the array sum to the target value.</p>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h2 class="h5 mb-3">Inputs</h2>
        <form method="POST" action="">
          <div class="row g-3 mb-3">
            <div class="col-md-8">
              <label for="array_input" class="form-label fw-semibold">Array ($a)</label>
              <input type="text" class="form-control" id="array_input" name="array_input" value="<?= htmlspecialchars($arrayInput, ENT_QUOTES, 'UTF-8') ?>" placeholder="12, 3, 4, 1, 6, 9">
            </div>

            <div class="col-md-4">
              <label for="target_val" class="form-label fw-semibold">Target Sum ($val)</label>
              <input type="text" class="form-control" id="target_val" name="target_val" value="<?= htmlspecialchars($targetInput, ENT_QUOTES, 'UTF-8') ?>" placeholder="24">
            </div>
          </div>

          <button type="submit" class="btn btn-primary">Find Triplet</button>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5 mb-3">Output</h2>
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger mb-0"><?= htmlspecialchars(implode(' ', $errors), ENT_QUOTES, 'UTF-8') ?></div>
        <?php else: ?>
          <div class="p-3 bg-light border rounded">
            <div class="mb-2">
              <strong>Return:</strong> <?= $found ? 'true' : 'false' ?>
            </div>
            <?php if ($found && $triplet !== null): ?>
              <div>
                Triplet: {<?= htmlspecialchars(implode(',', array_map('strval', $triplet)), ENT_QUOTES, 'UTF-8') ?>}
                (<?= htmlspecialchars(implode(' + ', array_map('strval', $triplet)), ENT_QUOTES, 'UTF-8') ?> = <?= htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8') ?>)
              </div>
            <?php else: ?>
              <div class="text-muted">No triplet found for <?= htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8') ?>.</div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
