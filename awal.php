<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Task Manager</title>
</head>
<style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f0f0f0;
            /* Flexbox untuk tengah vertikal & horizontal */
            display: flex;
            flex-direction: column;
            justify-content: center; /* vertikal */
            align-items: center;     /* horizontal */
            height: 100vh; /* tinggi body = 100% viewport */
            margin: 0;     /* hapus margin default */
        }
        
        h1 {
            margin: 20px 0 10px 0;
        }
        p {
            margin: 0 0 20px 0;
        }
        .button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            background-color: #6200ee;
            color: white;
            border-radius: 5px;
            transition: background-color 0.3s;
            text-decoration: none;
        }
        .button:hover {
            background-color: #3700b3;
        }
    </style>
<body>
    <div class="awal">
        <!--judul-->
        <h1>My Task Manager</h1>
        <p>Let's be productive today!</p>
        <a href="index.php" class="button">Start!</a>
    </div>
</body>
</html>