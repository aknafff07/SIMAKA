<section class="content-header">
    <h1>Mata Kuliah
        <small>Data Mata Kuliah</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i></a></li>
        <li class="active">Mata Kuliah</li>
    </ol>
</section>

<section class="content">
    <div class="box">
        <div class="box-header">
            <h3 class="box-title"><?=ucfirst($page)?> Mata Kuliah</h3>
            <div class="pull-right">
                <a href="<?=site_url('matakuliah') ?>" class="btn btn-warning btn-flat">
                    <i class="fa fa-undo"></i> Back
                <a>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <form action="<?=site_url('matakuliah/process') ?>" method="post">
                        <div class="form-group <?=form_error('kode_matakuliah') ? 'has-error' : ''?>">
                            <label>Kode Mata Kuliah *</label>
                            <input type="hidden" name="page" value="<?=$page?>">
                            <input type="hidden" name="kode_matakuliah_lama" value="<?=$row->kode_matakuliah?>">
                            <input type="text" name="kode_matakuliah" value="<?=$row->kode_matakuliah?>" class="form-control" required>
                            <?=form_error('kode_matakuliah')?>
                        </div>
                        <div class="form-group <?=form_error('nama_matakuliah') ? 'has-error' : ''?>">
                            <label>Nama Mata Kuliah *</label>
                            <input type="text" name="nama_matakuliah" value="<?=$row->nama_matakuliah?>" class="form-control" required>
                            <?=form_error('nama_matakuliah')?>
                        </div>
                        <div class="form-group <?=form_error('semester') ? 'has-error' : ''?>">
                            <label>Semester *</label>
                            <input type="number" name="semester" value="<?=$row->semester?>" class="form-control" required>
                            <?=form_error('semester')?>
                        </div>

                        <div class="form-group <?=form_error('kode_jurusan') ? 'has-error' : ''?>">
                            <label>Jurusan *</label>
                            <select name="kode_jurusan" class="form-control" required>
                                <option value="">- Pilih Jurusan -</option>
                                <?php foreach($jurusan->result() as $jrs) { ?>
                                    <option value="<?=$jrs->kode_jurusan?>" <?=$row->kode_jurusan == $jrs->kode_jurusan ? 'selected' : ''?>>
                                        <?=$jrs->nama_jurusan?>
                                    </option>
                                <?php } ?>
                            </select>
                            <?=form_error('kode_jurusan')?>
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