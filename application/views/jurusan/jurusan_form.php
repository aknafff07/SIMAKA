<section class="content-header">
    <h1>Jurusan
        <small>Data Jurusan</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i></a></li>
        <li class="active">Jurusan</li>
    </ol>
</section>

<section class="content">
    <div class="box">
        <div class="box-header">
            <h3 class="box-title"><?=ucfirst($page)?> Jurusan</h3>
            <div class="pull-right">
                <a href="<?=site_url('jurusan') ?>" class="btn btn-warning btn-flat">
                    <i class="fa fa-undo"></i> Back
                <a>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <form action="<?=site_url('jurusan/process') ?>" method="post">
                        <div class="form-group <?=form_error('kode_jurusan') ? 'has-error' : ''?>">
                            <label>Kode Jurusan *</label>
                            <input type="hidden" name="page" value="<?=$page?>">
                            <input type="hidden" name="kode_jurusan_lama" value="<?=$row->kode_jurusan?>">
                            <input type="text" name="kode_jurusan" value="<?=$row->kode_jurusan ?>" class="form-control" required>
                            <?=form_error('kode_jurusan')?>
                        </div>
                        <div class="form-group <?=form_error('nama_jurusan') ? 'has-error' : ''?>">
                            <label>Nama Jurusan *</label>
                            <input type="text" name="nama_jurusan" value="<?=$row->nama_jurusan ?>" class="form-control" required>
                            <?=form_error('nama_jurusan')?>
                        </div>
                        <div class="form-group">
                            <button type="submit" name="<?=$page ?>" class="btn btn-success btn-flat">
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