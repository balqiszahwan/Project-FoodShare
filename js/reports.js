fetch("reports-data.php")
    .then(response => {
        if (!response.ok) {
            throw new Error("Failed to load report");
        }

        return response.json();
    })
    .then(data => {

        // Display summary
        document.getElementById("totalDonations").textContent =
            data.totalDonations;

        document.getElementById("totalRequests").textContent =
            data.totalRequests;

        document.getElementById("completedRequests").textContent =
            data.completedRequests;

        document.getElementById("pendingRequests").textContent =
            data.pendingRequests;

        // Display monthly chart
        const chart = document.getElementById("monthlyChart");

        chart.innerHTML = "";

        const maxDonation = Math.max(
            ...data.monthlyReports.map(item => item.donations),
            1
        );

        data.monthlyReports.forEach(item => {

            const chartItem = document.createElement("div");
            chartItem.className = "chart-item";

            const value = document.createElement("span");
            value.textContent = item.donations;

            const bar = document.createElement("div");
            bar.className = "chart-bar";

            bar.style.height =
                (item.donations / maxDonation * 150) + "px";

            const month = document.createElement("p");
            month.textContent = item.month;

            chartItem.append(value, bar, month);
            chart.appendChild(chartItem);

        });

        // Display report table
        const table = document.getElementById("reportTable");

        table.innerHTML = "";

        data.monthlyReports.forEach(item => {

            const row = document.createElement("tr");

            [
                item.month,
                item.donations,
                item.requests,
                item.status
            ].forEach(value => {

                const cell = document.createElement("td");
                cell.textContent = value;

                row.appendChild(cell);

            });

            table.appendChild(row);

        });

    })
    .catch(error => {
        console.error("Report Error:", error);

        document.getElementById("monthlyChart").textContent =
            "Unable to load report data.";

        document.getElementById("reportTable").innerHTML =
            "<tr><td colspan='4'>Unable to load reports.</td></tr>";
    });