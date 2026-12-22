<!doctype html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="google-site-verification" content="tAP5VtcpL3YMRki-uW5DJlXlu8kQSqCRKVHZTHBmhkQ" />
    <title>Thomas Breuss</title>
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg"/>
    <script>
      try {
        var theme = localStorage.getItem('theme');
        if (theme === 'light' || theme === 'dark') {
          document.documentElement.setAttribute('data-theme', theme);
        }
      } catch (e) {}
    </script>
    <link href="assets/styles.css" rel="stylesheet"/>
</head>
<body>
<script src="bin/main.js?v=<?= filemtime(__DIR__ . '/bin/main.js') ?>"></script>
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-48493310-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'UA-48493310-1');
</script>
</body>
</html>
