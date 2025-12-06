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
    <div class="box">
        <div class="box-header">
            <h3 class="box-title"><?=ucfirst($page)?> Mahasiswa</h3>
            <div class="pull-right">
                <a href="<?=site_url('mahasiswa') ?>" class="btn btn-warning btn-flat">
                    <i class="fa fa-undo"></i> Back
                <a>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6 col-md-offset-3">
                    <form action="<?=site_url('mahasiswa/process') ?>" method="post">
                        <div class="form-group <?=form_error('nirm') ? 'has-error' : ''?>">
                            <label>NIRM *</label>
                            <input type="hidden" name="page" value="<?=$page?>">
                            <input type="hidden" name="nirm_lama" value="<?=$row->nirm?>">
                            <input type="text" name="nirm" value="<?=$row->nirm?>" class="form-control" required <?=$page == 'edit' ? 'readonly' : ''?>>
                            <?=form_error('nirm')?>
                        </div>
                        <div class="form-group <?=form_error('nama_mahasiswa') ? 'has-error' : ''?>">
                            <label>Nama Mahasiswa *</label>
                            <input type="text" name="nama_mahasiswa" value="<?=$row->nama_mahasiswa?>" class="form-control" required>
                            <?=form_error('nama_mahasiswa')?>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control"><?=$row->alamat?></textarea>
                        </div>
                         <div class="form-group">
                            <label>Kota</label>
                            <input type="text" name="kota" value="<?=$row->kota?>" class="form-control">
                        </div>
                        <div class="form-group <?=form_error('jenis_kelamin') ? 'has-error' : ''?>">
                            <label>Jenis Kelamin *</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">- Pilih -</option>
                                <option value="Pria" <?=$row->jenis_kelamin == 'Pria' ? 'selected' : ''?>>Pria</option>
                                <option value="Wanita" <?=$row->jenis_kelamin == 'Wanita' ? 'selected' : ''?>>Wanita</option>
                            </select>
                             <?=form_error('jenis_kelamin')?>
                        </div>
                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" value="<?=$row->tempat_lahir?>" class="form-control">
                        </div>
                        <div class="form-group <?=form_error('tanggal_lahir') ? 'has-error' : ''?>">
                            <label>Tanggal Lahir *</label>
                            <input type="date" name="tanggal_lahir" value="<?=$row->tanggal_lahir?>" class="form-control" required>
                             <?=form_error('tanggal_lahir')?>
                        </div>
                        <div class="form-group <?=form_error('ipk_akhir') ? 'has-error' : ''?>">
                            <label>IPK Akhir *</label>
                            <input type="number" step="0.01" name="ipk_akhir" value="<?=$row->ipk_akhir?>" class="form-control" required>
                             <?=form_error('ipk_akhir')?>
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