<?php

// Fungsi untuk mengatur notifikasi
function set_notif($type, $message)
{
    // Dapatkan instance CodeIgniter
    $CI = & get_instance();
    
    // Siapkan data notifikasi dalam array
    $notif = [
        'type' => $type,       // Tipe notifikasi (success atau error)
        'message' => $message // Isi pesannya
    ];
    
    // Simpan ke session sebagai userdata biasa
    $CI->session->set_userdata('notification', $notif);
}

// Fungsi untuk menampilkan notifikasi
function display_notif()
{
    // Dapatkan instance CodeIgniter
    $CI = & get_instance();
    
    // Cek apakah ada session notifikasi
    if ($CI->session->has_userdata('notification')) {
        // Ambil data notifikasi dari session
        $notif = $CI->session->userdata('notification');
        
        // Tentukan class alert berdasarkan tipe notifikasi
        if ($notif['type'] == 'success') {
            $alert_class = 'alert-success';
            $icon_class = 'fa-check';
        } else {
            $alert_class = 'alert-danger';
            $icon_class = 'fa-ban';
        }

        // Tampilkan HTML notifikasinya
        echo '
        <div class="alert ' . $alert_class . ' alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <i class="icon fa ' . $icon_class . '"></i> ' . $notif['message'] . '
        </div>
        ';

        // !! BAGIAN PENTING: Hapus session notifikasi agar tidak muncul lagi !!
        $CI->session->unset_userdata('notification');
    }
}