<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <style>
        .kode-status { display: block; font-size: 0.85em; margin-top: 4px; }
        .kode-status-error { color: #d9534f; }
        .kode-status-ok { color: #5cb85c; }
        .form-group { margin-bottom: 12px; }
        input[readonly] { background: #f2f2f2; }
    </style>
</head>
<body>

    <h2>Tambah Transaksi</h2>

    <?php if (!empty($error)): ?>
        <div class="form-error"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Kode Produk</label>
            <select name="i_product" id="i_product" required>
                <option value="">-- Pilih Produk --</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= htmlspecialchars($p['i_product']); ?>" <?= ($form['i_product'] === $p['i_product']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($p['i_product']); ?> - <?= htmlspecialchars($p['e_product']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span id="kode-status" class="kode-status"></span>
        </div>

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" id="e_product" readonly value="<?= isset($product['e_product']) ? htmlspecialchars($product['e_product']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <input type="text" id="e_category" readonly value="<?= isset($product['e_category']) ? htmlspecialchars($product['e_category']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="text" id="v_price_display" readonly value="<?= isset($product['v_price']) ? number_format($product['v_price'], 2, ',', '.') : ''; ?>">
            <input type="hidden" id="v_price" value="<?= isset($product['v_price']) ? $product['v_price'] : 0; ?>">
        </div>

        <div class="form-group">
            <label>Stock</label>
            <input type="text" id="n_stock" readonly value="<?= isset($product['n_stock']) ? $product['n_stock'] : ''; ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <input type="text" id="status" readonly value="<?= isset($product['status']) ? $product['status'] : ''; ?>">
        </div>

        <hr>

        <div class="form-group">
            <label>Qty</label>
            <input type="number" name="n_qty" id="n_qty" min="1" step="1" value="<?= htmlspecialchars($form['n_qty']); ?>" required>
            <span id="qty-status" class="kode-status"></span>
        </div>

        <div class="form-group">
            <label>Diskon (%)</label>
            <input type="number" name="n_diskon" id="n_diskon" min="0" max="100" step="0.01" value="<?= htmlspecialchars($form['n_diskon']); ?>">
        </div>

        <div class="form-group">
            <label>Total Kotor (Harga &times; Qty)</label>
            <input type="text" id="v_subtotal" readonly value="0">
        </div>

        <div class="form-group">
            <label>Diskon (Rp)</label>
            <input type="text" id="v_diskon_rp" readonly value="0">
        </div>

        <div class="form-group">
            <label>Total (Total Kotor - Diskon)</label>
            <input type="text" id="v_total" readonly value="0">
        </div>

        <button type="submit" class="btn-submit" id="btn-submit">Simpan Transaksi</button>
        <a href="<?= site_url('product'); ?>" class="btn-cancel">Batal</a>
    </form>

    <script>
        (function () {
            var kodeInput   = document.getElementById('i_product');
            var status      = document.getElementById('kode-status');
            var submit      = document.getElementById('btn-submit');
            var getDataUrl  = '<?= site_url('product/get_data'); ?>';
            var productFound = <?= isset($product) && $product ? 'true' : 'false'; ?>;

            var eProduct  = document.getElementById('e_product');
            var eCategory = document.getElementById('e_category');
            var vPrice    = document.getElementById('v_price');
            var vPriceDisplay = document.getElementById('v_price_display');
            var nStock    = document.getElementById('n_stock');
            var statusField = document.getElementById('status');

            var qtyInput    = document.getElementById('n_qty');
            var qtyStatus   = document.getElementById('qty-status');
            var diskonInput = document.getElementById('n_diskon');
            var subtotalEl  = document.getElementById('v_subtotal');
            var diskonRpEl  = document.getElementById('v_diskon_rp');
            var totalEl     = document.getElementById('v_total');
            var isQtyInvalid = false;

            function formatRupiah(num) {
                return 'Rp ' + num.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function recalc() {
                var price   = parseFloat(vPrice.value) || 0;
                var qty     = parseFloat(qtyInput.value) || 0;
                var diskon  = parseFloat(diskonInput.value) || 0;

                var subtotal = price * qty;
                var diskonRp = subtotal * diskon / 100;
                var total    = subtotal - diskonRp;

                subtotalEl.value = formatRupiah(subtotal);
                diskonRpEl.value = formatRupiah(diskonRp);
                totalEl.value    = formatRupiah(total);
            }

            function checkQty() {
                var qty   = parseFloat(qtyInput.value) || 0;
                var stock = parseFloat(nStock.value) || 0;

                if (productFound && qty > stock) {
                    isQtyInvalid = true;
                    qtyStatus.textContent = 'Qty melebihi stock yang tersedia (' + stock + ')';
                    qtyStatus.className = 'kode-status kode-status-error';
                    if (submit) { submit.disabled = true; }
                } else {
                    isQtyInvalid = false;
                    qtyStatus.textContent = '';
                    qtyStatus.className = 'kode-status';
                    if (submit) { submit.disabled = false; }
                }
            }

            qtyInput.addEventListener('input', function () {
                recalc();
                checkQty();
            });
            diskonInput.addEventListener('input', recalc);
            recalc(); 
            checkQty();

            
            function setStatus(message, isError) {
                status.textContent = message;
                status.className = 'kode-status' + (isError ? ' kode-status-error' : ' kode-status-ok');
            }

            function clearStatus() {
                status.textContent = '';
                status.className = 'kode-status';
            }

            function clearProductFields() {
                eProduct.value = '';
                eCategory.value = '';
                vPrice.value = 0;
                vPriceDisplay.value = '';
                nStock.value = '';
                statusField.value = '';
                productFound = false;
                recalc();
                checkQty();
            }

            function fetchProduct(kode) {
                var xhr = new XMLHttpRequest();
                xhr.open('POST', getDataUrl, true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.onload = function () {
                    if (xhr.status !== 200) { return; }
                    var data;
                    try { data = JSON.parse(xhr.responseText); } catch (e) { return; }

                    if (!data.found) {
                        clearProductFields();
                        setStatus('Kode produk tidak ditemukan', true);
                        if (submit) { submit.disabled = true; }
                        return;
                    }

                    eProduct.value = data.e_product;
                    eCategory.value = data.e_category || '-';
                    vPrice.value = data.v_price;
                    vPriceDisplay.value = data.v_price.toLocaleString('id-ID', { minimumFractionDigits: 2 });
                    nStock.value = data.n_stock;
                    statusField.value = data.status;
                    productFound = true;

                    clearStatus();
                    if (submit) { submit.disabled = false; }
                    recalc();
                    checkQty();
                };
                xhr.send('i_product=' + encodeURIComponent(kode));
            }

            kodeInput.addEventListener('change', function () {
                var kode = kodeInput.value.trim();

                if (kode === '') {
                    clearProductFields();
                    clearStatus();
                    if (submit) { submit.disabled = false; }
                    return;
                }

                fetchProduct(kode);
            });

          
            if (kodeInput.value.trim() !== '') {
                fetchProduct(kodeInput.value.trim());
            }

            kodeInput.form.addEventListener('submit', function (e) {
                if (!productFound) {
                    e.preventDefault();
                    setStatus('Pilih produk terlebih dahulu', true);
                    kodeInput.focus();
                    return;
                }

                checkQty();
                if (isQtyInvalid) {
                    e.preventDefault();
                    qtyInput.focus();
                }
            });
        })();
    </script>

</body>
</html>
