<!DOCTYPE html>
<html>
<head>
    <title>Test Pusher</title>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
</head>
<body>
    <h1>Test Pusher Connection</h1>
    <div id="status">Connecting...</div>
    <div id="messages"></div>
    
    <button onclick="testBroadcast()">Test Broadcast</button>

    <script>
        // Khởi tạo Pusher
        const pusher = new Pusher('de55bb0e573c7bb44631', {
            cluster: 'ap1'
        });

        // Test connection
        pusher.connection.bind('connected', function() {
            document.getElementById('status').innerHTML = '✅ Connected to Pusher';
        });

        pusher.connection.bind('disconnected', function() {
            document.getElementById('status').innerHTML = '❌ Disconnected from Pusher';
        });

        pusher.connection.bind('error', function(err) {
            document.getElementById('status').innerHTML = '❌ Error: ' + JSON.stringify(err);
        });

        // Subscribe to test channel
        const channel = pusher.subscribe('orders');
        
        channel.bind('order.status.changed', function(data) {
            console.log('Received order status change:', data);
            const messages = document.getElementById('messages');
            messages.innerHTML += '<div>Order ' + data.order_id + ' status changed to: ' + data.status + '</div>';
        });

        // Test broadcast function
        function testBroadcast() {
            fetch('/test-broadcast', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Test broadcast sent:', data);
            });
        }
    </script>
</body>
</html>
