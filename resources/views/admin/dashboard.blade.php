@extends('templates.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-danger mb-4">Welcome to Admin Dashboard</h2>
    <p>Hello {{ auth()->user()->first_name }}, you are logged in as <strong>{{ auth()->user()->role }}</strong>.</p>

    <!-- Stats Cards -->
    <div class="row mt-4">
        <!-- Card User -->
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.users') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">User Data</h5>
                        <h3>{{ \App\Models\User::where('role','user')->count() }}</h3>
                        <p class="text-muted">Manage users</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Magazine -->
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.magazines.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Magazine Data</h5>
                        <h3>{{ \App\Models\Magazine::count() }}</h3>
                        <p class="text-muted">Manage magazines</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Transaction -->
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.transactions') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Transaction Data</h5>
                        <h3>{{ \App\Models\Transaction::count() }}</h3>
                        <p class="text-muted">Manage transactions</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Category -->
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.categories.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Category Data</h5>
                        <h3>{{ \App\Models\Category::count() }}</h3>
                        <p class="text-muted">Manage categories</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

<!-- Charts Section -->
<div class="row mt-5">
    <div class="col-12">
        <h4 class="fw-bold text-danger mb-4">Magazine Purchase Statistics</h4>
        
        <div class="row">
            <!-- Chart 1: Transactions per Month -->
            <div class="col-md-8 mb-4 mb-md-0">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-4">Monthly Purchase Transactions</h5>
                        <div style="position: relative; height: 300px;">
                            <canvas id="transactionsChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart 2: Distribution -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-4">Purchase Distribution</h5>
                        <div style="position: relative; height: 300px;">
                            <canvas id="distributionChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
@endsection

@push('scripts')
<script>
$(function() {
    let labelBar = [];
    let dataBar = [];
    let labelPie = [];
    let dataPie = [];
    
    // Get data for Bar chart (transactions per month)
    $.ajax({
        url: "{{ route('reports.sales.chart-data') }}",
        method: "GET",
        data: {
            year: {{ date('Y') }},
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            console.log('Bar chart data:', response);
            labelBar = response.months || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            dataBar = response.transaction_data || Array(12).fill(0);
            
            // Render Bar Chart
            renderBarChart();
        },
        error: function(err) {
            console.error('Failed to fetch data for Bar chart:', err);
            labelBar = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            dataBar = Array(12).fill(0);
            renderBarChart();
        }
    });

    // Get data for Pie chart (transaction status distribution)
    $.ajax({
        url: "{{ route('reports.sales.chart-data') }}?type=status",
        method: "GET",
        success: function(response) {
            console.log('Pie chart data:', response);
            
            // If status-specific endpoint doesn't exist, use general transaction data
            if (response.labels && response.data) {
                labelPie = response.labels;
                dataPie = response.data;
            } else {
                // Fallback data: count transactions by status
                labelPie = ['Success', 'Pending', 'Failed'];
                dataPie = [
                    {{ \App\Models\Transaction::where('payment_status', 'success')->count() }},
                    {{ \App\Models\Transaction::where('payment_status', 'pending')->count() }},
                    {{ \App\Models\Transaction::where('payment_status', 'failed')->count() }}
                ];
            }
            // Render Pie Chart
            renderPieChart();
        },
        error: function(err) {
            console.error('Failed to fetch data for Pie chart:', err);
            labelPie = ['Success', 'Pending', 'Failed'];
            dataPie = [
                {{ \App\Models\Transaction::where('payment_status', 'success')->count() }},
                {{ \App\Models\Transaction::where('payment_status', 'pending')->count() }},
                {{ \App\Models\Transaction::where('payment_status', 'failed')->count() }}
            ];
            renderPieChart();
        }
    });

    // Function for Bar Chart
    function renderBarChart() {
        const ctx = document.getElementById('transactionsChart');
        
        // Remove old chart if exists
        if (window.myBarChart) {
            window.myBarChart.destroy();
        }
        
        window.myBarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelBar,
                datasets: [{
                    label: 'Number of Transactions',
                    data: dataBar,
                    backgroundColor: '#C11D1B',
                    borderColor: '#A01816',
                    borderWidth: 1,
                    borderRadius: 5,
                    barPercentage: 0.6, // Bar width (60%)
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: true,
                            color: 'rgba(0,0,0,0.05)'
                        },
                        ticks: {
                            stepSize: 1, // Step 1 per transaction
                            callback: function(value) {
                                return Number.isInteger(value) ? value : '';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    // Function for Pie Chart
    function renderPieChart() {
        const ctx2 = document.getElementById('distributionChart');
        
        // Remove old chart if exists
        if (window.myPieChart) {
            window.myPieChart.destroy();
        }
        
        window.myPieChart = new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: labelPie,
                datasets: [{
                    data: dataPie,
                    backgroundColor: [
                        '#C11D1B', // Red for success
                        '#FFC107', // Yellow for pending
                        '#6C757D'  // Gray for failed
                    ],
                    borderWidth: 1,
                    borderColor: '#fff',
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.raw || 0;
                                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                let percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush