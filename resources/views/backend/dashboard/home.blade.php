@extends('layouts.app')

@section('content')
@php
$currency = setting_by_key("currency");  
if (app()->getLocale() == "es") {
    $Days = ["Domingo","Lunes","Martes","Miércoles","Jueves","Viernes","Sábado"];
    $Months = [1=>"Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio",
               "Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
} else { 
    $Days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
    $Months = [1=>"January","February","March","April","May","June","July",
               "August","September","October","November","December"];
}
@endphp
 <div class="wrapper wrapper-content">
        <div class="row">
            <div class="col-lg-2">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <span class="label label-info pull-right">{{$total_sales_today}}</span>
                        <h5>{{ __('Sales Today') }}</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins">{{$currency}} {{$total_sales_today_amount}}</h1>
                        <div class="stat-percent font-bold text-info">{{$total_sales_today}} <i class="fa fa-level-up"></i></div>
                        <small>{{ __('Total sales') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <span class="label label-info pull-right">{{$total_sales_month}}</span>
                        <h5>{{ __('Monthly Sales') }}</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins">{{$currency}} {{$total_sales_month_amount}}</h1>
                        <div class="stat-percent font-bold text-navy">{{$total_sales_month}} <i class="fa fa-level-up"></i></div>
                        <small>{{ __('New sales') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <span class="label label-primary pull-right">{{ __('Today') }}</span>
                        <h5>{{ __('Visits') }}</h5>
                    </div>
                    <div class="ibox-content">

                        <div class="row">
                            <div class="col-md-6">
                                <h1 class="no-margins">{{ $total_visits_today }}</h1>
                                <div class="font-bold text-navy">{{ $total_visits_today }} <i class="fa fa-level-up"></i> <small>{{ __('Visits today') }}</small></div>
                            </div>
                            <div class="col-md-6">
                                <h1 class="no-margins">{{ $total_visits_month }}</h1>
                                <div class="font-bold text-navy">{{ $total_visits_month }} <i class="fa fa-level-up"></i> <small>{{ __('Visits this month') }}</small></div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>{{ __('Monthly Income') }}</h5>
                        <div class="ibox-tools">
                            <span class="label label-primary">{{ __('Updated') }} {{ date('d/m/Y') }}</span>
                        </div>
                    </div>
                    <div class="ibox-content no-padding">
                        <div class="flot-chart m-t-lg" style="height: 55px;">
                            <div class="flot-chart-content" id="flot-chart1"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8">
                <div class="ibox float-e-margins">
                    <div class="ibox-content">
                        <div>
                                        <span class="pull-right text-right">
                                        <small>{{ __('Average value of sales in the past month in') }}: <strong>{{setting_by_key('country')}}</strong></small>
                                            <br/>
                                            {{ __('All sales') }}: {{$total_sales_all}}
                                        </span>
                            <h1 class="m-b-xs">{{$currency}} {{$total_sales_all_amount}}</h1>
                            <h3 class="font-bold no-margins">
                                {{ __('Half-year sales') }}
                            </h3>
                            <small>{{ __('Sales marketing') }}</small>
                        </div>

                        <div>
                            <canvas id="lineChart" height="70"></canvas>
                        </div>

                        <div class="m-t-md">
                            <small class="pull-right">
                                <i class="fa fa-clock-o"> </i>
                                {{ __('Update on') }} {{date('d.m.Y')}}
                            </small>
                           <small>
                               <strong>{{ __('Analysis of sales') }}:</strong> {{ __('The value has been changed over time, and last month reached a level over') }} {{$currency}}{{$total_sales_month_amount}}.
                           </small>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <span class="label label-warning pull-right">{{ __('Annual') }}</span>
                        <h5>{{ __('Orders') }}</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins">{{$total_orders}}</h1>
                        <div class="stat-percent font-bold text-warning">{{$total_orders_today}} <i class="fa fa-level-up"></i></div>
                        <small>{{ __('New orders') }}</small>
                    </div>
                </div>
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <span class="label label-success pull-right">{{ __('Monthly') }}</span>
                        <h5>{{ __('Visits') }}</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins">{{$total_visits_month}}</h1>
                        <div class="stat-percent font-bold text-success">{{$total_visits_today}} <i class="fa fa-bolt"></i></div>
                        <small>{{ __('Total visits') }}</small>
                    </div>
                </div>
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <span class="label label-success pull-right">{{ __('Monthly') }}</span>
                        <h5>{{ __('Clients') }}</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins">{{$total_customers}}</h1>
                        <div class="stat-percent font-bold text-info">{{$total_customers_today}} <i class="fa fa-level-up"></i></div>
                        <small>{{ __('New clients') }}</small>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">

            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>{{ __('Recent Orders') }}</h5>
                        <div class="ibox-tools">
                            <a class="collapse-link">
                                <i class="fa fa-chevron-up"></i>
                            </a>
                            <a class="close-link">
                                <i class="fa fa-times"></i>
                            </a>
                        </div>
                    </div>
                    <div class="ibox-content">
                        <div class="row">
                            <div class="col-sm-9 m-b-xs">
                                <div data-toggle="buttons" class="btn-group">
                                    <label class="btn btn-sm btn-white"> <input type="radio" id="option1" name="options"> {{ __('Day') }} </label>
                                    <label class="btn btn-sm btn-white active"> <input type="radio" id="option2" name="options"> {{ __('Week') }} </label>
                                    <label class="btn btn-sm btn-white"> <input type="radio" id="option3" name="options"> {{ __('Month') }} </label>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group"><input type="text" placeholder="{{ __('Search') }}" class="input-sm form-control"> <span class="input-group-btn">
                                        <button type="button" class="btn btn-sm btn-primary"> {{ __('Go!') }}</button> </span></div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>{{ __('Order ID') }} </th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Quantity') }}</th>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td>{{$order->id}}</td>
                                    <td>{{$order->customer->name}}</td>
                                    <td>{{$currency}} {{$order->total}}</td>
                                    <td>{{$order->total_items}}</td>
                                    <td>{{$order->created_at}}</td>
                                    <td>
                                        @if($order->status == 1)
                                            <span class="label label-primary">{{ __('Enabled') }}</span>
                                        @else
                                            <span class="label label-danger">{{ __('Disabled') }}</span>
                                        @endif
                                    </td>
                                    <td><a href="{{url('orders/view/'.$order->id)}}" class="btn btn-primary btn-xs">{{ __('View') }}</a></td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/plugins/chartJs/Chart.min.js') }}"></script>
    <script src="{{ asset('js/plugins/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('js/plugins/flot/jquery.flot.tooltip.min.js') }}"></script>
    <script src="{{ asset('js/plugins/flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('js/plugins/flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ asset('js/plugins/flot/jquery.flot.time.js') }}"></script>
    <script src="{{ asset('js/plugins/flot/jquery.flot.spline.js') }}"></script>
    <script>
        $(document).ready(function() {
            var d1 = [[1262304000000, 6], [1264982400000, 3057], [1267401600000, 20434], [1270080000000, 31982], [1272672000000, 26602], [1275350400000, 27826], [1277942400000, 24302], [1280620800000, 24237], [1283299200000, 21004], [1285891200000, 12144], [1288569600000, 10577], [1291161600000, 10295]];
            var d2 = [[1262304000000, 5], [1264982400000, 200], [1267401600000, 1605], [1270080000000, 6129], [1272672000000, 11643], [1275350400000, 19055], [1277942400000, 30062], [1280620800000, 39197], [1283299200000, 37000], [1285891200000, 27000], [1288569600000, 21000], [1291161600000, 17000]];

            var data1 = [
                @foreach($orders_chart as $order)
                    @if($loop->last)
                        { period: '{{$order->month}}', iphone: {{$order->total}} }
                    @else
                        { period: '{{$order->month}}', iphone: {{$order->total}} },
                    @endif
                @endforeach
            ];

            var data2 = [
                { label: "{{ __('Sales') }}",  data: {{$total_sales_all}}, color: "#d3d3d3"},
                { label: "{{ __('Orders') }}",  data: {{$total_orders}}, color: "#bababa"}
            ];

            var chartUsersOptions = {
                series: {
                    splines: {
                        show: true,
                        tension: 0.4,
                        lineWidth: 1,
                        fill: 0.4
                    },
                },
                grid: {
                    tickColor: "#d5d5d5",
                    borderWidth: 1,
                    color: '#d5d5d5',
                    hoverable: true,
                    clickable: true
                },
                tooltip: true,
                tooltipOpts: {
                    content: "{{ __('Sales') }}: %x, %y"
                },
                xaxis: {
                    mode: "time",
                    tickSize: [3, "month"],
                    tickLength: 0,
                    axisLabel: "Date",
                    axisLabelUseCanvas: true,
                    axisLabelFontSizePixels: 12,
                    axisLabelFontFamily: 'Arial',
                    axisLabelPadding: 10,
                    color: "#d5d5d5"
                },
                yaxis: {
                    color: "#d5d5d5",
                    tickSize: 100
                },
                colors: ["#1ab394"],
            };

            function gd(year, month, day) {
                return new Date(year, month - 1, day).getTime();
            }

            var lineData = {
                labels: [@foreach($orders_chart as $order) "{{$order->month}}", @endforeach],
                datasets: [
                    {
                        label: "{{ __('Sales') }}",
                        backgroundColor: "rgba(26,179,148,0.5)",
                        borderColor: "rgba(26,179,148,0.7)",
                        pointBackgroundColor: "rgba(26,179,148,1)",
                        pointBorderColor: "#fff",
                        data: [@foreach($orders_chart as $order) {{$order->total}}, @endforeach]
                    },
                    {
                        label: "{{ __('Orders') }}",
                        backgroundColor: "rgba(220,220,220,0.5)",
                        borderColor: "rgba(220,220,220,1)",
                        pointBackgroundColor: "rgba(220,220,220,1)",
                        pointBorderColor: "#fff",
                        data: [@foreach($orders_chart as $order) {{$order->count}}, @endforeach]
                    }
                ]
            };

            var lineOptions = {
                responsive: true
            };


            var ctx = document.getElementById("lineChart").getContext("2d");
            new Chart(ctx, {type: 'line', data: lineData, options:lineOptions});

            $.plot($("#flot-chart1"), [d1, d2], chartUsersOptions);
        });
    </script>
@endsection