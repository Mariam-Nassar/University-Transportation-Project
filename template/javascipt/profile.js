// Fetch user profile data
async function fetchProfile() {
    try {
        const response = await fetch("http://localhost/Home/api/auth/getProfile.php", {
            method: "GET",
            headers: {
                Accept: "application/json",
            },
            credentials: "include",
        });

        const data = await response.json();

        if (data.status === "success") {
            document.getElementById("userName").textContent = data.data.Name;
            document.getElementById("userEmail").textContent = data.data.Email;
            document.getElementById("userPhone").textContent = data.data.Phone;
            document.getElementById("userStudentID").textContent = data.data.StudentID;
            document.getElementById("userYear").textContent = data.data.Year;
        } else {
            console.error("Error fetching profile:", data.message);
            alert("Failed to load profile. Please try again.");
        }
    } catch (error) {
        console.error("Fetch error:", error);
        alert("An unexpected error occurred while fetching the profile.");
    }
}

// Fetch user bookings and render them dynamically
async function fetchUserBookings() {
    try {
        const response = await fetch("http://localhost/Home/api/transport/getUserBookings.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ user_id: userId }),
        });

        const result = await response.json();

        const bookingsContainer = document.getElementById("bookingsContainer");
        bookingsContainer.innerHTML = ""; // Clear previous bookings

        if (result.status === "success" && result.bookings.length > 0) {
            result.bookings.forEach((booking) => {
                const bookingHTML = `
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Route: ${booking.route_name}</h5>
                            <p class="card-text">
                                Booking ID: ${booking.booking_id}<br>
                                Seats Available: ${booking.seatsAvailable}
                            </p>
                            <button class="btn btn-danger w-100" onclick="cancelBooking(${booking.booking_id})">Cancel Booking</button>
                        </div>
                    </div>
                `;
                bookingsContainer.innerHTML += bookingHTML;
            });
        } else {
            bookingsContainer.innerHTML = '<p class="text-center">No bookings found.</p>';
        }
    } catch (error) {
        console.error("Error fetching user bookings:", error);
        document.getElementById("bookingsContainer").innerHTML = '<p class="text-center text-danger">Failed to load bookings. Please try again later.</p>';
    }
}

// Cancel a booking
async function cancelBooking(bookingId) {
    try {
        const response = await fetch("http://localhost/Home/api/transport/cancelBooking.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ booking_id: bookingId }),
        });

        const result = await response.json();

        if (response.ok && result.status === "success") {
            alert("Booking canceled successfully!");
            fetchUserBookings(); // Refresh the bookings list
        } else {
            alert(result.message || "Failed to cancel booking.");
        }
    } catch (error) {
        console.error("Error canceling booking:", error);
        alert("An unexpected error occurred while canceling the booking. Please try again.");
    }
}

// Fetch user reservations
async function fetchReservations() {
    try {
        const response = await fetch("http://localhost/Home/api/event/getUserReservation.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ user_id: userId }),
        });

        const data = await response.json();
        const reservationsContainer = document.getElementById("reservationsContainer");

        reservationsContainer.innerHTML = ""; 

        if (data.status === "success" && data.reservations.length > 0) {
            data.reservations.forEach(reservation => {
                const reservationHTML = `
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">${reservation.eventName}</h5>
                            <p>Reservation ID: ${reservation.reservation_id}</p>
                            <button class="btn btn-danger w-100" onclick="cancelReservation(${reservation.reservation_id})">Cancel Reservation</button>
                        </div>
                    </div>
                `;
                reservationsContainer.innerHTML += reservationHTML;
            });
        } else {
            reservationsContainer.innerHTML = "<p class='text-center'>No reservations found.</p>";
        }
    } catch (error) {
        console.error("Error fetching reservations:", error);
    }
}

// Cancel a reservation
async function cancelReservation(reservationID) {
    try {
        const response = await fetch("http://localhost/Home/api/event/cancelReservation.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ reservation_id: reservationID }),
        });

        const data = await response.json();

        if (data.status === "success") {
            alert("Reservation canceled successfully!");
            fetchReservations(); // Refresh reservations
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error("Error canceling reservation:", error);
    }
}

fetchProfile();
fetchUserBookings();
fetchReservations();
