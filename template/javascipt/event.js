// Fetch events from the API
async function fetchEvents() {
    try {
        const response = await fetch("http://localhost/Home/api/event/getEvents.php");
        const data = await response.json();

        const eventsContainer = document.getElementById("eventsContainer");
        eventsContainer.innerHTML = ""; // Clear old events

        if (data.status === "success" && data.events.length > 0) {
            data.events.forEach(event => {
                const eventHTML = `
                    <div class="col">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">${event.eventName}</h5>
                                <p class="card-text">
                                    <strong>Date:</strong> ${event.tripDate}<br>
                                    <strong>Location:</strong> ${event.locat}<br>
                                    <strong>Seats Available:</strong> ${event.seatsAvailable}<br>
                                    <strong>Cost:</strong> ${event.eventPrice} EGP
                                </p>
                                <button class="btn btn-primary w-100" onclick="reserveEvent(${event.eventID})" style="background-color: #ff6952">Reserve Spot</button>
                            </div>
                        </div>
                    </div>
                `;
                eventsContainer.innerHTML += eventHTML;
            });
        } else {
            eventsContainer.innerHTML = '<p class="text-center">No events found.</p>';
        }
    } catch (error) {
        console.error("Error fetching events:", error);
        document.getElementById("eventsContainer").innerHTML = '<p class="text-center text-danger">Failed to load events. Please try again later.</p>';
    }
}
document.getElementById("eventSearch").addEventListener("input", (e) => {
    const query = e.target.value.trim();
    fetchEvents(query); // Fetch events with the search query
});

async function fetchEvents(query = "") {
    try {
        const response = await fetch(`http://localhost/Home/api/event/searchEvent.php?q=${encodeURIComponent(query)}`);
        const data = await response.json();

        const eventsContainer = document.getElementById("eventsContainer");
        eventsContainer.innerHTML = ""; // Clear old events

        if (data.status === "success" && data.events.length > 0) {
            data.events.forEach(event => {
                const eventHTML = `
                    <div class="col">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">${event.eventName}</h5>
                                <p class="card-text">
                                    <strong>Date:</strong> ${event.tripDate}<br>
                                    <strong>Location:</strong> ${event.locat}<br>
                                    <strong>Seats Available:</strong> ${event.seatsAvailable}<br>
                                    <strong>Cost:</strong> ${event.eventPrice} EGP
                                </p>
                                <button class="btn btn-primary w-100" onclick="reserveEvent(${event.eventID})" style="background-color= #ff6952">Reserve Spot</button>
                            </div>
                        </div>
                    </div>
                `;
                eventsContainer.innerHTML += eventHTML;
            });
        } else {
            eventsContainer.innerHTML = '<p class="text-center">No events found.</p>';
        }
    } catch (error) {
        console.error("Error fetching events:", error);
        document.getElementById("eventsContainer").innerHTML = '<p class="text-center text-danger">Failed to load events. Please try again later.</p>';
    }
}

// Reserve an event
async function reserveEvent(eventID) {
    if (!userId) {
        alert("You must be logged in to reserve an event.");
        return;
    }

    try {
        const response = await fetch("http://localhost/Home/api/event/reserveEvent.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ user_id: userId, event_id: eventID })
        });

        const data = await response.json();

        if (data.status === "success") {
            alert("Reservation successful!");
            fetchEvents(); // Refresh events
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error("Error reserving event:", error);
        alert("An unexpected error occurred while reserving the event.");
    }
}

// Fetch events on page load
fetchEvents();
