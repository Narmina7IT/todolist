//create status chart
new Chart(document.getElementById('statusChart'), {
    type: 'bar',
    data: {
        labels: chartData.statusLabels,
        datasets: [{
            label: 'Number of Tasks',
            data: chartData.statusData
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});

//create category chart
new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: chartData.categoryLabels,
        datasets: [{
            label: 'Number of Tasks',
            data: chartData.categoryData
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});

//create priority chart
new Chart(document.getElementById('priorityChart'), {
    type: 'bar',
    data: {
        labels: chartData.priorityLabels,
        datasets: [{
            label: 'Number of Tasks',
            data: chartData.priorityData
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
