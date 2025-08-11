<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

        const messageArea = document.getElementById('message-area');
        const messageForm = document.getElementById('message-form');
        const messageInput = document.getElementById('message-input');
        const driverId = 1; 

        function fetchMessages() {
            fetch(`fetch-messages.php?driver_id=${driverId}`)
                .then(response => response.json())
                .then(messages => {
                    messageArea.innerHTML = '';
                    messages.forEach(msg => {
                        const messageDiv = document.createElement('div');
                        messageDiv.textContent = msg.message;
                        messageDiv.className = msg.sender_id == driverId ? 'text-end' : 'text-start';
                        messageArea.appendChild(messageDiv);
                    });
                });
        }

        messageForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const message = messageInput.value;

            fetch('template/php/new_messages.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `receiver_id=${driverId}&message=${message}`
            }).then(() => {
                messageInput.value = '';
                fetchMessages();
            });
        });

        fetchMessages();
        setInterval(fetchMessages, 2000); 
