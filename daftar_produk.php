<?php
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

$produk = [
    [
        "nama" => "Nasi Rames",
        "kategori" => "Makanan",
        "harga" => 15000,
        "stok" => 20
    ],
    [
        "nama" => "Basreng Stick",
        "kategori" => "Cemilan",
        "harga" => 10000,
        "stok" => 50
    ],
    [
        "nama" => "Ayam Geprek",
        "kategori" => "Makanan",
        "harga" => 20000,
        "stok" => 15
    ],
    [
        "nama" => "Es Teh",
        "kategori" => "Minuman",
        "harga" => 4000,
        "stok" => 100
    ],
    [
        "nama" => "Kopi",
        "kategori" => "Minuman",
        "harga" => 18000,
        "stok" => 30
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
</head>
<body>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        <?php foreach ($produk as $item) { ?>
        <tr>
            <td><?= $item['nama']; ?></td>
            <td><?= $item['kategori']; ?></td>
            <td><?= formatRupiah($item['harga']); ?></td>
            <td><?= $item['stok']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>