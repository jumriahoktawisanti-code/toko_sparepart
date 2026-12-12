
<html>
    <head>
        <title>Laporan Produk Sparepart Mesin Atom</title>
        <style>
            body{
                font-family: Arial, sans-serif;
                font-size: 12px;
                color: #333333;
            }
            .header{
                text-align: center;
                margin-bottom: 25px;
                border-bottom: 3px solid #1e3a5f;
                padding-bottom: 10px;
            }
            .title{
                font-size: 18px;
                font-weight: bold;
                color: #1e3a5f;
            }
            .table{
                width: 100%;
                border-collapse: collapse;
            }
            th{
                background-color: #1e3a5f;
                color: white;
                font-weight: bold;
                border: 1px solid #1e3a5f;
                padding: 9px;
                text-align: center;
            }
            td{
                border: 1px solid #d1d5db;
                padding: 8px;
                color: #333333;
            }
            tbody tr:nth-child(even){
                background-color: #eaf1f8;
            }
            .text-center{
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <div class="title">LAPORAN DATA PRODUK SPAREPART MESIN ATOM</div>
            <p>dicetak secara otomatis oleh sistem</p>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama Item</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $key => $p)
                <tr>
                    <td class="text-center">{{ $key+1 }}</td>
                    <td>{{ $p->nama_barang }}</td>
                    <td>Rp. {{ number_format($p->harga,0,',','.') }}</td>
                    <td>{{ $p->stok }}</td>
                    <td>{{ $p->deskripsi }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>
