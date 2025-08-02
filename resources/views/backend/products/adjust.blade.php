@extends('layouts.app')

@section('content')

 <div class="row wrapper border-bottom white-bg page-heading">
                <div class="col-lg-10">
                    <h2>@lang('common.products') </h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{url('')}}">@lang('common.home')</a>
                        </li>
                        <li>
                            <a href="{{url('products')}}">@lang('common.products')</a>
                        </li>
                        <li class="active">
                            <strong>Adjust Product Quantity</strong>
                        </li>
                    </ol>
                </div>
                <div class="col-lg-2">

                </div>
            </div>
        <div class="wrapper wrapper-content animated fadeInRight">
            <div class="row">
                <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Adjust Product: {{ $product->name }}</h5>
                        <div class="ibox-tools">
                            <a class="collapse-link">
                                <i class="fa fa-chevron-up"></i>
                            </a>
                        </div>
                    </div>
                    <div class="ibox-content">
                        <form class="form-horizontal" method="POST" action="{{ url('products/adjust/' . $product->id) }}">
                            {{ csrf_field() }}

                            <div class="form-group">
                                <label class="col-sm-2 control-label">Product Name</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $product->name }}</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label">Barcode</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="barcode" value="{{ $product->barcode }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label">Current Quantity</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $product->quantity }}</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label">New Quantity</label>
                                <div class="col-sm-10">
                                    <input type="number" class="form-control" name="quantity" value="{{ $product->quantity }}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cost Price</label>
                                <div class="col-sm-10">
                                    @php
                                        $prices = json_decode($product->prices, true) ?: [];
                                        $costPrice = isset($prices['cost']) ? $prices['cost'] : '0.00';
                                    @endphp
                                    <div class="input-group">
                                        <span class="input-group-addon">$</span>
                                        <input type="number" step="0.01" class="form-control" name="cost_price" value="{{ $costPrice }}" placeholder="0.00">
                                    </div>
                                    <small class="help-block">The price you paid for this product</small>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label">Sales Price</label>
                                <div class="col-sm-10">
                                    @php
                                        $salesPrice = isset($prices[0]) ? $prices[0] : '0.00';
                                    @endphp
                                    <div class="input-group">
                                        <span class="input-group-addon">$</span>
                                        <input type="number" step="0.01" class="form-control" name="sales_price" value="{{ $salesPrice }}" placeholder="0.00">
                                    </div>
                                    <small class="help-block">The price customers pay for this product</small>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-4 col-sm-offset-2">
                                    <a href="{{ url('products') }}" class="btn btn-white">Cancel</a>
                                    <button class="btn btn-primary" type="submit">Save changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            </div>
           
        </div>
   
@endsection