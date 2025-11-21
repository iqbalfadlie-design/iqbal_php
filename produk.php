<div class="untree_co-section product-section before-footer-section">
		    <div class="container">
		      	<div class="row">
				  <?php
					$barang= mysqli_query($koneksi,"select * from barang order by id_barang desc ");
					while ($b = mysqli_fetch_array($barang)) {
					?>

		      		<!-- Start Column 1 -->
					<div class="col-12 col-md-4 col-lg-3 mb-5">
						<a class="product-item" href="#">
							<img src="produk/<?=$b['image']?>" class="img-fluid product-thumbnail">
							<h3 class="product-title"><?=$b['nama_barang']?></h3>
							<strong class="product-price"><?=rupiah($b['harga_sewa'])?></strong>

							<span class="icon-cross">
								<img src="images/cross.svg" class="img-fluid">
							</span>
						</a>
					</div> 
					<!-- End Column 1 -->
					<?php
					}
					?>

		      	</div>
		    </div>
		</div>


		