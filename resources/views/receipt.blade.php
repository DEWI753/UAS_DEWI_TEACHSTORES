
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk TECHSTORE</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 25px 12px;
            background: #eee;
            color: #222;
            font-family: Arial, sans-serif;
        }

        .receipt {
            width: 100%;
            max-width: 390px;
            margin: auto;
            padding: 25px 22px;
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
            font-size: 12px;
        }

        .header {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 1px dashed #555;
        }

        .header h1 {
            margin: 0 0 6px;
            font-size: 24px;
            letter-spacing: 2px;
        }

        .header p {
            margin: 4px 0;
            color: #555;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin: 15px 0;
            letter-spacing: 1px;
        }

        .info {
            line-height: 1.9;
            margin-bottom: 15px;
        }

        .info-row, .payment-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .info-row span:last-child,
        .payment-row span:last-child {
            text-align: right;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .items th {
            text-align: left;
            border-top: 1px dashed #555;
            border-bottom: 1px dashed #555;
            padding: 9px 3px;
        }

        .items td {
            padding: 9px 3px;
            vertical-align: top;
        }

        .right {
            text-align: right !important;
            white-space: nowrap;
        }

        .center { text-align: center; }

        .summary {
            border-top: 1px dashed #555;
            margin-top: 10px;
            padding-top: 10px;
            line-height: 1.9;
        }

        .total {
            font-size: 14px;
            font-weight: bold;
            border-top: 1px dashed #555;
            border-bottom: 1px dashed #555;
            padding: 9px 0;
            margin: 7px 0;
        }

        .payment {
            margin-top: 12px;
            line-height: 1.9;
        }

        .footer {
            text-align: center;
            border-top: 1px dashed #555;
            margin-top: 18px;
            padding-top: 15px;
            line-height: 1.7;
        }

        .print-button {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 11px;
            border: 1px solid #222;
            background: white;
            color: #222;
            cursor: pointer;
            font-weight: bold;
        }

        @media print {
            @page {
                margin: 8mm;
            }

            body {
                padding: 0;
                background: white;
            }

            .receipt {
                max-width: 100%;
                box-shadow: none;
                padding: 10px;
            }

            .print-button {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="header">
        <h1>TECHSTORE</h1>
        <p>Penjualan Laptop dan Elektronik</p>
        <p>Bukti Transaksi Pembelian</p>
    </div>

    <div class="title">STRUK PEMBAYARAN</div>

    <div class="info">
        <div class="info-row">
            <strong>No. Invoice</strong>
            <span>{{ $transaction->invoice_number }}</span>
        </div>

        <div class="info-row">
            <strong>Tanggal</strong>
            <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
        </div>

        <div class="info-row">
            <strong>Pelanggan</strong>
            <span>{{ $transaction->customer_name }}</span>
        </div>

        <div class="info-row">
            <strong>Kasir</strong>
            <span>DEWI</span>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Produk</th>
                <th class="right">Harga</th>
                <th class="center">Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($transaction->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td class="right">
                    Rp{{ number_format($item->price, 0, ',', '.') }}
                </td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="right">
                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <div class="info-row">
            <span>Total QTY</span>
            <strong>{{ $transaction->items->sum('quantity') }}</strong>
        </div>

        <div class="info-row total">
            <span>TOTAL</span>
            <span>
                Rp{{ number_format($transaction->total, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <div class="payment">
        <div class="payment-row">
            <span>Metode Pembayaran</span>
            <strong>{{ $transaction->payment_method }}</strong>
        </div>

        <div class="payment-row">
            <span>Status Pembayaran</span>
            <strong>
                {{ $transaction->status === 'paid' ? 'LUNAS' : 'MENUNGGU PEMBAYARAN' }}
            </strong>
        </div>

        @if($transaction->payment_method === 'Tunai')
            <div class="payment-row">
                <span>Bayar (Tunai)</span>
                <span>
                    Rp{{ number_format($transaction->amount_paid, 0, ',', '.') }}
                </span>
            </div>

            <div class="payment-row">
                <span>Kembalian</span>
                <span>
                    Rp{{ number_format($transaction->change_amount, 0, ',', '.') }}
                </span>
            </div>
        @else
            <div class="payment-row">
                <span>Nominal Transfer</span>
                <span>
                    Rp{{ number_format($transaction->total, 0, ',', '.') }}
                </span>
            </div>
        @endif
    </div>

    <div class="footer">
        <strong>TERIMA KASIH TELAH BERBELANJA</strong>
        <br>
        Semoga Anda puas dengan pelayanan kami.
        <br>
        <strong>TECHSTORE</strong>
    </div>

    <button class="print-button" onclick="window.print()">
        CETAK STRUK
    </button>

</div>

</body>
</html>
