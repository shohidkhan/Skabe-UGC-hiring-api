 {{--  resources/views/emails/custom_notification.blade.php   --}}
 <!DOCTYPE html>
 <html>
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <style>
         body {
             font-family: Arial, sans-serif;
             background-color: #f4f4f4;
             margin: 0;
             padding: 0;
         }
         .container {
             width: 100%;
             padding: 20px;
             background-color: #ffffff;
             box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
             margin: 30px auto;
             max-width: 600px;
             border-radius: 8px;
         }
         .header {
             background-color: #4CAF50;
             padding: 10px;
             border-radius: 8px 8px 0 0;
             color: #ffffff;
             text-align: center;
         }
         .content {
             padding: 20px;
         }
         .button {
             display: inline-block;
             padding: 10px 20px;
             margin: 20px 0;
             background-color: #4CAF50;
             color: #ffffff;
             text-decoration: none;
             border-radius: 5px;
         }
         .footer {
             text-align: center;
             padding: 10px;
             font-size: 12px;
             color: #777777;
         }
         .footer a {
             color: #007bff;
             text-decoration: none;
         }

         table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        thead {
            background-color: #2d6cdf;
            color: white;
        }
        th, td {
            padding: 14px 20px;
            text-align: left;
        }
        tr:nth-child(even) {
            background-color: #f9fbfd;
        }
        tr:hover {
            background-color: #eef3ff;
        }
        th {
            font-weight: bold;
        }

        @media only screen and (max-width: 600px) {
        table, thead, tbody, th, td, tr {
            display: block !important;
            width: 100% !important;
        }
        thead {
            display: none !important;
        }
        tr {
            margin-bottom: 15px;
        }
        td {
            text-align: right;
            padding-left: 50%;
            position: relative;
        }
        td::before {
            content: attr(data-label);
            position: absolute;
            left: 0;
            width: 50%;
            padding-left: 15px;
            font-weight: bold;
            text-align: left;
        }
    }

    @media only screen and (max-width: 600px) {
    .div-table-header {
        display: none !important;
    }

    .div-table-row {
        display: flex;
        flex-direction: column;
        border-bottom: 1px solid #ddd;
    }

    .div-table-row > div {
        width: 100% !important;
        padding: 10px !important;
        display: flex;
        justify-content: space-between;
        font-size: 14px;
    }

    .div-table-row > div::before {
        content: attr(data-label);
        font-weight: bold;
    }
}

     </style>
 </head>
 <body>
 <div class="container">
     <div class="header">
         <h1>{{ config('app.name') }}</h1>
     </div>
     <div class="content">
         <h2>Hello {{ $order->company->user->first_name .' '. $order->company->user->last_name}}</h2>
         <p> Your order has {{ $order->status }}.</p>
          <h2>Order Details</h2>

    {{-- <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr style="background-color: #2d6cdf; color: white;">
                <th style="padding: 12px 8px; font-size: 14px; text-align: left;">Order ID</th>
                <th style="padding: 12px 8px; font-size: 14px; text-align: left;">Video Qty</th>
                <th style="padding: 12px 8px; font-size: 14px; text-align: left;">Video Type</th>
                <th style="padding: 12px 8px; font-size: 14px; text-align: left;">Price</th>
                <th style="padding: 12px 8px; font-size: 14px; text-align: left;">Payment Status</th>
                <th style="padding: 12px 8px; font-size: 14px; text-align: left;">Status</th>
                <th style="padding: 12px 8px; font-size: 14px; text-align: left;">Due Date</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #f9fbfd;">
                <td style="padding: 12px 8px; font-size: 14px;">{{ $order->order_id }}</td>
                <td style="padding: 12px 8px; font-size: 14px;">{{ $order->videoQuantity->quantity }}</td>
                <td style="padding: 12px 8px; font-size: 14px;">{{ $order->videoType->name }}</td>
                <td style="padding: 12px 8px; font-size: 14px;">{{ $order->price }}</td>
                <td style="padding: 12px 8px; font-size: 14px;">{{ $order->status }}</td>
                <td style="padding: 12px 8px; font-size: 14px;">{{ $order->status }}</td>
                <td style="padding: 12px 8px; font-size: 14px;">{{ $order->due_date }}</td>
            </tr>
        </tbody>
    </table> --}}
    <div style="display: flex; flex-direction: column; width: 100%; max-width: 600px; border: 1px solid #ccc; border-radius: 8px; overflow: hidden; font-family: Arial, sans-serif; font-size: 14px;">
    <!-- Table Header -->
        <div style="display: flex; background-color: #2d6cdf; color: #fff; font-weight: bold;">
            <div style="flex: 1; padding: 12px;">Order ID</div>
            <div style="flex: 1; padding: 12px;">Video Qty</div>
            <div style="flex: 1; padding: 12px;">Video Type</div>
            <div style="flex: 1; padding: 12px;">Price</div>
            <div style="flex: 1; padding: 12px;">Payment Status</div>
            <div style="flex: 1; padding: 12px;">Status</div>
            <div style="flex: 1; padding: 12px;">Due Date</div>
        </div>

        <!-- Table Row -->
        <div style="display: flex; flex-wrap: wrap; background-color: #f9fbfd;">
            <div style="flex: 1; padding: 12px;" data-label="Order ID">{{ $order->order_id }}</div>
            <div style="flex: 1; padding: 12px;" data-label="Video Qty">{{ $order->videoQuantity->quantity }}</div>
            <div style="flex: 1; padding: 12px;" data-label="Video Type">{{ $order->videoType->name }}</div>
            <div style="flex: 1; padding: 12px;" data-label="Price">{{ $order->price }}</div>
            <div style="flex: 1; padding: 12px;" data-label="Payment Status">{{ $order->status }}</div>
            <div style="flex: 1; padding: 12px;" data-label="Status">{{ $order->status }}</div>
            <div style="flex: 1; padding: 12px;" data-label="Due Date">{{ $order->due_date }}</div>
        </div>
    </div>

     </div>
     <div class="footer">
         <p>Thanks,<br>{{ config('app.name') }}</p>
         <p>If you did not expect this email, you can safely ignore it.</p>
     </div>
 </div>
 </body>
 </html>
