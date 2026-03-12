<div class="container-fluid">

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
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($data['aduan'] as $aduan) : ?>
                        <tr>
                            <th scope="row"><?= $i++; ?></th>
                            <td><?= $aduan['nama']; ?></td>
                            <td><?= $aduan['email']; ?></td>
                            <td><?= $aduan['judul']; ?></td>
                            <td><?= $aduan['tanggal_aduan']; ?></td>
                            <td><?= $aduan['aduan']; ?></td>
                        </tr>
                    <?php endforeach ?>

            </table>
        </div>
    </div>
</div>