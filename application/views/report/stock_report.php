<section class="content-header">
  <h1>Stock Products
      <small>Daftar Stock Barang</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i></a></li>
    <li class="active">Barang</li>
  </ol>
</section>


<section class="content">
      <div class="box">
            <div class="box-header">
                <h3 class="box-title">Data Barang</h3>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Produk</th>
                            <th>Jenis</th>
                            <th>Unit</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                        <?php $no = 1;
                        foreach($row->result() as $key => $data) { ?>
                        <tr>
                            <td><?=$no++ ?>.</td>
                            <td><?=$data->code ?></td>
                            <td><?=$data->product_name ?></td>
                            <td><?=$data->jenis_name ?></td>
                            <td><?=$data->unit_name ?></td>
                            <td class="text-right"><?=$data->stock ?></td>
                        </tr>
                        <?php 
                        } ?>
                    </tbody>
                   
                </table>
            </div>
      </div>  
</section>    



