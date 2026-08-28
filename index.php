<?php
$cssInput = isset($_POST['css_input']) ? $_POST['css_input'] : '';
$links = [];
if ($cssInput !== '') {
    preg_match_all('/url\(\s*[\'"]?(https?:\/\/[^\'")\s]+)[\'"]?\s*\)/i', $cssInput, $urlMatches);
    preg_match_all('/(?<!url\()(?<!["\'])\bhttps?:\/\/[^\s"\')]+/i', $cssInput, $plainMatches);
    $all = array_merge($urlMatches[1], $plainMatches[0]);
    foreach ($all as $url) {
        $url = rtrim($url, ';,)');
        if (preg_match('/^https?:\/\//i', $url)) {
            $links[$url] = true; 
        }
    }
    $links = array_keys($links);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" sizes="32x32" href="/impt/favicon.png">
<title>CSS Link Extractor</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="homebtn-wrapper">
  <button class="homebtn" onclick="window.location.href='http://localhost/impt/'">
    <span class="frame">
      <span class="point top left"></span>
      <span class="point top right"></span>
      <span class="point bottom left"></span>
      <span class="point bottom right"></span>
    </span>
    <span class="txt-box">
      <span class="txt">Back to Home</span>
      <span class="txt">Dashboard</span>
    </span>
  </button>
</div>
  

<div class="wrapper">
  <div class="header">
    <div class="icon">&#128279;</div>
    <h2>CSS Link Extractor</h2>
    <p class="subtitle">Paste your CSS below. Only absolute links (<code>http://</code> or <code>https://</code>) are picked up — relative paths like <code>../images/bg.png</code> are ignored.</p>
  </div>
 
  <div class="card">
    <form method="POST">
      <label for="css_input">CSS content</label>
      <textarea name="css_input" id="css_input" placeholder="Paste your CSS here..."><?php echo htmlspecialchars($cssInput); ?></textarea>
      <button type="submit">Extract Links</button>
    </form>
 
    <?php if ($cssInput !== ''): ?>
      <div class="count"><?php echo count($links); ?> link(s) found</div>
      <?php if (count($links) > 0): ?>
        <div class="result">
          <ul id="linkList">
            <?php foreach ($links as $link): ?>
              <li>
                <a href="<?php echo htmlspecialchars($link); ?>" target="_blank" rel="noopener noreferrer">
                  <?php echo htmlspecialchars($link); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <button type="button" class="open-all-btn" onclick="openAllTabs()">Open All Links in New Tabs</button>
        <script>
          const links = <?php echo json_encode($links); ?>;
          function openAllTabs() {
            links.forEach(function(url, index) {
              setTimeout(function() {
                window.open(url, '_blank');
              }, index * 1000); // 1 second gap between each tab
            });
          }
        </script>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
 
</body>
</html>