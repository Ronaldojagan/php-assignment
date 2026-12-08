<?php
$date1Input = '2022-12-26';
$date2Input = '2024-12-29';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $date1Input = trim($_POST['date1'] ?? $date1Input);
    $date2Input = trim($_POST['date2'] ?? $date2Input);
}

function numberToWords($number)
{
    if ($number === 0) {
        return 'zero';
    }

    $ones = [
        '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine',
        'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen',
        'seventeen', 'eighteen', 'nineteen'
    ];
    $tens = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];
    $scales = [
        1000000000 => 'billion',
        1000000 => 'million',
        1000 => 'thousand'
    ];

    $belowThousand = function ($n) use ($ones, $tens) {
        $parts = [];
        if ($n >= 100) {
            $parts[] = $ones[intdiv($n, 100)] . ' hundred';
            $n %= 100;
        }
        if ($n >= 20) {
            $word = $tens[intdiv($n, 10)];
            $rem = $n % 10;
            $parts[] = $rem > 0 ? $word . ' ' . $ones[$rem] : $word;
        } elseif ($n > 0) {
            $parts[] = $ones[$n];
        }
        return implode(' ', $parts);
    };

    $words = [];
    foreach ($scales as $scaleValue => $scaleName) {
        if ($number >= $scaleValue) {
            $words[] = $belowThousand(intdiv($number, $scaleValue)) . ' ' . $scaleName;
            $number %= $scaleValue;
        }
    }
    if ($number > 0) {
        $words[] = $belowThousand($number);
    }

    return implode(' ', $words);
}

$error = '';
$daysCount = null;
$daysWords = '';

$utc = new DateTimeZone('UTC');
$d1 = DateTime::createFromFormat('Y-m-d', $date1Input, $utc);
$d2 = DateTime::createFromFormat('Y-m-d', $date2Input, $utc);

if (!$d1 || !$d2 || $d1->format('Y-m-d') !== $date1Input || $d2->format('Y-m-d') !== $date2Input) {
    $error = 'Please enter valid dates.';
} else {
    $daysCount = (int) $d1->diff($d2)->days;
    $daysWords = numberToWords($daysCount) . ' ' . ($daysCount === 1 ? 'Day' : 'Days');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignment 4 - Days Between Two Dates</title>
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
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary" href="index.php">4. Date Days</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment5/index.php">5. HTML Replace</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment6/index.php">6. Triplet Sum</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <h1 class="h3 mb-1">Days Between Two Dates</h1>
    <p class="text-muted mb-4">Calculate the exact number of days between two dates in numbers and words.</p>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h2 class="h5 mb-3">Select Dates</h2>
        <form method="POST" action="">
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="date1" class="form-label fw-semibold">Date 1</label>
              <input type="date" class="form-control" id="date1" name="date1" value="<?= htmlspecialchars($date1Input, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="col-md-6">
              <label for="date2" class="form-label fw-semibold">Date 2</label>
              <input type="date" class="form-control" id="date2" name="date2" value="<?= htmlspecialchars($date2Input, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
          </div>

          <button type="submit" class="btn btn-primary">Calculate Days</button>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5 mb-3">Output</h2>
        <?php if ($error !== ''): ?>
          <div class="alert alert-danger mb-0"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php elseif ($daysCount !== null): ?>
          <div class="p-3 bg-light border rounded">
            <div class="fs-4 fw-bold mb-1">
              <?= $daysCount ?> <?= $daysCount === 1 ? 'Day' : 'Days' ?>
            </div>
            <div class="text-muted">
              <?= htmlspecialchars($daysWords, ENT_QUOTES, 'UTF-8') ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
