<div class="container-fluid">
    <div class="row">
        <div class="col">
            <div class="card mb-4">
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Nama Pengadu</th>
                                <th scope="col">Isi Aduan</th>
                                <th scope="col">Petugas</th>
                                <th scope="col">Tanggal Ditanggapi</th>
                                <th scope="col">Status</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($data['laporan'] as $laporan) : ?>
                                <tr>
                                    <th scope="row"><?= $i++; ?></th>
                                    <td><?= $laporan['nama']; ?></td>
                                    <td><?= $laporan['aduan']; ?></td>
                                    <td><?= $laporan['nama_petugas']; ?></td>
                                    <td><?= $laporan['tanggal_tanggapan']; ?></td>
                                    <td><?= $laporan['status']; ?></td>
                                </tr>
                            <?php endforeach ?>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>