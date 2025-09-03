<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    <meta http-equiv="Content-Type" content="text/html;"/>
    <meta charset="UTF-8">
	<style media="all">
		@font-face {
            font-family: 'Roboto';
            src: url("{{ static_asset('fonts/Roboto-Regular.ttf') }}") format("truetype");
            font-weight: normal;
            font-style: normal;
        }
        *{
            margin: 0;
            padding: 0;
            line-height: 1.3;
            font-family: 'Roboto';
            color: #333542;
        }
		body{
			font-size: .875rem;
		}
		.gry-color *,
		.gry-color{
			color:#878f9c;
		}
		table{
			width: 100%;
		}
		table th{
			font-weight: normal;
		}
		table.padding th{
			padding: .5rem .7rem;
		}
		table.padding td{
			padding: .7rem;
		}
		table.sm-padding td{
			padding: .2rem .7rem;
		}
		.border-bottom td,
		.border-bottom th{
			border-bottom:1px solid #eceff4;
		}
		.text-left{
			text-align:left;
		}
		.text-right{
			text-align:right;
		}
		.small{
			font-size: .85rem;
		}
		
	</style>
</head>
<body>
         @php
			$logo = get_setting('header_logo');
		@endphp
		@php
			$shipping_address = json_decode($order->shipping_address);
		@endphp
    <div style="background: #e7e7e7;padding: 10px;">
	<div style="width: 500px;margin: 0 auto; padding: 20px; background: #d1ffd7;">
		<div style="background: #fff;padding: 1.5rem;border: 2px solid #d5d5d5;">
		    <div style="text-align: right;"> <b> {{ date('d-m-Y', $order->date) }} </b></div>
			<div style="text-align: center;">
			    @if($logo != null)
					<img loading="lazy"  src="{{ uploaded_asset($logo) }}" height="70" style="display:inline-block;">
				@else
					<img loading="lazy"  src="{{ static_asset('assets/img/logo.png') }}" height="70" style="display:inline-block;">
				@endif				
                
                <div style="color: #3f3f3f;
                font-size: 20px;
                font-style: normal;
                line-height: 24px;
                font-weight: 700;
                font-family: 'Roboto', 'Arial', sans-serif;
                padding-top: 20px;
                padding-bottom: 20px;">Your Order has been Confirmed!
                </div>	
                <div style="color: #3f3f3f;
                font-size: 16px;
                text-align: left;
                font-style: normal;
                line-height: 22px;
                font-weight: 400;
                font-family: 'Roboto', 'Arial', sans-serif;">
                    Hi {{ $shipping_address->name }},<br><br>
                    
                    Your order <b>{{ $order->code }}</b>  has been Confirmed successfully and we will let you know once your package is on its way. Check the status of your order using the tracking link below.
                </div>
                <a href="https://codaxx.com/track-your-order" style="text-decoration: none;
                color: #fffffe;
                display: block !important;
                font-size: 16px;
                line-height: 16px;
                font-family: 'Roboto', 'Arial', sans-serif;
                text-align: center;
                word-break: keep-all;
                margin-top:15px;
                font-weight: 700;
                padding: 12px 10px 12px 10px;
                background-color: #3ab54a;
                border-radius: 5px;">Track My Order</a>
			</div>
		</div>
        <div style="background: #fff;padding: 1.5rem;border: 2px solid #d5d5d5;margin-top: 5px;">
            <div style="color: #3f3f3f;
            font-size: 18px;
            font-style: normal;
            line-height: 24px;
            font-weight: 700;
            font-family: 'Roboto', 'Arial', sans-serif;">Delivery Details</div>
            <table style="color: #3f3f3f;
            font-size: 20px;
            font-style: normal;
            line-height: 24px;
            font-family: 'Roboto', 'Arial', sans-serif;">
				<tr><td class="strong"> <b>Name:</b> {{ $shipping_address->name }}</td></tr>
				<tr><td class="strong"> <b>Address:</b> {{ $shipping_address->address }}, {{ $shipping_address->city }}, {{ $shipping_address->country }}</td></tr>
				<tr><td class="strong"> <b>Email:</b> {{ $shipping_address->email }}</td></tr>
				<tr><td class="strong"><b>Phone:</b>  {{ $shipping_address->phone }}</td></tr>
			</table>
        </div>
		
	    <div style="background: #fff;padding: 1.5rem;border: 2px solid #d5d5d5;margin-top: 5px;">
            <div style="color: #3f3f3f;
            font-size: 18px;
            font-style: normal;
            line-height: 24px;
            font-weight: 700;
            font-family: 'Roboto', 'Arial', sans-serif;margin-bottom: 5px;">Order Details</div>
			<table class="padding text-left small border-bottom" style="color: #3f3f3f;
            font-size: 16px;
            font-style: normal;
            line-height: 24px;
            font-family: 'Roboto', 'Arial', sans-serif;">
				<thead>
	                <tr class="gry-color" style="background: #eceff4;">
	                    <th width="35%">Product Name</th>
						<th width="15%">Delivery Type</th>
	                    <th width="10%">Qty</th>
	                    <th width="15%">Unit Price</th>
	                    <th width="15%" class="text-right">Total</th>
	                </tr>
				</thead>
				<tbody class="strong">
						@foreach ($order->orderDetails as $key => $orderDetail)
		                @if ($orderDetail->product != null)
							<tr class="">
								<td>{{ $orderDetail->product->getTranslation('name') }} @if($orderDetail->variation != null) ({{ $orderDetail->variation }}) @endif</td>
								<td>
									@if ($order->shipping_type != null && $order->shipping_type == 'home_delivery')
										{{ translate('Home Delivery') }}
									@elseif ($order->shipping_type == 'pickup_point')
										@if ($order->pickup_point != null)
											{{ $order->pickup_point->getTranslation('name') }} ({{ translate('Pickip Point') }})
										@endif
									@endif
								</td>
								<td class="gry-color">{{ $orderDetail->quantity }}</td>
								<td class="gry-color currency">{{ single_price($orderDetail->price/$orderDetail->quantity) }}</td>
			                    <td class="text-right currency">{{ single_price($orderDetail->price+$orderDetail->tax) }}</td>
							</tr>
		                @endif
					@endforeach
	            </tbody>
			</table>
		</div>
	    <div style="background: #fff;padding: 1.5rem;border: 2px solid #d5d5d5;margin-top: 5px;">
	        <table style="width: 40%;margin-left:auto; color: #3f3f3f;
            font-size: 16px;
            font-style: normal;
            line-height: 24px;
            font-family: 'Roboto', 'Arial', sans-serif;" class="text-right sm-padding small strong">
		        <tbody>
			        <tr>
			            <th class="gry-color text-left">{{ translate('Sub Total') }}</th>
			            <td class="currency">{{ single_price($order->orderDetails->sum('price')) }}</td>
			        </tr>
			        <tr>
			            <th class="gry-color text-left">{{ translate('Shipping Cost') }}</th>
			            <td class="currency">{{ single_price($order->orderDetails->sum('shipping_cost')) }}</td>
			        </tr>
                    <tr class="border-bottom">
			            <th class="gry-color text-left">{{ translate('Coupon') }}</th>
			            <td class="currency">{{ single_price($order->coupon_discount) }}</td>
			        </tr>
			        <tr>
			            <th class="text-left strong">{{ translate('Grand Total') }}</th>
			            <td class="currency">{{ single_price($order->grand_total) }}</td>
			        </tr>
		        </tbody>
		    </table>
	    </div>
        <div style="background: #fff;padding: 1.5rem;border: 2px solid #d5d5d5;margin-top: 5px;">
            <div style="color: #3f3f3f;
            font-size: 16px;
            font-style: normal;
            line-height: 24px;
            font-family: 'Roboto', 'Arial', sans-serif;">
               <b>Need Help? </b> <br>
               <b> When will I receive my order?</b> <br>
                To track your order, go to Account > Purchase History > Select the order you want to track > Track Package to check the status and estimated delivery date.<br> <br>
                <b>Contact:</b> <br>
               <b>Email:</b> support@codaxx.com <br>
               <b>Phone:</b> 01333068663
            </div>
        
        </div>
	</div>
</div>
</body>
</html>
