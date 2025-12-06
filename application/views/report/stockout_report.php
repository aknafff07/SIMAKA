<section class="content-header">
  <h1>Stock Out Report
      <small>Daftar Barang Keluar</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i></a></li>
    <li class="active">Barang</li>
  </ol>
</section>


<section class="content">
      <div class="box">
            <div class="box-header">
                <h3 class="box-title">Data Barang Keluar</h3>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Produk</th>
                            <th>Karyawan</th>
                            <th>Qty</th>
                            <th>Input By</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                        <?php $no = 1;
                        foreach($row->result() as $key => $data) { ?>
                        <tr>
                            <td><?=$no++ ?>.</td>
                            <td><?=indo_date($data->date) ?></td>
                            <td><?=$data->product_name ?></td>
                            <td><?=$data->karyawan_name ?></td>
                            <td class="text-right"><?=$data->qty ?></td>
                            <td><?=$data->user_name ?></td>
                        </tr>
                        <?php 
                        } ?>
                    </tbody>
                   
                </table>
            </div>
      </div>  
</section>    



