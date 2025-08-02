<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $report_title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .category-header {
            background-color: #f5f5f5;
            padding: 10px;
            margin: 20px 0 10px 0;
            border: 1px solid #ddd;
            font-weight: bold;
            font-size: 14px;
        }
        .category-summary {
            float: right;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .summary-section {
            margin-top: 30px;
            border-top: 2px solid #333;
            padding-top: 20px;
        }
        .summary-table {
            width: 50%;
            margin: 0 auto;
        }
        .summary-table th {
            background-color: #337ab7;
            color: white;
        }
        .profit-row {
            background-color: #d4edda;
            font-weight: bold;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $report_title }}</h1>
        <p>Generated on: {{ date('Y-m-d H:i:s') }}</p>
    </div>

    <!-- Sales by Category -->
    @if(!empty($categorized_sales))
        @foreach($categorized_sales as $category)
            <div class="category-header clearfix">
                {{ $category['category_name'] }}
                <div class="category-summary">
                    Total Sales: ${{ number_format($category['category_total_sales'], 2) }} | 
                    Total Profit: ${{ number_format($category['category_total_profit'], 2) }} | 
                    Items Sold: {{ $category['category_total_quantity'] }}
                </div>
            </div>
            
            <table>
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
                            <td class="text-right">{{ $product->total_quantity }}</td>
                            <td class="text-right">${{ number_format($product->total_sales, 2) }}</td>
                            <td class="text-right">${{ number_format($product->cost_price ?? 0, 2) }}</td>
                            <td class="text-right">${{ number_format($product->total_profit, 2) }}</td>
                            <td class="text-right">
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
        @endforeach
    @else
        <p style="text-align: center; font-style: italic; margin: 50px 0;">
            No sales data found for the selected period.
        </p>
    @endif

    <!-- Summary Section -->
    <div class="summary-section">
        <h2 style="text-align: center; margin-bottom: 20px;">Sales Summary</h2>
        
        <table class="summary-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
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
                <tr class="profit-row">
                    <td><strong>Sales Profit</strong></td>
                    <td class="text-right"><strong>${{ number_format($total_profit ?? 0, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 50px; text-align: center; font-size: 10px; color: #666;">
        <p>This report was generated automatically by the POS System</p>
    </div>
</body>
</html>