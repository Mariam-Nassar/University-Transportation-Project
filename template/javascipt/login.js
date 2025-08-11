document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const response = await fetch('api/auth/login_api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password }),
        });

        const data = await response.json();

        console.log('Response:', response);
        console.log('Data:', data);

        if (response.ok && data.status === 'success') {
            window.location.href = '/Home/home.php';
        } else {
            console.error('API error:', data.message);
            document.querySelector('.error-message').textContent = data.message;
        }
    } catch (error) {
        console.error('Fetch error:', error);
        document.querySelector('.error-message').textContent = 'An unexpected error occurred. Please try again.';
    }
});
