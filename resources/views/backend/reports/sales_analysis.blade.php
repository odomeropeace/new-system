@extends('layouts.app')

@section('content')

<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>@lang('common.reports') - Sales Analysis</h2>
        <ol class="breadcrumb">
            <li>
                <a href="{{url('')}}">@lang('common.home')</a>
            </li>
            <li>
                <a href="{{url('reports/sales')}}">@lang('common.reports')</a>
            </li>
            <li class="active">
                <strong>Sales Analysis</strong>
            </li>
        </ol>
    </div>
    <div class="col-lg-2">
        <div class="title-action">
            <a href="{{url('reports/sales-analysis?pdf=yes')}}" class="btn btn-primary">Download PDF</a>
        </div>
    </div>
</div>

<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Sales Analysis Report - {{ $title }}</h5>
                    <div class="ibox-tools">
                        <a class="collapse-link">
                            <i class="fa fa-chevron-up"></i>
                        </a>
                    </div>
                </div>
                <div class="ibox-content">
                    <!-- Date Filter Form -->
                    <form method="GET" action="{{ url('reports/sales-analysis') }}" class="form-horizontal">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Date Range</label>
                                    <select name="date_range" class="form-control" onchange="toggleCustomDate()">
                                        <option value="" {{ empty($input['date_range']) ? 'selected' : '' }}>All Time</option>
                                        <option value="today" {{ isset($input['date_range']) && $input['date_range'] == 'today' ? 'selected' : '' }}>Today</option>
                                        <option value="current_week" {{ isset($input['date_range']) && $input['date_range'] == 'current_week' ? 'selected' : '' }}>Current Week</option>
                                        <option value="current_month" {{ isset($input['date_range']) && $input['date_range'] == 'current_month' ? 'selected' : '' }}>Current Month</option>
                                        <option value="custom_date" {{ isset($input['date_range']) && $input['date_range'] == 'custom_date' ? 'selected' : '' }}>Custom Date</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3" id="start_date_div" style="display: {{ isset($input['date_range']) && $input['date_range'] == 'custom_date' ? 'block' : 'none' }};">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" name="start" class="form-control" value="{{ $input['start'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-3" id="end_date_div" style="display: {{ isset($input['date_range']) && $input['date_range'] == 'custom_date' ? 'block' : 'none' }};">
                                <div class="form-group">
                                    <label>End Date</label>
                                    <input type="date" name="end" class="form-control" value="{{ $input['end'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>User/Cashier</label>
                                    <select name="user_id" class="form-control">
                                        <option value="">All Users</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ $selectedUser == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary form-control">Filter</button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <hr>

                    <!-- Sales by Category -->
                    @if(!empty($categorized_sales))
                        @foreach($categorized_sales as $category)
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" href="#category-{{ $category['category_name'] }}">
                                            <strong>{{ $category['category_name'] }}</strong>
                                            <span class="pull-right">
                                                Total Sales: ${{ number_format($category['category_total_sales'], 2) }} | 
                                                Total Profit: ${{ number_format($category['category_total_profit'], 2) }} | 
                                                Items Sold: {{ $category['category_total_quantity'] }}
                                            </span>
                                        </a>
                                    </h4>
                                </div>
                                <div id="category-{{ $category['category_name'] }}" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Product Name</th>
                                                        <th>Quantity Sold</th>
                                                        <th>Total Sales</th>
                                                        <th>Cost Price</th>
                                                        <th>Profit</th>
                                                        <th>Profit Margin</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($category['products'] as $product)
                                                        <tr>
                                                            <td>{{ $product->product_name }}</td>
                                                            <td>{{ $product->total_quantity }}</td>
                                                            <td>${{ number_format($product->total_sales, 2) }}</td>
                                                            <td>${{ number_format($product->cost_price ?? 0, 2) }}</td>
                                                            <td>${{ number_format($product->total_profit, 2) }}</td>
                                                            <td>
                                                                @if($product->total_sales > 0)
                                                                    {{ number_format(($product->total_profit / $product->total_sales) * 100, 1) }}%
                                                                @else
                                                                    0%
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> No sales data found for the selected period.
                        </div>
                    @endif

                    <hr>

                    <!-- Summary Section -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <h3 class="panel-title"><strong>Sales Summary</strong></h3>
                                </div>
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td><strong>Total Sales</strong></td>
                                                    <td class="text-right">${{ number_format($overall_totals->total_sales ?? 0, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total Money Received (Cash)</strong></td>
                                                    <td class="text-right">${{ number_format($payment_totals['cash'] ?? 0, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total Money Received (POS/Card)</strong></td>
                                                    <td class="text-right">${{ number_format($payment_totals['pos'] ?? 0, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total Money Received (Transfer)</strong></td>
                                                    <td class="text-right">${{ number_format($payment_totals['transfer'] ?? 0, 2) }}</td>
                                                </tr>
                                                <tr class="success">
                                                    <td><strong>Sales Profit</strong></td>
                                                    <td class="text-right"><strong>${{ number_format($total_profit ?? 0, 2) }}</strong></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <h4>Payment Method Breakdown</h4>
                                                </div>
                                                <div class="panel-body">
                                                    <canvas id="paymentChart" width="300" height="200"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleCustomDate() {
    var dateRange = document.querySelector('select[name="date_range"]').value;
    var startDiv = document.getElementById('start_date_div');
    var endDiv = document.getElementById('end_date_div');
    
    if (dateRange === 'custom_date') {
        startDiv.style.display = 'block';
        endDiv.style.display = 'block';
    } else {
        startDiv.style.display = 'none';
        endDiv.style.display = 'none';
    }
}

// Payment Method Chart
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('paymentChart').getContext('2d');
    var paymentData = {
        labels: ['Cash', 'POS/Card', 'Transfer'],
        datasets: [{
            data: [
                {{ $payment_totals['cash'] ?? 0 }},
                {{ $payment_totals['pos'] ?? 0 }},
                {{ $payment_totals['transfer'] ?? 0 }}
            ],
            backgroundColor: [
                '#1f77b4',
                '#ff7f0e',
                '#2ca02c'
            ]
        }]
    };
    
    // Simple pie chart implementation (you can replace with Chart.js if available)
    var total = paymentData.datasets[0].data.reduce((a, b) => a + b, 0);
    if (total > 0) {
        var canvas = document.getElementById('paymentChart');
        var context = canvas.getContext('2d');
        var centerX = canvas.width / 2;
        var centerY = canvas.height / 2;
        var radius = 80;
        
        var currentAngle = 0;
        for (var i = 0; i < paymentData.datasets[0].data.length; i++) {
            var sliceAngle = (paymentData.datasets[0].data[i] / total) * 2 * Math.PI;
            
            context.beginPath();
            context.arc(centerX, centerY, radius, currentAngle, currentAngle + sliceAngle);
            context.lineTo(centerX, centerY);
            context.fillStyle = paymentData.datasets[0].backgroundColor[i];
            context.fill();
            
            currentAngle += sliceAngle;
        }
        
        // Add legend
        var legendY = 20;
        for (var i = 0; i < paymentData.labels.length; i++) {
            context.fillStyle = paymentData.datasets[0].backgroundColor[i];
            context.fillRect(10, legendY, 15, 15);
            context.fillStyle = '#000';
            context.font = '12px Arial';
            context.fillText(paymentData.labels[i] + ': $' + paymentData.datasets[0].data[i].toFixed(2), 30, legendY + 12);
            legendY += 25;
        }
    }
});
</script>

@endsection