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
    <div style="background: #e7e7e7;padding: 10px;">
	<div style="width: 500px;margin: 0 auto; padding: 20px; background: #d1ffd7;">
		<div style="background: #fff;padding: 1.5rem;border: 2px solid #d5d5d5;">
		    <div style="text-align: right;"> <b> {{ date("Y/m/d") }} </b></div>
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
                padding-bottom: 20px;">New Order Has been Placed!
                </div>	
                <div style="color: #3f3f3f;
                font-size: 16px;
                text-align: left;
                font-style: normal;
                line-height: 22px;
                font-weight: 400;
                font-family: 'Roboto', 'Arial', sans-serif;">
                Hi Admin,<br><br>
                A New Order Has been Placed. Please check your admin dashboard!!!
                </div>
			</div>
		</div>
	</div>
</div>
</body>
</html>
