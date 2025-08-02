@extends('layouts.app')

@section('content')

 <div class="row wrapper border-bottom white-bg page-heading">
                <div class="col-lg-10">
                    <h2>@lang('common.products') </h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{url('')}}">@lang('common.home')</a>
                        </li>
                     
                        <li class="active">
                            <strong>@lang('common.products')</strong>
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
                        <h5>@lang('common.products') </h5>
                        <div class="ibox-tools">
						<a href="{{ url('products/create') }}" class="btn btn-primary btn-xs">@lang('common.add_new')</a>
						
                            <a class="collapse-link">
                                <i class="fa fa-chevron-up"></i>
                            </a>
							
                          
                           
                        </div>
                    </div>
                    <div class="ibox-content">

                        <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" >
					
					 <thead>
                        <tr>
                            <th>#</th>
                            <th>Photo</th>
                            <th>@lang('common.name')</th>
                            <th>Barcode</th>
                            <th>Cost Price</th>
                            <th>Sales Price</th>
                            <th>Quantity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($products as $key => $product)
                        <tr class="gradeX">
                            <td>{{ $products->firstItem() + $key }}</td>
                            <td><img width="100px" src="{{url('uploads/products/thumb/' .$product->id . '.jpg')}}"></td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->barcode }}</td>
                            <td>
                                @php
                                    $prices = json_decode($product->prices, true) ?: [];
                                    $costPrice = isset($prices['cost']) ? number_format($prices['cost'], 2) : '0.00';
                                @endphp
                                ${{ $costPrice }}
                            </td>
                            <td>
                                @php
                                    $salesPrice = isset($prices[0]) ? number_format($prices[0], 2) : '0.00';
                                @endphp
                                ${{ $salesPrice }}
                            </td>
                            <td>{{ $product->quantity }}</td>
                            <td>
                                <form id="delete-product" action="{{ url('products/' . $product->id) }}" method="POST" class="form-inline">
                                    <input type="hidden" name="_method" value="delete">
                                    {{ csrf_field() }}
                                    <input type="submit" value="@lang('common.delete')" class="btn btn-danger btn-xs pull-right btn-delete">
                                </form>
                                <a href="{{ url('products/adjust/' . $product->id) }}" class="btn btn-warning btn-xs pull-right" style="margin-right: 5px;"><i class="fa fa-balance-scale"></i> Adjust</a>
                                <a href="{{ url('products/' . $product->id . '/edit') }}" class="btn btn-primary btn-xs pull-right" style="margin-right: 5px;"><i class="fa fa-pencil-square-o"> </i> </a>
                            </td>
                        </tr>
                    @empty
                        <tr> 
						  <td colspan="8">
								  @lang('common.no_record_found')
									
                                </td>
								</tr>
                    @endforelse
						<tr> 
						  <td colspan="8">
						{!! $products->render() !!}
						</td>
								</tr>
                    </tbody>
					
					
                    </table>
                        </div>

                    </div>
                </div>
            </div>
            </div>
           
        </div>
   
@endsection
