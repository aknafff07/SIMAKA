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
    <div class="box">
        <div class="box-header">
            <h3 class="box-title"><?=ucfirst($page)?> Dosen</h3>
            <div class="pull-right">
                <a href="<?=site_url('dosen') ?>" class="btn btn-warning btn-flat">
                    <i class="fa fa-undo"></i> Back
                <a>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <form action="<?=site_url('dosen/process') ?>" method="post">
                        <div class="form-group <?=form_error('kode_dosen') ? 'has-error' : ''?>">
                            <label>Kode Dosen *</label>
                            <input type="hidden" name="page" value="<?=$page?>">
                            <input type="hidden" name="kode_dosen_lama" value="<?=$row->kode_dosen?>">
                            <input type="text" name="kode_dosen" value="<?=$row->kode_dosen ?>" class="form-control" required>
                            <?=form_error('kode_dosen')?>
                        </div>
                        <div class="form-group <?=form_error('nama_dosen') ? 'has-error' : ''?>">
                            <label>Nama Dosen *</label>
                            <input type="text" name="nama_dosen" value="<?=$row->nama_dosen ?>" class="form-control" required>
                            <?=form_error('nama_dosen')?>
                        </div>
                        <div class="form-group">
                            <button type="submit" name="<?=$page?>" class="btn btn-success btn-flat">
                                <i class="fa fa-paper-plane"></i> Save
                            </button>
                            <button type="Reset" class="btn btn-flat">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>