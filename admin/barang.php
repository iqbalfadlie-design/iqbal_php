<main id="main" class="main">

    <div class="pagetitle">
      <h1>Barang</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Data Barang</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-12">
          <div class="row">

            <!-- Sales Card -->
            <div class="col-xxl-12 col-md-12">
              <div class="card info-card sales-card">

               

                <div class="card-body">
                  <h5 class="card-title">Data barang</h5>
                  <button type="button" class="btn btn-primary btn-sm mb-2" data-bs-toggle="modal" data-bs-target="#exampleModal"> <i class="bi bi-file-image"></i> Tambah Barang</button>

                  <?php
                  include '../conf/msg.php';
                  ?>

                <table class="table">
                    <thead>
                    <tr>
                        <th scope="col">Nama Barang</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Berat</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Harga</th>
                        <th scope="col">#</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php
                        include '../conf/koneksi.php';
                        $data = mysqli_query($koneksi,"select* from barang ");
                        while ($d=mysqli_fetch_array($data)) {
                        
                        ?>
                    <tr>
                        <td ><?=$d['nama_barang']?></th>
                        <td><img src="../produk/<?=$d['image']?>" alt="" height="35px"></td>
                        <td><?=$d['berat']?></td>
                        <td><?=$d['deskripsi']?></td>
                        <td><?=$d['stok']?></td>
                        <td><?=rupiah($d['harga_sewa'])?></td>
                        <td>
                            <a href="index.php?page=edit_barang&id_barang=<?$d['id_barang']?>"><span class="badge bg-success"><i class="bi bi-pencil"></i> Edit</span></a>
                            <a href="delete_barang.php?id_barang=<?=$d['id_barang']?>"><span class="badge bg-danger"><i class="bi bi-trash"></i> Hapus</span></a>
                        </td>
                        </tr>
                    <?php
                        }
                    ?>
                    
                    </tbody>
                </table>
                 
                </div>

              </div>
            </div><!-- End Sales Card -->

          </div>
        </div><!-- End Left side columns -->

       
         
        </div><!-- End Right side columns -->

      </div>
    </section>

  </main><!-- End #main -->

  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Barang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        
      </div>
      <form action="tambah_barang.php" method="post" enctype="multipart/form-data">
      <div class="modal-body">
        
      <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Nama Barang</label>
            <div class="col-sm-10">
                  <input type="text" class="form-control" id="inputText" name="nama" required>
              </div>
            </div>

            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Berat</label>
            <div class="col-sm-10">
                  <input type="number" class="form-control" id="inputText" name="berat" required>
              </div>
            </div>

            

            
            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Deskripsi</label>
            <div class="col-sm-10">
            <textarea class="form-control" style="height: 100px"name="deskripsi"></textarea>
              </div>
            </div>

            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Stokk</label>
            <div class="col-sm-10">
                  <input type="number" class="form-control" id="inputText" name="stok" required>
              </div>
            </div>

            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Harga Sewa</label>
            <div class="col-sm-10">
                  <input type="number" class="form-control" id="inputText" name="harga" required>
              </div>
            </div>

            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Foto</label>
            <div class="col-sm-10">
                  <input type="file" class="form-control" id="inputText" name="foto" required>
              </div>
            </div>

            


            


      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Tambah Data</button>
      </div>
      </form>
    </div>
  </div>
</div>