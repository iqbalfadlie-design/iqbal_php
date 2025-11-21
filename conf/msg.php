<?php
                  if (isset($_GET['msg'])) {
                    $msg= $_GET['msg'];
                    if ($msg=='add') {
                      ?>
                      <div class="alert alert-primary alert-dismissible fade show" role="alert">
                Data berhasil di tambahkan...
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    }

                    if ($msg=='change') {
                      ?>
                      <div class="alert alert-success alert-dismissible fade show" role="alert">
                Data berhasil di ubah...
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    }

                    if ($msg=='delete') {
                      ?>
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Data berhasil di hapus...
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                    if ($msg=='ekstensi') {
                      ?>
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                format file harus jpeg atau jpg...
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                    if ($msg=='ukuran') {
                      ?>
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                file tidak lebih dari 2 MB...
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                    if ($msg=='email') {
                      ?>
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Email sudah terdaftar
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                    if ($msg=='hp') {
                      ?>
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                no Handphone sudah terdaftar
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                    if ($msg=='register') {
                      ?>
                      <div class="alert alert-primary alert-dismissible fade show" role="alert">
                Registrasi Sukses, silahkan Login
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                    if ($msg=='loged') {
                      ?>
                      <div class="alert alert-primary alert-dismissible fade show" role="alert">
                berhasil Login silahkan belanja...
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                    if ($msg=='logfailed') {
                      ?>
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                email dan password salah
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                    if ($msg=='logout') {
                      ?>
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Anda Telah Log Out
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                    if ($msg=='unlogin') {
                      ?>
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                anda belom login
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
                      
                      <?php
                      
                    } 
                  }
                  ?>