fetch("dashboard-data.php")
    .then(response => response.json())
    .then(data => {

        document.getElementById("registeredUsers").textContent =
            data.registeredUsers;

        document.getElementById("totalDonations").textContent =
            data.totalDonations;

        document.getElementById("pendingRequests").textContent =
            data.pendingRequests;

        document.getElementById("completedRequests").textContent =
            data.completedRequests;

    })
    .catch(error => {
        console.error("Error loading dashboard data:", error);
    });
    
// GET SIDEBAR AND MENU BUTTON
const sidebar = document.getElementById("sidebar");
const menuButton = document.getElementById("menuButton");

// OPEN AND CLOSE SIDEBAR
menuButton.addEventListener("click", function () {

    sidebar.classList.toggle("show");

});

// CLOSE SIDEBAR WHEN CLICKING OUTSIDE
document.addEventListener("click", function (event) {

    const clickedInsideSidebar = sidebar.contains(event.target);
    const clickedMenu = menuButton.contains(event.target);

    if (!clickedInsideSidebar && !clickedMenu) {
        sidebar.classList.remove("show");
    }

});