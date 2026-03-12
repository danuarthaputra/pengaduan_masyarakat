<div class="container-fluid">
    <div class="row">
        <div class="col">
            <div class="card mb-4">
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Email</th>
                                <th scope="col">Judul</th>
                                <th scope="col">Tanggal Aduan</th>
                                <th scope="col">Isi Laporan</th>
                                <th scope="col">Status</th>
                                <th scope="col">aksi</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($data['laporan'] as $laporan) : ?>
                                <tr>
                                    <th scope="row"><?= $i++; ?></th>
                                    <td><?= $laporan['nama']; ?></td>
                                    <td><?= $laporan['email']; ?></td>
                                    <td><?= $laporan['judul']; ?></td>
                                    <td><?= $laporan['aduan']; ?></td>
                                    <td><?= $laporan['tanggal_aduan']; ?></td>
                                    <td><?= $laporan['status']; ?></td>
                                    <td><a href="<?= BASE_URL ?>/admin/laporan_masuk_detail/<?= $laporan['id_aduan'];?>" class="btn btn-info">tanggapi</a></td>
                                </tr>
                            <?php endforeach ?>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>