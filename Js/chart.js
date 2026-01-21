document.addEventListener('DOMContentLoaded', () => {
    // Fetch existing weight data from backend and populate chart
    let weightData = [];
    let goalData = [];
    const ctx = document.getElementById('weightChart').getContext('2d');

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [], // Placeholder for week labels
            datasets: [{
                label: 'Weight',
                data: weightData,
                borderColor: 'blue',
                fill: false
            }, {
                label: 'Goal',
                data: goalData,
                borderColor: 'red',
                borderDash: [5, 5],
                fill: false //avoid filled color under the line 
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    min: 0,
                    max: 200, // Set Y-axis range from 0 to 200
                    ticks: {
                        stepSize: 10,
                    }
                }
            }
        }
    });

    // Update chart data when the page loads
    fetch('get_data.php')
    .then(response => {
        return response.text(); // Get response as text first
    })
    .then(text => {
        console.log(text); // Log the raw response
        const data = JSON.parse(text); // Parse the text as JSON
        console.log(data); // Log the parsed JSON

        const formattedLabels = data.weeks.length > 0 ? data.weeks : [];
        chart.data.labels = formattedLabels;
        chart.data.datasets[0].data = data.weights;
        const goalValue = data.goal !== null ? data.goal : 0; // Handle null goal value
        chart.data.datasets[1].data = Array(data.weights.length).fill(goalValue);
        chart.update();//refresh the chart
    })
    .catch(error => {
        console.error('Error fetching data:', error);
    });

});

function removeGoal() {
    fetch('remove_goal.php')
        .then(response => response.text())
        .then(message => {
            alert(message);
            location.reload(); // Reload page to clear chart data
        })
        .catch(error => {
            console.error('Error removing goal:', error);
        });
}


