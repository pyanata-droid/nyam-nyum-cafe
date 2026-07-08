<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Struk</title>

<style>

body{

    width:320px;

    margin:auto;

    font-family:monospace;

    font-size:14px;

}

h2{

    text-align:center;

}

table{

    width:100%;

    border-collapse:collapse;

}

td{

    padding:4px 0;

}

hr{

    border:none;

    border-top:1px dashed #000;

}

.total{

    font-weight:bold;

}

button{

    width:100%;

    padding:10px;

    margin-top:20px;

}

@media print{

button{

display:none;

}

}

</style>

</head>

<body>

<h2>NYAM NYUM CAFE</h2>

<p align="center">

Jl. Klambir V Gang Tunas Bangsa No. 19

</p>

<hr>

Invoice :

<b>#{{ $transaction->id }}</b>

<br>

Tanggal :

{{ $transaction->created_at->format('d/m/Y H:i') }}

<hr>

<table>

@foreach($transaction->details as $item)

<tr>

<td>

{{ $item->product->name }}

<br>

{{ $item->qty }} x Rp {{ number_format($item->price,0,',','.') }}

</td>

<td align="right">

Rp {{ number_format($item->subtotal,0,',','.') }}

</td>

</tr>

@endforeach

</table>

<hr>

<table>

<tr class="total">

<td>TOTAL</td>

<td align="right">

Rp {{ number_format($transaction->total,0,',','.') }}

</td>

</tr>

</table>

<hr>

<p align="center">

Terima kasih 😊

<br>

Selamat Menikmati

</p>

<button onclick="window.print()">

🖨 Cetak Struk

</button>

</body>

</html>