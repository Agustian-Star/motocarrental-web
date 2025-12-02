<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Invoice MotoCar</title>
    <link rel="stylesheet" href="{{ asset('css/invoice.css') }}">
</head>
<body>
    <div class="header">
        <h4>Invoice MotoCar</h4>
        <a href="{{ route('invoice.show', ['id' => $invoice->id, 'output' => 'pdf']) }}" class="btn btn-primary">Download PDF</a>
    </div>
    <table class="w-full">
        <tr>
            <td class="w-half">
                <img src="{{ asset('img/Logo.png') }}" alt="motocar" width="100" />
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
                    <div>{{ $invoice->alamat_lengkap }}.</div>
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
        <table class="products">
            <tr>
                <th>Qty</th>
                <th>Product</th>
                <th>Period</th>
                <th>Price</th>
            </tr>
            <tr class="items">
                <td>1</td> <!-- Quantity -->
                <td>{{ $invoice->motor->nama_motor }}</td> <!-- Product name from motor database -->
                <td>{{ $invoice->durasi_sewa }}</td> <!-- Rental period -->
                <td>Rp. {{ number_format($invoice->total_harga, 0, ',', '.') }}</td> <!-- Total price -->
            </tr>
        </table>
    </div>

    <div class="total">
        Total: Rp. {{ number_format($invoice->total_harga, 0, ',', '.') }} <!-- Total amount -->
    </div>
    <div class="footer margin-top">
        <div>Thank you</div>
        <div>&copy; MOTOCAR RENTAL</div>
    </div>
    <div class="margin-top">
        <a href="{{ route('beranda') }}" class="finish-btn">Selesai</a>
    </div>
</body>
</html>
