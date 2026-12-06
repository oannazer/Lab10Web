<?php
function validasi_barang(array $values): array
{
    $errors = [];
    if (($values['nama'] ?? '') === '' || strlen((string) $values['nama']) > 30) {
        $errors[] = 'Nama barang wajib diisi dan maksimal 30 karakter.';
    }
    if (!in_array($values['kategori'] ?? '', ['Komputer', 'Elektronik', 'Hand Phone'], true)) {
        $errors[] = 'Pilih kategori barang yang tersedia.';
    }
    foreach (['harga_beli' => 'Harga beli', 'harga_jual' => 'Harga jual'] as $key => $label) {
        if (!preg_match('/^\d{1,10}$/', (string) ($values[$key] ?? ''))) {
            $errors[] = $label . ' harus berupa bilangan bulat positif.';
        }
    }
    if (!preg_match('/^\d{1,4}$/', (string) ($values['stok'] ?? ''))) {
        $errors[] = 'Stok harus berupa bilangan bulat dari 0 sampai 9999.';
    }
    return $errors;
}

function render_product_form(array $values, array $errors, string $title): void
{
    $form = new Form(url('barang/' . ($title === 'Ubah barang' ? 'ubah' : 'tambah'), $title === 'Ubah barang' ? ['id' => (int) $values['id_barang']] : []), 'Simpan barang');
    $form->setValues($values);
    $form->addField('nama', 'Nama barang', 'text', [], ['required' => true, 'maxlength' => 30]);
    $form->addField('kategori', 'Kategori', 'select', ['' => 'Pilih kategori', 'Komputer' => 'Komputer', 'Elektronik' => 'Elektronik', 'Hand Phone' => 'Hand Phone'], ['required' => true]);
    $form->addField('harga_beli', 'Harga beli', 'text', [], ['required' => true, 'placeholder' => 'Contoh: 1500000']);
    $form->addField('harga_jual', 'Harga jual', 'text', [], ['required' => true, 'placeholder' => 'Contoh: 1800000']);
    $form->addField('stok', 'Stok', 'text', [], ['required' => true, 'placeholder' => 'Jumlah unit']);
    echo '<section class="page-heading"><h1>' . e($title) . '</h1><p>Form dinamis merender field dan data tersimpan melalui class Database.</p></section><section class="panel form-panel">';
    form_errors($errors);
    $form->displayForm(csrf_token());
    echo '</section>';
}
