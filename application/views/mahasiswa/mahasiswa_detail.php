<section class="content-header">
    <h1>Detail Mahasiswa
        <small>Informasi Lengkap</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i></a></li>
        <li><a href="<?=site_url('mahasiswa')?>">Mahasiswa</a></li>
        <li class="active">Detail</li>
    </ol>
</section>

<section class="content">
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Detail Data Mahasiswa</h3>
            <div class="pull-right">
                <a href="<?=site_url('mahasiswa') ?>" class="btn btn-warning btn-flat">
                    <i class="fa fa-undo"></i> Kembali
                <a>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <table class="table table-bordered">
                        <tr>
                            <td style="width: 25%;"><b>NIRM</b></td>
                            <td><?=$row->nirm?></td>
                        </tr>
                        <tr>
                            <td><b>Nama Lengkap</b></td>
                            <td><?=$row->nama_mahasiswa?></td>
                        </tr>
                        <tr>
                            <td><b>Alamat</b></td>
                            <td><?=$row->alamat?></td>
                        </tr>
                        <tr>
                            <td><b>Kota</b></td>
                            <td><?=$row->kota?></td>
                        </tr>
                        <tr>
                            <td><b>Jenis Kelamin</b></td>
                            <td><?=$row->jenis_kelamin?></td>
                        </tr>
                        <tr>
                            <td><b>Tempat, Tanggal Lahir</b></td>
                            <td><?=$row->tempat_lahir?>, <?=date('d F Y', strtotime($row->tanggal_lahir))?></td>
                        </tr>
                        <tr>
                            <td><b>Jurusan</b></td>
                            <td><?=$row->nama_jurusan?></td>
                        </tr>
                        <tr>
                            <td><b>IPK Akhir</b></td>
                            <td><?=$row->ipk_akhir?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>