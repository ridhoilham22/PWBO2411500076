<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">

        <div class="col-sm-6">
          <h1 class="m-0">Tambah Data Anak</h1>
        </div>

        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Tambah Data Anak</li>
          </ol>
        </div>

      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tambah Anak</h5>

              <p class="card-text">
                <form method="post" action="">

                  <!-- ID ORTU (SELECT) -->
                  <div class="mb-3">
                    <label for="ortu_id" class="form-label">Nama Ibu</label>
                    <select class="form-control" name="ortu_id" id="ortu_id" required>
                      <option value="" disabled selected>--- Pilih Ortu ---</option>

                      <?php if (!empty($ortu)): ?>
                        <?php foreach ($ortu as $o): ?>
                          <option value="<?= $o['id_ortu']; ?>">
                            <?= $o['nama_ibu'] ?? 'Nama Tidak Ada'; ?>
                          </option>
                        <?php endforeach; ?>
                      <?php endif; ?>

                    </select>
                  </div>

                  <div class="mb-3">
                    <label for="nama_anak" class="form-label">Nama Anak</label>
                    <input type="text" class="form-control" name="nama_anak" id="nama_anak">
                  </div>

                  <div class="mb-3">
                    <label for="nik" class="form-label">Nomor Induk</label>
                    <input type="number" class="form-control" name="nik" id="nik">
                  </div>

                  <div class="mb-3">
                    <label for="jk" class="form-label">Jenis Kelamin</label>
                    <select class="form-control" name="jk" id="jk">
                      <option disabled selected>--- Pilih Jenis Kelamin ---</option>
                      <option value="Laki-Laki">Laki-Laki</option>
                      <option value="Perempuan">Perempuan</option>
                    </select>
                  </div>

                  <div class="mb-3">
                    <label for="bb_lahir" class="form-label">Berat Badan Lahir</label>
                    <input type="text" class="form-control" name="bb_lahir" id="bb_lahir">
                  </div>

                  <div class="mb-3">
                    <label for="tb_lahir" class="form-label">Tinggi Badan Lahir</label>
                    <input type="text" class="form-control" name="tb_lahir" id="tb_lahir">
                  </div>

                  <div class="mb-3">
                    <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" name="tgl_lahir" id="tgl_lahir">
                  </div>

                  <div class="mb-3">
                    <label>Golongan Darah</label>
                    <select name="goldar" class="form-control">
                      <?php foreach (['A','B','AB','O'] as $g): ?>
                        <option value="<?= $g; ?>"
                          <?= (isset($anak['goldar']) && $anak['goldar'] == $g) ? 'selected' : ''; ?>>
                          <?= $g; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>


                  <a href="<?= base_url('anak/tambah'); ?>" class="btn btn-danger">Kembali</a>
                  <button type="submit" class="btn btn-primary">Tambah</button>

                </form>
              </p>

            </div>
          </div>

        </div>
      </div>

    </div>
  </div>

</div>
<!-- /.content-wrapper -->
