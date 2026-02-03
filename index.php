<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div class="wrapper">
    <div class="card">
    <h1>Aldous Verdad</h1>
    <p>An Information Technology student with a interest in software development and database system.</p>
    <ul>
    <li>Technical Skills</li>
    <li>Java</li>
    <li>C#</li>
    <li>C++</li>
    </ul>
    <button id="btn">Initialize System</button>
    </div>
    <div class="system-info">
    <h3>Server Status: Online</h3>
    <p><strong>Date & Time:</strong> <?php echo date('F j, Y, g:i a'); ?></p>
    <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
    </div>
    </div>

    <script>
        document.getElementById("btn").addEventListener("click", function() {alert("Welcome to the team!");});
    </script>

</body>
</html>
