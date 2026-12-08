<?php
$htmlContent = '<p align="justify" style="orphans: 0; widows: 0; margin-left: 0.39cm; margin-bottom: 0cm; border: none; padding: 0cm"><b>PARTY</b>2NAME<i>, </i>a company incorporated under the laws of ROC2LAW having its Registered Office at P1OFFICEADD. which expression, shall unless it be repugnant to the context or meaning thereof, mean and include its successors and assigns (hereinafter referred to as ‘‘ Service Provider’) of the ONE PART</p>';

$pairs = [
    ['find' => 'PARTY2NAME', 'replace' => 'Abc india pvt. Ltd.'],
    ['find' => 'P1OFFICEADD.', 'replace' => 'Mount Road,chennai-60014.'],
];

function htmlFindAndReplace($html, $find, $replace)
{
    if ($find === '') {
        return $html;
    }

    if (strpos($find, '<') !== false && strpos($find, '>') !== false) {
        return str_replace($find, $replace, $html);
    }

    $voidTags = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'];
    $tokens = preg_split('/(<[^>]+>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
    if ($tokens === false) {
        return $html;
    }

    $tags = [];
    $openStack = [];
    $charMap = [];
    $plainChars = [];
    $offset = 0;

    foreach ($tokens as $token) {
        $tokenLen = strlen($token);
        if (preg_match('/^<\s*(\/)?\s*([a-zA-Z0-9:-]+)([^>]*)>$/us', $token, $m)) {
            $isClosing = $m[1] === '/';
            $tagName = strtolower($m[2]);
            $trimmedAttrs = rtrim($m[3]);
            $isSelfClosing = substr($trimmedAttrs, -1) === '/' || in_array($tagName, $voidTags, true);

            $tagIndex = count($tags);
            $tags[] = [
                'start' => $offset,
                'end' => $offset + $tokenLen,
                'raw' => $token,
                'isClosing' => $isClosing,
                'isSelfClosing' => $isSelfClosing,
                'pair' => null,
            ];

            if (!$isClosing && !$isSelfClosing) {
                $openStack[$tagName][] = $tagIndex;
            } elseif ($isClosing && !empty($openStack[$tagName])) {
                $openIdx = array_pop($openStack[$tagName]);
                $tags[$openIdx]['pair'] = $tagIndex;
                $tags[$tagIndex]['pair'] = $openIdx;
            }
        } elseif (preg_match('/^<[^>]+>$/us', $token)) {
            $tags[] = [
                'start' => $offset,
                'end' => $offset + $tokenLen,
                'raw' => $token,
                'isClosing' => false,
                'isSelfClosing' => true,
                'pair' => null,
            ];
        } else {
            $chars = preg_split('//u', $token, -1, PREG_SPLIT_NO_EMPTY);
            $charOffset = $offset;
            if ($chars !== false) {
                foreach ($chars as $ch) {
                    $chLen = strlen($ch);
                    $charMap[] = [
                        'htmlStart' => $charOffset,
                        'htmlEnd' => $charOffset + $chLen,
                    ];
                    $plainChars[] = $ch;
                    $charOffset += $chLen;
                }
            }
        }
        $offset += $tokenLen;
    }

    $plainText = implode('', $plainChars);
    $findLen = mb_strlen($find, 'UTF-8');
    if ($findLen === 0 || $plainText === '') {
        return $html;
    }

    $replacements = [];
    $searchPos = 0;
    while (($foundPos = mb_strpos($plainText, $find, $searchPos, 'UTF-8')) !== false) {
        $sliceStart = $charMap[$foundPos]['htmlStart'];
        $sliceEnd = $charMap[$foundPos + $findLen - 1]['htmlEnd'];

        $changed = true;
        while ($changed) {
            $changed = false;
            foreach ($tags as $tag) {
                if (!$tag['isClosing'] && !$tag['isSelfClosing'] && $tag['end'] === $sliceStart && $tag['pair'] !== null) {
                    $closeTag = $tags[$tag['pair']];
                    if ($closeTag['start'] >= $sliceStart && $closeTag['end'] <= $sliceEnd) {
                        $sliceStart = $tag['start'];
                        $changed = true;
                        break;
                    }
                }
                if ($tag['isClosing'] && $tag['start'] === $sliceEnd && $tag['pair'] !== null) {
                    $openTag = $tags[$tag['pair']];
                    if ($openTag['start'] >= $sliceStart && $openTag['end'] <= $sliceEnd) {
                        $sliceEnd = $tag['end'];
                        $changed = true;
                        break;
                    }
                }
            }
        }

        $leadingClosingTags = '';
        $trailingTags = '';
        foreach ($tags as $tag) {
            if ($tag['start'] >= $sliceStart && $tag['end'] <= $sliceEnd && $tag['pair'] !== null) {
                $partner = $tags[$tag['pair']];
                if ($tag['isClosing'] && $partner['start'] < $sliceStart) {
                    $leadingClosingTags .= $tag['raw'];
                } elseif (!$tag['isClosing'] && $partner['end'] > $sliceEnd) {
                    $trailingTags .= $tag['raw'];
                }
            }
        }

        $replacements[] = [
            'start' => $sliceStart,
            'end' => $sliceEnd,
            'text' => $leadingClosingTags . $replace . $trailingTags,
        ];

        $searchPos = $foundPos + $findLen;
    }

    if (empty($replacements)) {
        return $html;
    }

    $result = $html;
    for ($i = count($replacements) - 1; $i >= 0; $i--) {
        $r = $replacements[$i];
        $result = substr($result, 0, $r['start']) . $r['text'] . substr($result, $r['end']);
    }

    return $result;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $htmlContent = $_POST['html_content'] ?? $htmlContent;
    $findInputs = $_POST['find'] ?? [];
    $replaceInputs = $_POST['replace'] ?? [];
    $pairs = [];

    if (is_array($findInputs)) {
        foreach ($findInputs as $idx => $findText) {
            $replaceText = isset($replaceInputs[$idx]) ? (string) $replaceInputs[$idx] : '';
            if ($findText !== '' || $replaceText !== '') {
                $pairs[] = [
                    'find' => (string) $findText,
                    'replace' => $replaceText,
                ];
            }
        }
    }

    if (empty($pairs)) {
        $pairs = [['find' => '', 'replace' => '']];
    }
}

$outputHtml = $htmlContent;
foreach ($pairs as $pair) {
    $outputHtml = htmlFindAndReplace($outputHtml, $pair['find'], $pair['replace']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignment 5 - HTML Find &amp; Replace</title>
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
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary" href="index.php">5. HTML Replace</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment6/index.php">6. Triplet Sum</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <h1 class="h3 mb-1">HTML Content Find &amp; Replace</h1>
    <p class="text-muted mb-4">Find and replace text inside HTML content in PHP (including split tags like &lt;b&gt;PARTY&lt;/b&gt;2NAME).</p>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h2 class="h5 mb-3">Inputs</h2>
        <form method="POST" action="">
          <div class="mb-3">
            <label for="html_content" class="form-label fw-semibold">HTML Content</label>
            <textarea class="form-control" id="html_content" name="html_content" rows="5"><?= htmlspecialchars($htmlContent, ENT_QUOTES, 'UTF-8') ?></textarea>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-semibold small">Find &amp; Replace Pairs</span>
            <button type="button" id="addPairBtn" class="btn btn-outline-secondary btn-sm">+ Add Pair</button>
          </div>

          <div id="pairsContainer" class="mb-3">
            <?php foreach ($pairs as $pair): ?>
              <div class="row g-2 align-items-end p-2 mb-2 bg-light border rounded pair-row">
                <div class="col-md-5">
                  <label class="form-label small fw-semibold mb-1">Find</label>
                  <input type="text" class="form-control form-control-sm" name="find[]" value="<?= htmlspecialchars($pair['find'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Text to find">
                </div>
                <div class="col-md-5">
                  <label class="form-label small fw-semibold mb-1">Replace</label>
                  <input type="text" class="form-control form-control-sm" name="replace[]" value="<?= htmlspecialchars($pair['replace'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Replacement text">
                </div>
                <div class="col-md-2 d-grid">
                  <button type="button" class="btn btn-danger btn-sm remove-pair-btn">Remove</button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <button type="submit" class="btn btn-primary">Find &amp; Replace</button>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5 mb-3">Output HTML</h2>
        <div class="p-3 bg-light border rounded text-break font-monospace small"><?= htmlspecialchars($outputHtml, ENT_QUOTES, 'UTF-8') ?></div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const pairsContainer = document.getElementById('pairsContainer');
    const addPairBtn = document.getElementById('addPairBtn');

    function attachRemoveHandlers() {
      pairsContainer.querySelectorAll('.remove-pair-btn').forEach((btn) => {
        btn.onclick = () => {
          const rows = pairsContainer.querySelectorAll('.pair-row');
          if (rows.length > 1) {
            btn.closest('.pair-row').remove();
          } else {
            rows[0].querySelectorAll('input').forEach((inp) => { inp.value = ''; });
          }
        };
      });
    }

    addPairBtn.addEventListener('click', () => {
      const row = document.createElement('div');
      row.className = 'row g-2 align-items-end p-2 mb-2 bg-light border rounded pair-row';
      row.innerHTML = `
        <div class="col-md-5">
          <label class="form-label small fw-semibold mb-1">Find</label>
          <input type="text" class="form-control form-control-sm" name="find[]" placeholder="Text to find">
        </div>
        <div class="col-md-5">
          <label class="form-label small fw-semibold mb-1">Replace</label>
          <input type="text" class="form-control form-control-sm" name="replace[]" placeholder="Replacement text">
        </div>
        <div class="col-md-2 d-grid">
          <button type="button" class="btn btn-danger btn-sm remove-pair-btn">Remove</button>
        </div>
      `;
      pairsContainer.appendChild(row);
      attachRemoveHandlers();
    });

    attachRemoveHandlers();
  </script>
</body>
</html>
