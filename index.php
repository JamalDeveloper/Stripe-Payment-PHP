<?php
    $stripePublishableKey = 'pk_test_***************';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;

        }

        form#payment-form {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 420px;
        }

        form#payment-form input[type="number"],
        #card-element {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            background-color: #fafafa;
            transition: border-color 0.3s ease;
        }

        #submit {
            width: 100%;
            padding: 14px;
            background-color: #6772e5;
            color: #fff;

            transition: background-color 0.3s ease;
        }

        #error-message {
            margin-top: 10px;
            font-size: 14px;
            color: #e63946;
        }
    </style>

</head>

<body>
    <h2>Payment App</h2>

    <form id="payment-form">
        <input type="number" name="amount" placeholder="Enter Amount">
        <div id="card-element"></div>
        <div id="error-message" style="color:red;margin-bottom:10px"></div>
        <button type="submit" id="submit">Pay</button>
    </form>
    <script>
        const stripe = Stripe('<?php echo $stripePublishableKey; ?>');
        const elements = stripe.elements();

        const cardElement = elements.create('card', {
            hidePostalCode: true,
        });

        cardElement.mount('#card-element');

        $('#payment-form').on('submit', function (e) {
            e.preventDefault();

            const amount = $('input[name="amount"]').val();

            stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
            }).then(function (result) {
                if (result.error) {
                    $('#error-message').text(result.error.message);
                } else {
                    $.ajax({
                        url: 'payment.php',
                        method: 'POST',
                        data: {
                            amount: amount,
                            payment_method: result.paymentMethod.id,
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.status === 'success') {
                                window.location.href = 'success.php';
                            } else {
                                $('#error-message').text(response.message);
                            }
                        },
                        error: function (xhr, status, error) {
                            $('#error-message').text(
                                'Something went wrong. Please try again.');
                        }
                    });

                }
            });
        });
    </script>
</body>

</html>