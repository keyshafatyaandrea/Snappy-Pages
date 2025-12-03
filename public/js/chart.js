$(document).ready(function () {
    let barChart, pieChart;

    function loadChart(url) {
        $.ajax({
            url: url,
            method: 'GET',
            success: function (data) {
                // data semua bulan (object: {1: jumlah, 2: jumlah, dst})
                let labels = Object.keys(data).map(m => 'Bulan ' + m);
                let values = Object.values(data);

                const barCtx = document.getElementById('salesBarChart');
                const pieCtx = document.getElementById('salesPieChart');

                if (barChart) barChart.destroy();
                if (pieChart) pieChart.destroy();

                // Bar chart
                barChart = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Pembelian',
                            data: values,
                            backgroundColor: 'rgba(193, 29, 27, 0.8)', // warna seragam
                            borderRadius: 6,
                            barPercentage: 0.6,
                            categoryPercentage: 0.6
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Pembelian Majalah per Bulan'
                            },
                            legend: { display: false }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1 }
                            }
                        }
                    }
                });

                // Pie chart
                pieChart = new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            backgroundColor: [
                                '#C11D1B', '#FF6384', '#36A2EB', '#FFCE56',
                                '#4BC0C0', '#9966FF', '#FF9F40'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Distribusi Pembelian (Pie Chart)'
                            }
                        }
                    }
                });
            },
            error: function (xhr, status, error) {
                console.error('Gagal ambil data chart:', error);
            }
        });
    }

    // langsung load semua bulan
    loadChart('/admin/reports/sales/chart-data');
});