<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Category;
use DB;
use PDF;
use Illuminate\Http\Request;

class SalesAnalysisController extends Controller
{
    /**
     * Sales Analysis Report by Category with Payment Methods
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $form = $request->all();
        $data['input'] = $form;
        $date_range = $request->input('date_range'); 
        $start = $request->input('start');
        $end = $request->input('end');
        $userId = $request->input('user_id');
        
        // Build date filter query
        $dateFilter = "";
        $title = "All Time";
        
        if($date_range == "today") {
            $dateFilter = "AND DATE(s.created_at) = CURDATE()";
            $title = "Today";
        }
        if($date_range == "current_week") {
            $dateFilter = "AND s.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            $title = "Current Week";
        }
        if($date_range == "current_month") {
            $dateFilter = "AND MONTH(s.created_at) = MONTH(NOW()) AND YEAR(s.created_at) = YEAR(NOW())";
            $title = "Current Month";
        }
        if($date_range == "custom_date" && !empty($start) && !empty($end)) {
            $dateFilter = "AND DATE(s.created_at) BETWEEN '" . date('Y-m-d', strtotime($start)) . "' AND '" . date('Y-m-d', strtotime($end)) . "'";
            $title = date('Y-m-d', strtotime($start)) . " to " . date('Y-m-d', strtotime($end));
        }
        
        // Build user filter
        $userFilter = "";
        if ($userId) {
            $userFilter = " AND s.cashier_id = " . intval($userId);
        }

        // Get sales data grouped by category
        $salesByCategory = DB::select("
            SELECT 
                c.name as category_name,
                c.id as category_id,
                p.id as product_id,
                p.name as product_name,
                p.cost_price,
                SUM(si.quantity) as total_quantity,
                SUM(si.price * si.quantity) as total_sales,
                SUM((si.price - COALESCE(p.cost_price, 0)) * si.quantity) as total_profit
            FROM sale_items si
            JOIN sales s ON si.sale_id = s.id
            JOIN products p ON si.product_id = p.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE s.status = 1 $dateFilter $userFilter
            GROUP BY c.id, p.id
            ORDER BY c.name ASC, total_sales DESC
        ");
        
        // Group products by category
        $categorizedSales = [];
        foreach($salesByCategory as $sale) {
            $categoryName = $sale->category_name ?: 'Uncategorized';
            if (!isset($categorizedSales[$categoryName])) {
                $categorizedSales[$categoryName] = [
                    'category_name' => $categoryName,
                    'products' => [],
                    'category_total_sales' => 0,
                    'category_total_profit' => 0,
                    'category_total_quantity' => 0
                ];
            }
            
            $categorizedSales[$categoryName]['products'][] = $sale;
            $categorizedSales[$categoryName]['category_total_sales'] += $sale->total_sales;
            $categorizedSales[$categoryName]['category_total_profit'] += $sale->total_profit;
            $categorizedSales[$categoryName]['category_total_quantity'] += $sale->total_quantity;
        }
        
        // Get payment method totals
        $paymentTotals = DB::select("
            SELECT 
                s.payment_with,
                COUNT(*) as transaction_count,
                SUM(s.amount) as total_amount
            FROM sales s
            WHERE s.status = 1 $dateFilter $userFilter
            GROUP BY s.payment_with
        ");
        
        // Get overall totals
        $overallTotals = DB::select("
            SELECT 
                COUNT(*) as total_transactions,
                SUM(s.amount) as total_sales,
                SUM(s.discount) as total_discount,
                SUM(s.vat) as total_vat
            FROM sales s
            WHERE s.status = 1 $dateFilter $userFilter
        ")[0];
        
        // Calculate total profit
        $totalProfit = DB::select("
            SELECT 
                SUM((si.price - COALESCE(p.cost_price, 0)) * si.quantity) as total_profit
            FROM sale_items si
            JOIN sales s ON si.sale_id = s.id
            JOIN products p ON si.product_id = p.id
            WHERE s.status = 1 $dateFilter $userFilter
        ")[0]->total_profit ?? 0;
        
        // Organize payment data
        $payments = [
            'cash' => 0,
            'card' => 0,
            'pos' => 0,
            'transfer' => 0
        ];
        
        foreach($paymentTotals as $payment) {
            if ($payment->payment_with == 'cash') {
                $payments['cash'] = $payment->total_amount;
            } elseif ($payment->payment_with == 'card') {
                $payments['pos'] = $payment->total_amount; // Assuming card = POS
            }
            // Note: Transfer payments might need to be added to the database enum
        }
        
        $data['categorized_sales'] = $categorizedSales;
        $data['payment_totals'] = $payments;
        $data['overall_totals'] = $overallTotals;
        $data['total_profit'] = $totalProfit;
        $data['title'] = $title;
        
        // Get all users for dropdown
        $users = DB::table('users')->select('id', 'name')->get();
        $data['users'] = $users;
        $data['selectedUser'] = $userId;

        // PDF generation
        if(!empty($_GET['pdf'])) { 
            $data['report_title'] = "Sales Analysis Report ($title)";
            $pdf = PDF::loadView('backend.reports.sales_analysis_pdf', $data);
            return $pdf->download('sales_analysis.pdf');
        }
        
        return view('backend.reports.sales_analysis', $data);
    }
}
