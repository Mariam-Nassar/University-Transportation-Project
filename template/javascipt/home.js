document.addEventListener("DOMContentLoaded", async () => {
    try {
        // Fetch Top Featured Routes
        const routesResponse = await fetch("http://localhost/Home/api/transport/getRoutes.php");
        if (!routesResponse.ok) {
            throw new Error("Failed to fetch routes");
        }
        const routesData = await routesResponse.json();
        console.log("Routes Data:", routesData);
        const routesList = document.getElementById("featured-routes");
        if (routesData.length > 0) {
            routesData.forEach(route => {
                if (route.origin && route.destination) {
                    const li = document.createElement("li");
                    li.textContent = `${route.origin} to ${route.destination}`;
                    routesList.appendChild(li);
                }
            });
        } else {
            routesList.innerHTML = "<li>No routes available at the moment.</li>";
        }

        // Fetch Upcoming Events
        const eventsResponse = await fetch("http://localhost/Home/api/event/getEvents.php");
        if (!eventsResponse.ok) {
            throw new Error("Failed to fetch events");
        }
        const eventsData = await eventsResponse.json();
        console.log("Events Data:", eventsData);
        const eventsList = document.getElementById("upcoming-events");
        const eventsArray = eventsData.data || [];
        if (eventsArray.length > 0) {
            eventsArray.forEach(event => {
                if (event.name && event.date) {
                    const li = document.createElement("li");
                    li.textContent = `${event.name} on ${new Date(event.date).toLocaleDateString()}`;
                    eventsList.appendChild(li);
                }
            });
        } else {
            eventsList.innerHTML = "<li>No upcoming events.</li>";
        }

        // Fetch Most Recent Booking
        const bookingResponse = await fetch("http://localhost/Home/api/transport/getUserBookings.php");
        if (!bookingResponse.ok) {
            throw new Error("Failed to fetch recent booking");
        }
        const bookingData = await bookingResponse.json();
        console.log("Booking Data:", bookingData);
        const bookingDetail = document.getElementById("recent-booking");
        if (bookingData.route && bookingData.date) {
            bookingDetail.textContent = `Route: ${bookingData.route} on ${new Date(bookingData.date).toLocaleDateString()}`;
        } else {
            bookingDetail.textContent = "No recent bookings.";
        }
    } catch (error) {
        console.error("Error fetching data:", error);
    }
});
