<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Secure Checkout</title>



    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px 15px;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .checkout {
            max-width: 640px;
            margin: 30px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .07);
        }

        h2 {
            margin: 0 0 8px;
            font-size: 23px;
        }

        .subtitle {
            color: #777;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .field {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #183b63;
        }

        #card-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        #pay-button {
            width: 100%;
            padding: 14px;
            border: 0;
            border-radius: 7px;
            background: #02244a;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }

        #pay-button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }


        /* .paypal-field {
            width: 100%;
            height: 45px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 7px;
            background: #fff;
        } */

        .paypal-field:focus-within {
            border-color: #183b63;
        }

        .secure {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-top: 15px;
        }
    </style>
    <script
        src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&components=card-fields&currency=USD">
    </script>

    <script>
        window.addEventListener('load', function() {

            console.log('PayPal SDK:', window.paypal);
            console.log('CardFields:', typeof window.paypal?.CardFields);

            if (window.paypal?.CardFields) {
                console.log('Card Fields API available');
            } else {
                console.error('PayPal Card Fields API not loaded');
            }

        });
    </script>
</head>

<body>

    <div class="checkout">

        <h2>Complete Your Subscription</h2>
        <p class="subtitle">Enter your payment details securely.</p>

        <form id="checkout-form">
            <div id="card-fields" class="row">

                <div class="col-md-6">
                    <!-- PayPal secure card fields will render here -->
                    <div class="field">
                        <label>Cardholder Name</label>
                        <div id="card-name-field-container" class="paypal-field"></div>
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="field">
                        <label>Card Number</label>
                        <div id="card-number-field-container" class="paypal-field"></div>
                    </div>
                </div>


                <div class="field">
                    <label>Expiry Date</label>
                    <div id="card-expiry-field-container" class="paypal-field"></div>
                </div>

                <div class="field">
                    <label>CVV</label>
                    <div id="card-cvv-field-container" class="paypal-field"></div>
                </div>
            </div>

            <button type="button" id="pay-button">
                Subscribe Now
            </button>

        </form>

        <p class="secure">🔒 Secure payment powered by PayPal</p>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            if (!window.paypal || !window.paypal.CardFields) {
                console.error('PayPal Card Fields SDK not loaded.');
                return;
            }


            const cardFields = paypal.CardFields({

                createVaultSetupToken: async function() {

                    const response = await fetch(
                        "{{ route('paypal.card.setup-token') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).content,
                                'Accept': 'application/json'
                            }
                        }
                    );

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.message || 'Unable to create setup token.'
                        );
                    }

                    console.log('Setup Token Created');

                    return result.token;
                },



                onApprove: async function(data) {

                    const button = document.getElementById('pay-button');

                    try {

                        button.disabled = true;
                        button.textContent = 'Saving Payment Method...';

                        console.log('Vault Approved:', data);

                        // STEP 1: Generate Permanent Payment Token
                        const tokenResponse = await fetch(
                            "{{ route('paypal.card.payment-token') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]'
                                    ).content,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    vaultSetupToken: data.vaultSetupToken
                                })
                            }
                        );

                        const tokenResult = await tokenResponse.json();

                        if (!tokenResponse.ok || !tokenResult.success) {
                            throw new Error(
                                tokenResult.message || 'Unable to save payment method.'
                            );
                        }

                        console.log('Payment Token:', tokenResult.payment_token);
                        console.log('Customer ID:', tokenResult.customer_id);


                        // STEP 2: Complete Subscription & Process First Payment
                        button.textContent = 'Processing Payment...';

                        const paymentResponse = await fetch(
                            "{{ route('paypal.card.complete-subscription', ['pending' => $pending->id]) }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]'
                                    ).content,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    payment_token: tokenResult.payment_token,
                                    customer_id: tokenResult.customer_id
                                })
                            }
                        );

                        const paymentResult = await paymentResponse.json();

                        if (!paymentResponse.ok || !paymentResult.success) {
                            throw new Error(
                                paymentResult.message || 'Subscription payment failed.'
                            );
                        }

                        console.log('Subscription Completed:', paymentResult);

                        button.textContent = 'Subscription Successful!';

                        alert('Your subscription has been activated successfully!');

                        // Redirect to success page if provided
                        if (paymentResult.redirect_url) {
                            window.location.href = paymentResult.redirect_url;
                        }

                    } catch (error) {

                        console.error('Subscription Error:', error);

                        alert(error.message || 'Something went wrong.');

                        button.disabled = false;
                        button.textContent = 'Subscribe Now';
                    }
                },


                onError: function(error) {
                    console.error('PayPal Card Fields Error:', error);
                    alert(error.message || 'Payment setup failed.');
                }

            });

            if (cardFields.isEligible()) {

                cardFields.NameField().render('#card-name-field-container');
                cardFields.NumberField().render('#card-number-field-container');
                cardFields.ExpiryField().render('#card-expiry-field-container');
                cardFields.CVVField().render('#card-cvv-field-container');

                document.getElementById('pay-button').addEventListener(
                    'click',
                    async function() {

                        const button = this;

                        button.disabled = true;
                        button.textContent = 'Processing...';

                        try {
                            await cardFields.submit();
                        } catch (error) {
                            console.error(error);
                            alert(error.message || 'Unable to save card.');

                            button.disabled = false;
                            button.textContent = 'Subscribe Now';
                        }
                    }
                );

            } else {
                console.error('PayPal Card Fields are not eligible.');
            }


        });
    </script>

</body>

</html>
