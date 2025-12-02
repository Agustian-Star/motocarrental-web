<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice PDF</title>
    <link rel="stylesheet" href="{{ public_path('css/invoice.css') }}">
</head>
<body>
    <div class="header">
        <h4>Invoice Details</h4>
    </div>
    <table class="w-full">
        <tr>
            <td class="w-half">
                <img src="{{ public_path('img/Logo.png') }}" alt="motocar" width="100" />
            </td>
            <td class="w-half">
                <h2>Invoice ID: {{ $invoice->id }}</h2>
            </td>
        </tr>
    </table>
    <div class="margin-top">
        <table class="w-full">
            <tr>
                <td class="w-half">
                    <div><h4>To:</h4></div>
                    <div>{{ $invoice->nama_lengkap }}</div>
                    <div>{{ $invoice->no_handphone }}</div>
                    <div>{{ $invoice->alamat_lengkap }}</div>
                </td>
                <td class="w-half">
                    <div><h4>From:</h4></div>
                    <div>MOTOCAR RENTAL</div>
                    <div><strong>Address:</strong> Jl. Aria Surialaga No.21<br>
                    RT.03/RW.04, Pasir Jaya, Kec. Bogor Bar., Kota Bogor,<br>
                    West Java 16119, Indonesia</div>
                </td>
            </tr>
        </table>
    </div>
    <div class="margin-top">
        <table class="w-full products">
            <thead>
                <tr>
                    <th>Qty</th>
                    <th>Product</th>
                    <th>Period</th>
                    <th>Driver</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <tr class="items">
                    <td>1</td>
                    <td>{{ $invoice->car->nama_mobil }}</td>
                    <td>{{ $invoice->durasi_sewa }}</td>
                    <td>{{ $invoice->pilih_supir === 'dengan_supir' ? 'Yes' : 'No' }}</td>
                    <td>Rp. {{ number_format($invoice->total_harga, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="total">
        Total: Rp. {{ number_format($invoice->total_harga, 0, ',', '.') }}
    </div>
    <div class="footer margin-top">
        <div>Thank you</div>
        <div>&copy; MOTOCAR RENTAL</div>
    </div>
</body>
</html>
