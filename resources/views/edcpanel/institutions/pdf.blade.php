<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>UPAC - {{ $router->institution_name ?? 'Institution' }}</title>
    <style>
        /* Using UTF-8 font that supports Bengali */
        @font-face {
            font-family: 'SolaimanLipi';
            src: url('{{ storage_path('fonts/SolaimanLipi.ttf') }}') format('truetype');
        }
        body {
            font-family: 'SolaimanLipi', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header, .footer { text-align: center; }
        .header h3, .header h4 { margin: 2px 0; }
        .section-title {
            font-weight: bold;
            text-align: center;
            margin: 20px 0 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #666;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }
        .info-table td:nth-child(1), .info-table td:nth-child(3) { width: 15%; font-weight: bold; }
        .info-table td:nth-child(2), .info-table td:nth-child(4) { width: 35%; }
        
        .items-table th { text-align: center; background-color: #f2f2f2; }
        .items-table td { text-align: center; }
        .items-table td:nth-child(2) { text-align: left; }

        .signature-section { margin-top: 50px; }
        .signature-line {
            border-bottom: 1px dotted #000;
            width: 200px;
            margin: 30px auto 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h4>Appendix-III (C): ৭.২ (DPP)</h4>
            <h3>User Preliminary Acceptance Certificate (UPAC)</h3>
            <h4>প্রাথমিক ব্যবহারকারী সংযোগ কর্মসম্পাদন সনদ</h4>
        </div>

        <div class="section-title">ISP প্রতিষ্ঠান কর্তৃক পূরনকৃতঃ</div>

        <table class="info-table">
            <tr>
                <td>প্যাকেজ নংঃ</td>
                <td>{{ $router->creator->username ?? 'N/A' }} ({{ $router->creator->isp->name ?? 'N/A' }})</td>
                <td>আই এস পি নামঃ</td>
                <td>{{ $router->creator->isp->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>প্রতিষ্ঠানের নামঃ</td>
                <td>{{ $router->institution_name ?? 'N/A' }}</td>
                <td>সংযোগের স্থানঃ</td>
                <td>{{ $router->address_direction ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>সংযোগ আইডিঃ</td>
                <td>{{ $router->connection_code ?? 'N/A' }}</td>
                <td>সংযোগের তারিখঃ</td>
                <td>{{ optional($router->activation_date)->format('d-m-Y') ?? 'N/A' }}</td>
            </tr>
             <tr>
                <td>মাসিক বিলঃ</td>
                <td>1200 টাকা</td>
                <td>সংযোগ খরচঃ</td>
                <td>{{ number_format($router->installation_cost, 2) }} টাকা</td>
            </tr>
            <tr>
                <td>ইউনিয়ন/ওয়ার্ডঃ</td>
                <td>{{ $router->union ?? 'N/A' }}</td>
                <td>উপজেলাঃ</td>
                <td>{{ $router->upazila ?? 'N/A' }}</td>
            </tr>
             <tr>
                <td>জেলাঃ</td>
                <td>{{ $router->district ?? 'N/A' }}</td>
                <td>বিভাগঃ</td>
                <td>{{ $router->division ?? 'N/A' }}</td>
            </tr>
        </table>
        
        <div class="section-title">নেটওয়ার্ক আইপি এর তথ্যঃ</div>
        <table class="info-table">
             <tr>
                <td>পাবলিক আইপিঃ</td>
                <td>{{ $router->ipv4_address ?? 'N/A' }}</td>
                <td>গেটওয়েঃ</td>
                <td>{{ $router->gateway ?? 'N/A' }}</td>
            </tr>
             <tr>
                <td>সাবনেট মাস্কঃ</td>
                <td>{{ $router->subnet_mask ?? 'N/A' }}</td>
                <td>ডি.এন.এসঃ</td>
                <td>{{ $router->dns_primary ?? 'N/A' }} (Primary) / {{ $router->dns_secondary ?? 'N/A' }} (Secondary)</td>
            </tr>
        </table>

        <p>এই মর্মে প্রত্যয়ন করা যাচ্ছে যে, ডিজিটাল সংযোগ স্থাপন প্রকল্পের ISP এর সাথে নেগোসিয়েশন সভার সিদ্ধান্ত ও স্বাক্ষরিত চুক্তি অনুসারে উপরে উল্লিখিত সংযোগটি দরপত্রের BOQ অনুসারে নিম্নে উল্লেখিত অপটিক্যাল ফাইবার ক্যাবল ও নেটওয়ার্ক যন্ত্রপাতি সরবরাহের মাধ্যমে সঠিক ভাবে স্থাপন করা হয়েছে।</p>

        <table class="items-table">
            <thead>
                <tr>
                    <th>SL No.</th>
                    <th>Items Description</th>
                    <th>UoM</th>
                    <th>Qty</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Wi-Fi Router (as per approved technical specification)</td>
                    <td>each</td>
                    <td>1</td>
                    <td>{{ $router->router_model ?? 'N/A' }}</td>
                </tr>
                 <tr>
                    <td>2</td>
                    <td>Optical Fiber Cable Connection</td>
                    <td>mtr.</td>
                    <td></td>
                    <td>Core Optical Fiber</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Media Converter / ONU</td>
                    <td>each</td>
                    <td>1</td>
                    <td>ONU</td>
                </tr>
                 <tr>
                    <td>4</td>
                    <td>Termination/TJ-Box</td>
                    <td>each</td>
                    <td>{{ $router->tj_box_quantity ?? 'N/A' }}</td>
                    <td>{{ $router->tj_box_remarks ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Fiber Patch Cord</td>
                    <td>each</td>
                    <td>{{ $router->patch_cord_quantity ?? 'N/A' }}</td>
                    <td>{{ $router->patch_cord_remarks ?? 'N/A' }}</td>
                </tr>
                 <tr>
                    <td>6</td>
                    <td>Other (Details Attached)</td>
                    <td>LS</td>
                    <td>1</td>
                    <td>{{ $router->other_remarks ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
        
        <div class="signature-section">
            <div class="signature-line"></div>
            <p style="text-align: center; margin: 0;">ব্যবহারকারী প্রতিষ্ঠান প্রধান / দায়িত্বপ্রাপ্ত কর্মকর্তা</p>
        </div>
    </div>
</body>
</html>
