<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Product - List</title>

</head>
<body>

    <h2>Master Product</h2>
    <a href="<?= site_url('product/add'); ?>" class="btn btn-add">+ Tambah Product</a>
    <a href="<?= site_url('transaction/add'); ?>" class="btn btn-add">+ Tambah Transaksi</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stock</th>
                <th>Status Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($products)): ?>
                <?php $no = 1; foreach ($products as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['i_product']); ?></td>
                        <td><?= htmlspecialchars($row['e_product']); ?></td>
                        <td><?= htmlspecialchars($row['e_category'] ?? '-'); ?></td>
                        <td>Rp <?= number_format($row['v_price'], 2, ',', '.'); ?></td>
                        <td><?= (int)$row['n_stock']; ?></td>
                        <td>
                            <?php
                                $stock = (int)$row['n_stock'];
                                if ($stock == 0) {
                                    $status_class = 'badge-habis';
                                    $status_label = 'Habis';
                                } elseif ($stock <= 20) {
                                    $status_class = 'badge-menipis';
                                    $status_label = 'Menipis';
                                } elseif ($stock <= 100) {
                                    $status_class = 'badge-cukup';
                                    $status_label = 'Cukup';
                                } else {
                                    $status_class = 'badge-banyak';
                                    $status_label = 'Banyak';
                                }
                            ?>
                            <span class="badge-stock <?= $status_class; ?>"><?= $status_label; ?></span>
                        </td>
                        <td>
                            <a href="<?= site_url('product/edit/' . $row['id_product']); ?>" class="btn btn-edit">Edit</a>
                            <a href="<?= site_url('product/delete/' . $row['id_product']); ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus data ini?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">Data produk belum ada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2>Daftar Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
                <th>Diskon (%)</th>
                <th>Harga (Setelah Diskon)</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($transactions)): ?>
                <?php $no = 1; foreach ($transactions as $trx): ?>
                    <?php
                        $qty = (float) $trx['n_qty'];
                        $harga_setelah_diskon = $qty > 0
                            ? ((float) $trx['v_subtotal'] - (float) $trx['v_diskon']) / $qty
                            : 0;
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($trx['i_product']); ?></td>
                        <td><?= htmlspecialchars($trx['e_product']); ?></td>
                        <td><?= (int) $trx['n_qty']; ?></td>
                        <td>Rp <?= number_format($trx['v_price'], 2, ',', '.'); ?></td>
                        <td>Rp <?= number_format($trx['v_subtotal'], 2, ',', '.'); ?></td>
                        <td><?= number_format($trx['n_diskon'], 2, ',', '.'); ?>%</td>
                        <td>Rp <?= number_format($harga_setelah_diskon, 2, ',', '.'); ?></td>
                        <td>Rp <?= number_format($trx['v_total'], 2, ',', '.'); ?></td>
                        <td>
                            <a href="<?= site_url('transaction/delete/' . $trx['id_trx']); ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus transaksi ini?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" style="text-align: center;">Belum ada transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>