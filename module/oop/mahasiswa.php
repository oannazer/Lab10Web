<?php
$mahasiswa = [
    new Mahasiswa('321510027', 'Oan Najmi Zertho', 'Teknik Informatika'),
    new Mahasiswa('321510028', 'Nadia Putri', 'Sistem Informasi'),
    new Mahasiswa('321510029', 'Raka Pratama', 'Manajemen Informatika'),
];
$mahasiswa[0]->ubahProgramStudi('Teknik Informatika Terapan');
?>
<section class="page-heading"><h1>Class Mahasiswa</h1><p>Constructor menerima NIM, nama, dan program studi. Perubahan program studi pada object pertama tidak mengubah dua object lainnya.</p></section>
<section class="card-grid">
<?php foreach ($mahasiswa as $item): $data = $item->tampilkanData(); ?>
    <article class="panel data-card"><h2><?= e($data['nama']) ?></h2><dl><dt>NIM</dt><dd><?= e($data['nim']) ?></dd><dt>Program Studi</dt><dd><?= e($data['program_studi']) ?></dd></dl></article>
<?php endforeach; ?>
</section>
<pre class="code-block">$mahasiswa[0] = new Mahasiswa('321510027', 'Oan Najmi Zertho', 'Teknik Informatika');
$mahasiswa[0]-&gt;ubahProgramStudi('Teknik Informatika Terapan');</pre>
