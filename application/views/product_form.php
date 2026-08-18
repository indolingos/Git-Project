<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($product) ? 'Edit' : 'Tambah'; ?> Product</title>
    <style>
        .kode-status {
            display: block;
            font-size: 0.85em;
            margin-top: 4px;
        }
        .kode-status-error {
            color: #d9534f;
        }
        .kode-status-ok {
            color: #5cb85c;
        }
    </style>
</head>
<body>

    <h2><?= isset($product) ? 'Edit' : 'Tambah'; ?> Master Product</h2>

    <?php if (!empty($error)): ?>
        <div class="form-error"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Kode Produk</label>
            <input type="text" name="i_product" id="i_product" value="<?= isset($product) ? htmlspecialchars($product['i_product']) : ''; ?>" required <?= isset($product) ? 'readonly' : ''; ?> autocomplete="off">
            <span id="kode-status" class="kode-status"></span>
        </div>

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="e_product" value="<?= isset($product) ? htmlspecialchars($product['e_product']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="id_category" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id_category']; ?>" <?= (isset($product) && $product['id_category'] == $cat['id_category']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cat['e_category']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="v_price" value="<?= isset($product) ? $product['v_price'] : ''; ?>" min="0" step="0.01" required>
        </div>

        <div class="form-group">
            <label>Stock</label>
            <input type="number" name="n_stock" value="<?= isset($product) ? $product['n_stock'] : ''; ?>" min="0" step="1" required>
        </div>

        <button type="submit" class="btn-submit" id="btn-submit">Simpan</button>
        <a href="<?= site_url('product'); ?>" class="btn-cancel">Batal</a>
    </form>

    <?php if (!isset($product)): ?>
    <script>
        (function () {
            var input   = document.getElementById('i_product');
            var status  = document.getElementById('kode-status');
            var submit  = document.getElementById('btn-submit');
            var checkUrl = '<?= site_url('product/check_kode'); ?>';
            var debounceTimer = null;
            var isDuplicate = false;

            function setStatus(message, isError) {
                status.textContent = message;
                status.className = 'kode-status' + (isError ? ' kode-status-error' : ' kode-status-ok');
            }

            function clearStatus() {
                status.textContent = '';
                status.className = 'kode-status';
            }

            function checkKode(kode) {
                var xhr = new XMLHttpRequest();
                xhr.open('POST', checkUrl, true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.onload = function () {
                    if (xhr.status !== 200) {
                        return;
                    }
                    var data;
                    try {
                        data = JSON.parse(xhr.responseText);
                    } catch (e) {
                        return;
                    }
                    if (data.exists) {
                        isDuplicate = true;
                        setStatus('Kode sudah dipakai, coba yang lain', true);
                        if (submit) { submit.disabled = true; }
                    } else {
                        isDuplicate = false;
                        clearStatus();
                        if (submit) { submit.disabled = false; }
                    }
                };
                xhr.send('i_product=' + encodeURIComponent(kode));
            }

            input.addEventListener('keyup', function () {
                var kode = input.value.trim();

                clearTimeout(debounceTimer);

                if (kode === '') {
                    clearStatus();
                    isDuplicate = false;
                    if (submit) { submit.disabled = false; }
                    return;
                }

                debounceTimer = setTimeout(function () {
                    checkKode(kode);
                }, 400);
            });

            input.addEventListener('blur', function () {
                var kode = input.value.trim();
                clearTimeout(debounceTimer);
                if (kode !== '') {
                    checkKode(kode);
                }
            });

            input.form.addEventListener('submit', function (e) {
                if (isDuplicate) {
                    e.preventDefault();
                    setStatus('Kode sudah dipakai, coba yang lain', true);
                    input.focus();
                }
            });
        })();
    </script>
    <?php endif; ?>

</body>
</html>