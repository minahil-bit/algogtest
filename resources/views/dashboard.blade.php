@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4 fw-semibold">Dashboard</h2>

        {{-- Summary Cards --}}
        <div class="row" id="summary-section">
            {{-- Summary Cards --}}
            <div class="row g-3 text-center mb-5">
                <div class="col-md-3 d-flex">
                    <div class="card p-4 w-100 h-100 d-flex flex-column justify-content-center align-items-center">
                        <h6>Total Users</h6>
                        <h3 id="total-users">0</h3>
                    </div>
                </div>

                <div class="col-md-3 d-flex">
                    <div class="card p-4 w-100 h-100 d-flex flex-column justify-content-center align-items-center">
                        <h6>Total Orders</h6>
                        <h3 id="total-orders">0</h3>
                    </div>
                </div>

                <div class="col-md-3 d-flex">
                    <div class="card p-4 w-100 h-100 d-flex flex-column justify-content-center align-items-center">
                        <h6>Total Revenue</h6>
                        <h3 id="total-revenue">$0</h3>
                    </div>
                </div>

                <div class="col-md-3 d-flex">
                    <div class="card p-4 w-100 h-100 d-flex flex-column justify-content-center align-items-center">
                        <h6>Avg Order Value</h6>
                        <h3 id="average_order_value">$0</h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- Charts --}}
        <div class="container mt-4">
            <h2 class="mb-4 fw-semibold">Sales Trend</h2>

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body">
                    <canvas id="salesTrendChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card p-4">
                    <h5 class="mb-3">Top 5 Products by Sales</h5>
                    <canvas id="topProductsChart" height="120"></canvas>
                </div>
            </div>
        </div>


    </div>
@endsection


@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function () {
            $.ajax({
                url: '/api/analytics/summary',
                method: 'GET',
                success: function (data) {
                    $('#total-users').text(data.total_users);
                    $('#total-orders').text(data.total_orders);
                    $('#total-revenue').text('$' + data.total_revenue.toFixed(2));
                    $('#average_order_value').text('$' + data.average_order_value.toFixed(2));
                },
                error: function () {
                    console.error('Failed to fetch analytics data.');
                }
            });
            function loadSalesData() {

                $.ajax({
                    url: '/api/analytics/sales-trend',
                    method: 'GET',
                    success: function (data) {


                        const ctx = document.getElementById('salesTrendChart').getContext('2d');

                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: data.labels, // ✅ Use data.labels, not data.map
                                datasets: [{
                                    label: 'Sales Trend (Last 30 Days)',
                                    data: data.values, // ✅ Use data.values
                                    borderColor: 'blue',
                                    backgroundColor: 'rgba(0, 123, 255, 0.2)',
                                    fill: true,
                                    tension: 0.3
                                }]
                            },
                            options: {
                                responsive: true,
                                scales: {
                                    y: { beginAtZero: true }
                                }
                            }
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading sales trend:', error);
                    }
                });
            }

            // Initial load
            loadSalesData();
            function loadTopProducts() {
                $.ajax({
                    url: '/api/analytics/top-products',
                    method: 'GET',
                    success: function (data) {
                        console.log(data); // ✅ { labels: [...], values: [...] }
                        const ctx = document.getElementById('topProductsChart').getContext('2d');
                        // Transform backend array into Chart.js format
                        const labels = data.map(item => item.product_name);
                        const values = data.map(item => item.total_revenue); 
                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Top 5 Products by Sales',
                                    data: values,
                                    backgroundColor: 'rgba(40, 167, 69, 0.7)'
                                }]
                            },
                            options: {
                                responsive: true,
                                scales: {
                                    y: { beginAtZero: true }
                                }
                            }
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading top products:', error);
                    }
                });
            }
            loadTopProducts();
        });
    </script>
@endsection