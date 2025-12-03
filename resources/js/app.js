import './bootstrap';
import Chart from 'chart.js/auto';
import axios from 'axios';

const ctx = document.getElementById('salesChart');
if (ctx) {
    axios.get('/admin/reports/sales/chart-data')
        .then(res => {
            const data = res.data;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: Object.keys(data).map(m => 'Bulan ' + m),
                    datasets: [{
                        label: 'Jumlah Pembelian',
                        data: Object.values(data),
                        backgroundColor: '#C11D1B'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        title: { display: true, text: 'Pembelian Majalah per Bulan' }
                    }
                }
            });
        });
}