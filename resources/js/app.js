import './bootstrap';
paypal.Buttons({
    createOrder: function(data, actions) {
        // Create the order on the server
        return fetch('/paypal/create-order', {
            method: 'post',
            headers: {
                'content-type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                total_amount: document.getElementById('total_amount').value,
            })
        })
        .then(function(res) {
            return res.json();
        })
        .then(function(orderData) {
            return orderData.id; // Return the order ID from the server
        });
    },
    onApprove: function(data, actions) {
        // Capture the payment after the user approves it
        return fetch('/paypal/capture-order', {
            method: 'post',
            headers: {
                'content-type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                order_id: data.orderID,
            })
        })
        .then(function(res) {
            return res.json();
        })
        .then(function(orderData) {
            // Handle the response from the server (e.g., show success message, redirect, etc.)
            alert('Payment successful!');
            window.location.href = "/payment/success"; // Redirect to success page
        });
    },
    onCancel: function(data) {
        // Handle when the payment is canceled
        alert('Payment canceled');
        window.location.href = "/payment/cancel"; // Redirect to cancel page
    }
}).render('#paypal-button-container'); // Render PayPal button in the specified container
