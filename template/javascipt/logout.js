document.getElementById('logoutButton').addEventListener('click', async () => {
    try {
        const response = await fetch('http://localhost/Home/api/auth/logout.php', {
            method: 'POST',
        });

        const result = await response.json();

        if (result.status === 'success') {
            alert('Logged out successfully!');
            window.location.href = 'login.php';
        } else {
            alert(`Error: ${result.message}`);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An unexpected error occurred.');
    }
});
