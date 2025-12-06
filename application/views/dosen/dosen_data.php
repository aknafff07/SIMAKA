<section class="content-header">
    <h1>Dosen
        <small>Data Dosen</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i></a></li>
        <li class="active">Dosen</li>
    </ol>
</section>

<section class="content">
    <?php $this->view('messages') ?>
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Data Dosen</h3>
            <div class="pull-right">
                <a href="<?=site_url('dosen/add') ?>" class="btn btn-primary btn-flat">
                    <i class="fa fa-plus"></i> Tambah Data
                <a>
            </div>
        </div>
        <div class="box-body table-responsive">
            <table class="table table-bordered table-striped" id="table1">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode Dosen</th>
                        <th>Nama Dosen</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach($row->result() as $key => $data) { ?>
                    <tr>
                        <td style="width:5%;"><?=$no++ ?>.</td>
                        <td><?=$data->kode_dosen ?></td>
                        <td><?=$data->nama_dosen ?></td>
                        <td class="text-center" width="160px">
                            <a href="<?=site_url('dosen/edit/'.$data->kode_dosen) ?>" class="btn btn-primary btn-xs">
                                <i class="fa fa-pencil"></i> Update
                            </a>
                            <a href="<?=site_url('dosen/del/'.$data->kode_dosen) ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-danger btn-xs">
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