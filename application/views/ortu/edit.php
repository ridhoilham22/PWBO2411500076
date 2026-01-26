<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Header -->
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Edit Data Orang Tua</h1>
    </div>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="container-fluid">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Orang Tua</h5>
          <br>

          <form method="post">

            <!-- Nama Ibu -->
            <div class="mb-3">
              <label>Nama Ibu</label>
              <input type="text" name="nama_ibu" class="form-control" 
                     value="<?= $ortu['nama_ibu']; ?>" required>
            </div>

            <!-- Nama Ayah -->
            <div class="mb-3">
              <label>Nama Ayah</label>
              <input type="text" name="nama_ayah" class="form-control" 
                     value="<?= $ortu['nama_ayah']; ?>" required>
            </div>

            <!-- Hubungan -->
            <div class="mb-3">
              <label>Hubungan</label>
              <input type="text" name="hubungan" class="form-control" 
                     value="<?= $ortu['hubungan']; ?>" required>
            </div>

            <!-- Telp -->
            <div class="mb-3">
              <label>Telp</label>
              <input type="text" name="telp" class="form-control" 
                     value="<?= $ortu['telp']; ?>" required>
            </div>

            <!-- Alamat -->
            <div class="mb-3">
              <label>Alamat</label>
              <textarea name="alamat" class="form-control" rows="3" required><?= $ortu['alamat']; ?></textarea>
            </div>

            <a href="<?= base_url('ortu'); ?>" class="btn btn-danger">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

          </form>

        </div>
      </div>

    </div>
  </div>

</div>
