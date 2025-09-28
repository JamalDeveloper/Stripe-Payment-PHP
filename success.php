<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Successful</title>
    <style>
        body {
            background: #f4f6f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .success-container {
            background: white;
            padding: 40px 60px;
            border-radius: 8px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .success-container h1 {
            color: #28a745;
            margin-bottom: 10px;
        }

        .success-container p {
            font-size: 18px;
            color: #555;
        }

        .success-container .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .success-container .btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <h1>✅ Payment Successful!</h1>
        <p>Thank you for your payment. Your transaction has been completed successfully.</p>
        <a href="index.php" class="btn">Return to Home</a>
    </div>
</body>
</html>
