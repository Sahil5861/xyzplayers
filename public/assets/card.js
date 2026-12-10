(function () {
    'use strict';

    var cfg = window.CARD || {};
    var form = document.getElementById('card-form');
    var email = document.getElementById('email');
    var button = document.getElementById('pay-button');
    var msg = document.getElementById('msg');
    var buttonLabel = button.textContent;
    var lastError = '';

    function show(text, type) {
        msg.hidden = false;
        msg.className = 'msg ' + (type || 'info');
        msg.textContent = text;
    }

    function busy(on) {
        button.disabled = on;
        button.textContent = on ? 'Processing…' : buttonLabel;
    }

    function postJson(url, body) {
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        }).then(function (res) { return res.json(); });
    }

    if (typeof window.paypal === 'undefined' || !window.paypal.CardFields) {
        button.disabled = true;
        return; // the SDK script's onerror shows the message
    }

    var cardFields = window.paypal.CardFields({
        style: {
            input: {
                'font-size': '16px',
                'font-family': '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif',
                color: '#111827',
                padding: '12px'
            },
            '.invalid': { color: '#b91c1c' }
        },

        // Our server creates the order: price comes from the plan, not the browser.
        createOrder: function () {
            return postJson('/paypal/card-order', { email: email.value.trim(), ref: cfg.ref || '', pending_id: cfg.pending_id || '', planId: cfg.planId || '' })
                .then(function (res) {
                    if (!res.ok) {
                        lastError = res.error || 'Could not start the payment.';
                        throw new Error(lastError);
                    }
                    return res.id;
                });
        },

        // Card verified (3-D Secure if the bank asks): charge it and start the subscription.
        onApprove: function (data) {
            show('Confirming your payment…', 'info');
            return postJson('/paypal/card-capture', { orderID: data.orderID })
                .then(function (res) {
                    if (res.ok) {
                        window.location.href = res.redirect;
                        return;
                    }
                    busy(false);
                    show(res.error || 'The payment could not be completed.', 'error');
                })
                .catch(function () {
                    busy(false);
                    show('Network error while confirming the payment. Please check your email before trying again.', 'error');
                });
        },

        onError: function (err) {
            console.error(err);
            busy(false);
            show(lastError || 'The payment could not be completed. Check your card details and try again.', 'error');
        }
    });

    if (!cardFields.isEligible()) {
        button.disabled = true;
        show('Card payments are not available right now. Please use PayPal below.', 'error');
        return;
    }

    cardFields.NameField({ placeholder: 'Name on card' }).render('#card-name');
    cardFields.NumberField({ placeholder: '1234 1234 1234 1234' }).render('#card-number');
    cardFields.ExpiryField({ placeholder: 'MM / YY' }).render('#card-expiry');
    cardFields.CVVField({ placeholder: 'CVV' }).render('#card-cvv');

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!email.checkValidity() || email.value.trim() === '') {
            show('Please enter a valid email address.', 'error');
            email.focus();
            return;
        }
        lastError = '';
        msg.hidden = true;
        busy(true);

        cardFields.getState()
            .then(function (state) {
                if (!state.isFormValid) {
                    throw new Error('INVALID_FORM');
                }
                return cardFields.submit();
            })
            .catch(function (err) {
                busy(false);
                if (err && err.message === 'INVALID_FORM') {
                    show('Please check the card number, expiry date and CVV.', 'error');
                } else {
                    show(lastError || 'The payment could not be completed. Check your card details and try again.', 'error');
                }
            });
    });
})();
