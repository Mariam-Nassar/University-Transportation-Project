function adminLogin(event) {
    event.preventDefault(); 
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    if (username === 'admin' && password === 'password') {
        document.getElementById('loginForm').style.display = 'none';
        document.getElementById('mainPanel').style.display = 'block';
    } else {
        alert('Invalid username or password');
    }
}

function showAddBusForm() {
    document.getElementById('mainPanel').style.display = 'none';
    document.getElementById('busSection').style.display = 'block';
}

function showEditForm() {
    document.getElementById('mainPanel').style.display = 'none';
    document.getElementById('editForm').style.display = 'block';
}

function showEditStudentForm() {
    document.getElementById('editForm').style.display = 'none';
    document.getElementById('editStudentForm').style.display = 'block';
}

function showEditBusForm() {
    document.getElementById('editForm').style.display = 'none';
    document.getElementById('editBusForm').style.display = 'block';
}

function saveBusDetails(event) {
    event.preventDefault(); 
    const busName = document.getElementById('busName').value;
    const busLine = document.getElementById('busLine').value;
    const busPoint = document.getElementById('busPoint').value;
    const driverName = document.getElementById('driverName').value;
    const driverNumber = document.getElementById('driverNumber').value;
    const seatsAvailable = document.getElementById('seatsAvailable').value;
    const busPrice = document.getElementById('busPrice').value;

    if (busName && busLine && busPoint && driverName && driverNumber && seatsAvailable && busPrice) {
        alert('Bus details saved successfully!');
        goBack();
    } else {
        alert('Please fill in all fields!');
    }
}

function saveStudent(event) {
    event.preventDefault(); 
    const studentId = document.getElementById('studentId').value;

    if (studentId) {
        alert('Student details saved successfully!');
        goBack();
    } else {
        alert('Please enter a Student ID!');
    }
}

function saveEditedBus(event) {
    event.preventDefault(); 
    const busId = document.getElementById('editBusId').value;

    if (busId) {
        alert('Bus details edited successfully!');
        goBack();
    } else {
        alert('Please enter a Bus ID!');
    }
}

function goBack() {
    document.querySelectorAll('.admin-panel').forEach(panel => {
        panel.style.display = 'none';
    });
    document.getElementById('mainPanel').style.display = 'block';
}
