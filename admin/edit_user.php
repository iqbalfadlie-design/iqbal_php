<?php
$id_user = $_GET['id_user'];
include '../conf/koneksi.php';
$data = mysqli_query($koneksi,"select * from user where id_user ='$id_user'" );
$user = mysqli_fetch_array($data);
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Ubah Admin</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Ubah Data Admin</li>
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
                  <h5 class="card-title">Data Admin</h5>
                  
                  <form action="ubah_user.php" method="post">


                  <input type="text" name="id_user" id="" value="<?=$id_user?>" hidden>
                  <div class="row mb-3">
                    <label for="inputEmail3" class="col-sm-2 col-form-label">Nama lengkap</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="inputText" name="nama" value="<?=$user['nama_user']?>" required>
                        </div>
                        </div>

                        <div class="row mb-3">
                    <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                            <input type="email" class="form-control" id="inputText" name="email" value="<?=$user['email']?>" required>
                        </div>
                        </div>

                        <div class="row mb-3">
                    <label for="inputEmail3" class="col-sm-2 col-form-label">Handphone</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" id="inputText" name="hp" value="<?=$user['no_hp']?>" required>
                        </div>
                        </div>

                        <div class="row mb-3">
                    <label for="inputEmail3" class="col-sm-2 col-form-label">Jenis Kelamin</label>
                        <div class="col-sm-10">
                        <select id="inputState" class="form-select" name="jenkel">
                                <option value="Laki-laki"<?php if ($user['jenkel']=='Laki-laki') {
                                    echo 'selected';
                                } ?>>Laki-laki</option>
                                <option value="Perempuan" <?php if ($user['jenkel']=='Perempuan') {
                                    echo 'selected';
                                } ?>>Perempuan</option>
                                <option></option>
                                </select>
                        </div>
                        </div>

                        <div class="row mb-3">
                    <label for="inputEmail3" class="col-sm-2 col-form-label">Alamat</label>
                        <div class="col-sm-10">
                        <textarea class="form-control" style="height: 100px"name="alamat"><?=$user['alamat']?></textarea>
                        </div>
                        </div> 

                        <button type="submit " class="btn btn-primary">Ubah Data</button>        
                                

                  </form>
                 
                  

                
                 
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
        <h5 class="modal-title" id="exampleModalLabel">Tambah Admin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        
      </div>
      <form action="tambah_admin.php" method="post">
      <div class="modal-body">
        
      <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Nama lengkap</label>
            <div class="col-sm-10">
                  <input type="text" class="form-control" id="inputText" name="nama" required>
              </div>
            </div>

            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
            <div class="col-sm-10">
                  <input type="email" class="form-control" id="inputText" name="email" required>
              </div>
            </div>

            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Handphone</label>
            <div class="col-sm-10">
                  <input type="number" class="form-control" id="inputText" name="hp" required>
              </div>
            </div>

            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Jenis Kelamin</label>
            <div class="col-sm-10">
            <select id="inputState" class="form-select" name="jenkel">
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                     <option></option>
                    </select>
              </div>
            </div>

            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Alamat</label>
            <div class="col-sm-10">
            <textarea class="form-control" style="height: 100px"name="alamat"></textarea>
              </div>
            </div>

            <div class="row mb-3">
        <label for="inputEmail3" class="col-sm-2 col-form-label">Password</label>
            <div class="col-sm-10">
                  <input type="password" class="form-control" id="inputText" name="password" required>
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