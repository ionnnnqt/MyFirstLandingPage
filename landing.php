<?php
$title = "My Simple Landing Page";
$year = date("Y");
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $title; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            color: #333;
        }
        h1 {
            color: #222;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        input, button {
            padding: 10px;
            margin: 5px;
            width: 90%;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: #ff758c;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #ff5c7a;
        }
        footer {
            margin-top: 30px;
            color: #555;
        }
    </style>
</head>
<body>

    <h1><?php echo $title; ?></h1>
    <p>Welcome! This is a simple landing page with colors.</p>

    <form method="post">
        <p><input type="text" name="name" placeholder="Your Name" required></p>
        <p><input type="email" name="email" placeholder="Your Email" required></p>
        <p><button type="submit">Submit</button></p>
    </form>

    <footer>
        <p>&copy; <?php echo $year; ?> My Website</p>
    </footer>

</body>
</html>
