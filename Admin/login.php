<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>

    <style>
        /* Background hijau muda */
        body {
            background-color: #e7f6e7;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
        }

        h2 {
            color: #15314f; /* hijau tua */
            margin-bottom: 20px;
        }

        /* Card form */
        form {
            background-color: #152c4f; /* hijau tua */
            padding: 25px;
            width: 320px;
            color: white;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
        }

        /* Label */
        label {
            font-weight: bold;
        }

        /* Input */
        input {
            width: 100%;
            padding: 10px;
            border: none;
            background-color: #d7edd7; /* hijau muda */
            border-radius: 6px;
            margin-top: 5px;
        }

        /* Button */
        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: #1f437a; /* hijau sedang */
            color: white;
            border: none;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background-color: #192063;
        }
    </style>
</head>

<body>
    <h2>Form Login</h2>

    <form action="login_proses.php" method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>

</body>
</html>