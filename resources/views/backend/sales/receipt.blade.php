<div class="body">

<?php $currency =  setting_by_key("currency"); ?>
     <div class="page" >
<table width="90%" cellpadding="5" class="tableS" cellspacing="5" style="font-family: Verdana, Geneva, sans-serif; font-size: 11.5px !important;margin-left:auto;margin-right:auto;margin-top:10px" >
 <tr>
    <td colspan="2" style="text-align:center" class="noborder"><img src="{{url('uploads/logo.jpg')}}" width="180" alt="PRA"></td>
 </tr>
</table>

<table width="90%" cellpadding="5" class="tableS" cellspacing="5" style="font-family: Verdana, Geneva, sans-serif; font-size: 11.5px !important;margin-left:auto;margin-right:auto;border-bottom:1px dashed #ccc;margin-bottom:5px;">
    <thead>
 <tr>
    <td colspan="3" class="noborder"><strong>@lang('slip.date'):</strong> <?php echo date('d M, Y'); ?></td>
    <td colspan="3" class="noborder" align="right"><strong>@lang('slip.time'):</strong> <?php echo date('h:i A'); ?></td>
 </tr>
 <tr>
    <td class="noborder" colspan="5" style="text-align:center;font-size:12px;"><strong>@lang('slip.invoice_no'):</strong> {{ $sale->invoice_no }}</td>
 </tr>
 <tr style="border-bottom:1px solid #ddd;background-color:#f9f9f9;">
    <td width="8%"><strong>@lang('slip.s_no')</strong></td>
    <td width="52%"><strong>@lang('slip.menu')</strong></td>
    <td id="kitchenph" width="15%"><strong>@lang('slip.unit_price')</strong></td>
    <td width="10%"><strong>@lang('slip.qty')</strong></td>
    <td id="kitchentotalh" width="15%"><strong>@lang('slip.total')</strong></td>
 </tr>
</thead>

    <?php $i=1; ?>
    @foreach($sale->items as $item)
        <?php
        if($i%35==0) {
            //$page_break = "page-break-after: always;";
            ?>
            <tr height colspan="5" class="tableStyle">
                <td>
                    <table width="90%" cellpadding="5" class="tableS" cellspacing="5" style="margin-left:auto;margin-right:auto">
                        <tr></tr>
                    </table>
                </td>
            </tr>
            <!-- $page_break = "page-break-after: always;"; -->
            <?php
        }
        ?>
        <tr style="border-bottom:1px dotted #eee;">
            <td width="8%"><?php echo $i; ?></td>
            <td width="52%">{{ $item->product->name }} ({{$item->size}})</td>
            <td class="kitchen" width="15%"><?php echo $currency; ?>{{$item->price}}</td>
            <td width="10%">{{ $item->quantity }}</td>
            <td class="kitchen" width="15%" style="text-align:right;"><?php echo $currency; ?>{{ number_format($item->quantity * $item->price,2) }}</td>
        </tr>
        <?php $i++;  ?>
    @endforeach
</table>

<table style="page-break-inside:avoid;font-family: Verdana, Geneva, sans-serif; font-size: 11.5px !important;margin-left:auto;margin-right:auto;margin-top:10px;border-top:1px dashed #ccc;" width="90%" cellpadding="5" class="tableS kitchen" cellspacing="5" id="kitchen">
 <tr>
    <td colspan="3" style="text-align:right;padding-right:10px;"><strong>@lang('slip.tax'):</strong></td>
    <td><strong></strong></td>
    <td class="grandtotalFont" style="text-align:right;"><strong><?php echo $currency; ?>{{number_format($sale->vat,2)}}</strong></td>
 </tr> 
 
 @if($sale->discount > 0 and !empty($sale->discount))
  <tr>
    <td colspan="3" style="text-align:right;padding-right:10px;"><strong>@lang('slip.discount'):</strong></td>
    <td><strong></strong></td>
    <td class="grandtotalFont" style="text-align:right;"><strong><?php echo $currency; ?>{{number_format($sale->discount,2)}}</strong></td>
 </tr>  
 @endif
 
 <tr>
    <td colspan="3" style="text-align:right;padding-right:10px;"><strong>@lang('slip.total_given'):</strong></td>
    <td><strong></strong></td>
    <td class="grandtotalFont" style="text-align:right;"><strong><?php echo $currency; ?>{{number_format($sale->total_given,2)}}</strong></td>
 </tr> 
 
 <tr style="background-color:#f9f9f9;">
    <td colspan="3" style="text-align:right;padding-right:10px;"><strong>@lang('slip.payment_with'):</strong></td>
    <td><strong></strong></td>
    <td class="grandtotalFont" style="text-align:right;font-weight:bold;font-size:12px;"><strong><?php 
if($sale->payment_with == "Cash") { 
    echo "Cash"; 
} elseif($sale->payment_with == "Card/POS") { 
    echo "Card/POS"; 
} elseif($sale->payment_with == "Transfer") { 
    echo "Transfer"; 
} else {
    echo $sale->payment_with;
} 
?></strong></td>
 </tr>
 
 <tr style="border-top:1px solid #ddd;border-bottom:1px solid #ddd;">
    <td colspan="3" style="text-align:right;padding-right:10px;"><strong>@lang('slip.grand_total'):</strong></td>
    <td><strong></strong></td>
    <td class="grandtotalFont" style="text-align:right;font-weight:bold;font-size:14px;"><strong><?php echo $currency; ?>{{number_format($sale->subtotal - $sale->discount + $sale->vat,2)}}</strong></td>
 </tr>   

 <tr>
    <td colspan="5" style="text-align:center;padding-top:15px;padding-bottom:5px;">
    <strong>@lang('slip.thanks_visting')</strong><br>
    {{setting_by_key('title')}}<br>
    {{setting_by_key('address')}}<br>
    {{setting_by_key('phone')}}
    </td>
 </tr>  
</table>
    

</div>

</div>
<div style="text-align:center;margin-top:20px;margin-bottom:20px;">
    <input type="button" id="pr" value="Print Receipt" onclick="printpage()" class="btn btn-success btn-lg" style="margin-right:10px;" /> 
    <a class="btn btn-primary" href="{{url('sales/create')}}">@lang('slip.back')</a>
</div>

</center>
 

  
       
    
    

  
       
    
    


<script type="text/javascript">
    function printpage() {
        //Get the print button and put it into a variable
        var printButton = document.getElementById("pr");
       // var printButtonk = document.getElementById("prK");
        //Set the print button visibility to 'hidden' 
       // printButton.style.visibility = 'hidden';
       // printButtonk.style.visibility = 'hidden';
        document.title = "";
        document.URL   = "";
        
        //Print the page content
        window.print()
        //Set the print button to 'visible' again 
        //[Delete this line if you want it to stay hidden after printing]
        printButton.style.visibility = 'visible';
       // printButtonk.style.visibility = 'visible';
        
        
    }
</script>

<script type="text/javascript">
    function printpageK() {
        //Get the print button and put it into a variable
        var printButton = document.getElementById("pr");
        //var printButtonk = document.getElementById("prK");
        var kitchen = document.getElementsByClassName("kitchen");
        //Set the print button visibility to 'hidden' 
        for(var i = 0; i < kitchen.length; i++){
            kitchen[i].style.visibility = "hidden"; 
        }
        //printButton.style.visibility = 'hidden';
        //printButtonk.style.visibility = 'hidden';
        
        document.title = "";
        document.URL   = "";
        
        //Print the page content
        window.print()
        //Set the print button to 'visible' again 
        //[Delete this line if you want it to stay hidden after printing]
        printButton.style.visibility = 'visible';
       // printButtonk.style.visibility = 'visible';
        for(var i = 0; i < kitchen.length; i++){
            kitchen[i].style.visibility = "visible"; 
        }
        
    }
</script>


<style>
.tableS { 
    margin-left: auto; 
    margin-right: auto; 
    margin-top: 5px; 
    font-family: Verdana, Geneva, sans-serif;
    border-collapse: collapse;
}
.tableS tr td { 
    padding: 4px; 
    font-family: Verdana, Geneva, sans-serif;
}
.tableS tr td.noborder { 
    border: none;
}

.removeborder {
    border: none !important; 
}

body {
    width: 100%;
    height: 100%;
    margin: 0;
    padding: 0;
    background-color: #FAFAFA;
    font: 12pt "Tahoma";
    font-family: Verdana, Geneva, sans-serif;
}

* {
    box-sizing: border-box;
    -moz-box-sizing: border-box;
    font-family: Verdana, Geneva, sans-serif;
}

.page {
    width: 12cm;
    height: auto; 
    margin: 5mm auto;
    background: white;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    font-weight: normal;
    font-size: 10px !important;
    font-family: Verdana, Geneva, sans-serif;
    padding-bottom: 10px;
}

.font_size {
    font-size: 8em "tahoma";
    font-family: Verdana, Geneva, sans-serif;
}

.subpage {
    padding: 0.5cm;
    width: 15cm;
    height: 15.8cm;
    font-family: Verdana, Geneva, sans-serif;
}

.grandtotalFont { 
    font-weight: bold;
}

@page {
    size: auto;
    margin: 0;
    margin-top: 0;
    font-family: Verdana, Geneva, sans-serif;
}

@media print {
    html, body {
        width: 10cm;
        height: auto; 
        font-size: 9px;   
        margin: 0 auto;  
        font-family: Verdana, Geneva, sans-serif;
    }

    table {
        -fs-table-paginate: paginate;
        font-family: Verdana, Geneva, sans-serif;
        border-collapse: collapse;
    }

    .page {
        margin: 0;
        border: initial;
        border-radius: initial;
        width: initial;
        min-height: initial;
        box-shadow: initial;
        background: initial;
        font-family: Verdana, Geneva, sans-serif;
        padding-bottom: 0;
    }

    .removeborder {
        border: none; 
    }

    .form-horizontal, label {
        font-weight: normal;
        font-size: 9px !important;
        font-family: Verdana, Geneva, sans-serif;
    }

    .testing {
        display: block;
        font-family: Verdana, Geneva, sans-serif;
    }

    .tableStyle {
        page-break-after: always !important;
        font-family: Verdana, Geneva, sans-serif;
    }

    .tableStyle:last-child {
        page-break-after: none;
        font-family: Verdana, Geneva, sans-serif;
    }

    .page table tr td {
        padding: 3px; 
        font-family: Verdana, Geneva, sans-serif;
    }

    .grandtotalFont { 
        font-weight: bold;
    }

    /* Hide print button when printing */
    #pr {
        display: none !important;
    }
}
</style>
