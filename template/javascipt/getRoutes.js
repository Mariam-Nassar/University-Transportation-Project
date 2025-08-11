// Fetch routes dynamically based on search query or fetch all routes if no query is provided
async function fetchRoutes(query = "") {
    const endpoint = query 
        ? `http://localhost/Home/api/transport/searchTransport.php?q=${encodeURIComponent(query)}`
        : `http://localhost/Home/api/transport/getRoutes.php`;

    try {
        console.log("Fetching data from:", endpoint); // Debug log
        const response = await fetch(endpoint);

        // Check if the response is okay
        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }

        const data = await response.json();
        console.log("API Response:", data); // Debug API response

        const routesContainer = document.getElementById("routesContainer");
        routesContainer.innerHTML = ""; // Clear old routes

        if (data && data.length > 0) {
            console.log("Rendering routes:", data); // Debug processed routes
            data.forEach(route => {
                const routeHTML = `
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">${route.busName}</h5>
                                <p class="card-text">
                                    <strong>Route:</strong> ${route.busLine}<br>
                                    <strong>Driver:</strong> ${route.driverName}<br>
                                    <strong>Seats Available:</strong> ${route.seatsAvailable}<br>
                                    <strong>Price:</strong> ${route.busPrice} EGP
                                </p>
                                <button class="btn btn-primary w-100" onclick="bookSeat('${route.busLine}')">Book Now</button>
                            </div>
                        </div>
                    </div>
                `;
                routesContainer.innerHTML += routeHTML;
            });
        } else {
            console.log("No routes found in the API response."); // Debug log for no routes
            routesContainer.innerHTML = '<p class="text-center">No buses available at the moment.</p>';
        }
    } catch (error) {
        console.error("Error fetching routes:", error);
        document.getElementById("routesContainer").innerHTML = '<p class="text-center text-danger">Failed to load bus routes. Please try again later.</p>';
    }
}

// Book a seat for a specific route
async function bookSeat(busLine) {
    try {
        const response = await fetch('http://localhost/Home/api/transport/bookSeat.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ user_id: userId, busLine }),
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
            alert('Seat booked successfully!');
            fetchRoutes(); // Refresh routes
        } else {
            alert(result.message || 'Failed to book a seat.');
        }
    } catch (error) {
        console.error('Error booking seat:', error);
        alert('An unexpected error occurred while booking. Please try again.');
    }
}

// Add event listener for live search
document.getElementById('transportSearch').addEventListener('input', (e) => {
    const query = e.target.value.trim();
    console.log("Search Query:", query); // Debug search query
    fetchRoutes(query); // Fetch filtered routes dynamically
});

// Initial fetch of all routes
fetchRoutes();
