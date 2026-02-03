<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
body{
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    background: lightblue;
}
.wrapper{
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    width: 500px;
    height: 500px;
}
.card{
    padding-top: 10px;
    background: white;
    border-radius: 10px;
    box-shadow: inset;
    width: 700px;
    text-align: center;
}
h1{
    text-align: center;
    padding-bottom: 50px;
}
ul{
    list-style: none;
    text-align: left;
}
button{
    background: white;
    border: 1px solid black;
    padding: 15px;
    margin: 15px;
}
.system-info{
    background: white;
    width: 700px;
    margin-top: 20px;
    padding-top: 10px;
    border-top: 1px solid;
    text-align: left;
}
</style>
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