<!-- <?php
// Ambil data flash 'success' ke dalam variabel $success
$success = $this->session->flashdata('success');
// Jika variabel $success ada isinya (tidak null)
if ($success) {
?>
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <i class="icon fa fa-check"></i>
        <?php echo $success; // Tampilkan isi variabel ?>
    </div>
<?php
}

// Lakukan hal yang sama untuk data flash 'error'
$error = $this->session->flashdata('error');
if ($error) {
?>
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <i class="icon fa fa-ban"></i>
        <?php echo strip_tags(str_replace('</p>', '', $error)); ?>
    </div>
<?php
}
?> -->