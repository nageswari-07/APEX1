<?php
$name = "Task 1 Learner";
$skills = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hello PHP</title>
  <style>
    body {
      margin: 0;
      background: #f6f8f8;
      color: #1c2b2d;
      font-family: Arial, Helvetica, sans-serif;
      line-height: 1.6;
    }

    main {
      max-width: 760px;
      margin: 60px auto;
      padding: 28px;
      border: 1px solid #dce5e4;
      border-radius: 8px;
      background: #ffffff;
    }

    h1 {
      color: #064a45;
    }
  </style>
</head>
<body>
  <main>
    <h1>Hello from PHP</h1>
    <p>Welcome, <?php echo $name; ?>. Your PHP installation is working.</p>
    <h2>Skills Practiced</h2>
    <ul>
      <?php foreach ($skills as $skill): ?>
        <li><?php echo $skill; ?></li>
      <?php endforeach; ?>
    </ul>
    <p>Server date: <?php echo date("d M Y, h:i A"); ?></p>
  </main>
</body>
</html>
