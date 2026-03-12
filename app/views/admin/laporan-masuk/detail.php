<div class="container">
    <div class="row">
        <div class="col-6">
            <div class="card">
                <div class="card-header">
                    <h5>Detail Laporan</h5>
                </div>
                <div class="card-body">
                    <h3 class="fw-bold text-center mb-3"><?=$data['laporan']['judul']; ?></h3>
                    <p><?=$data['laporan']['aduan']; ?></p>
                    <br>
                    <div class="row">
                        <div class="col-6"><p>Laporan Dari : <?=$data['laporan']['nama']; ?></p></div>
                        <div class="col-6 text-end">
                            <p>Dibuat pada : <?=$data['laporan']['tanggal_aduan']; ?></p>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card">
                <div class="card-header">
                    <h5>Kolom tangapan</h5>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/tanggapan/store/<?= $data['laporan']['id_aduan']?>" method="post">
                        <div class="form-group">
                            <label for="">tangapan</label>
                            <textarea name="tanggapan" id="" cols="30" rows="10" class="form-control"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="">tanggal tangapan</label>
                            <input type="date" name="tanggal_tanggapan" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary">kirim</button>
                        
                    </div>
                        

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>