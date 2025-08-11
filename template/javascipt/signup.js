document.getElementById("signupForm").addEventListener("submit", async (e) => {
    e.preventDefault(); // Prevent the default form submission

    // Collect form data
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const studentID = document.getElementById("student-id").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const password = document.getElementById("password").value.trim();
    const confirmPassword = document.getElementById("confirm-password").value.trim();
    const gender = document.getElementById("gender").value;
    const DateOfBirth = document.getElementById("dob").value; // Matches database field
    const year = document.getElementById("year").value;

    // Client-side validation
    if (!name || !email || !studentID || !phone || !password || !gender || !DateOfBirth || !year) {
        alert("Please fill out all fields!");
        return;
    }

    if (password !== confirmPassword) {
        alert("Passwords do not match!");
        return;
    }

    try {
        // Log the data being sent (debugging)
        console.log("Submitting:", JSON.stringify({ 
            name, email, studentID, phone, password, gender, DateOfBirth, year 
        }));

        // Send data to the API
        const response = await fetch("http://localhost/Home/api/auth/signup_api.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ name, email, studentID, phone, password, gender, DateOfBirth, year }),
        });

        const data = await response.json();
        console.log("API Response:", data); // Debugging

        if (response.ok && data.status === "success") {
            alert("Signup successful! You can now log in.");
            window.location.href = "login.php"; // Redirect to login page
        } else {
            alert(data.message || "Signup failed. Please try again.");
        }
    } catch (error) {
        console.error("Error during signup:", error);
        alert("An unexpected error occurred. Please try again.");
    }
});
