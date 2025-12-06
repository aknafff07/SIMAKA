<section class="content-header">
    <h1>Mahasiswa
        <small>Data Mahasiswa</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i></a></li>
        <li class="active">Mahasiswa</li>
    </ol>
</section>

<section class="content">
    <?php $this->view('messages') ?>
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Data Mahasiswa</h3>
            <div class="pull-right">
                <a href="<?=site_url('mahasiswa/add') ?>" class="btn btn-primary btn-flat">
                    <i class="fa fa-plus"></i> Tambah Data
                <a>
            </div>
        </div>
        <div class="box-body table-responsive">
            <table class="table table-bordered table-striped" id="table1">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NIRM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Jurusan</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach($row->result() as $key => $data) { ?>
                    <tr>
                        <td style="width:5%;"><?=$no++ ?>.</td>
                        <td><?=$data->nirm ?></td>
                        <td><?=$data->nama_mahasiswa ?></td>
                        <td><?=$data->jenis_kelamin ?></td>
                        <td><?=$data->nama_jurusan ?></td> 
                        <td class="text-center" width="240px">
                            <a href="<?=site_url('mahasiswa/detail/'.$data->nirm) ?>" class="btn btn-info btn-xs">
                                <i class="fa fa-eye"></i> Detail
                            </a>

                            <a href="<?=site_url('mahasiswa/edit/'.$data->nirm) ?>" class="btn btn-primary btn-xs">
                                <i class="fa fa-pencil"></i> Update
                            </a>
                            <a href="<?=site_url('mahasiswa/del/'.$data->nirm) ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-danger btn-xs">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>