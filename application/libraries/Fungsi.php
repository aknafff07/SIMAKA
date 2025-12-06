<?php

Class Fungsi {

    protected $ci;

    function __construct(){
        $this->ci = & get_instance();
    }

    function user_login(){
        $this->ci->load->model('user_m');
        $user_id = $this->ci->session->userdata('userid');
        $user_data = $this->ci->user_m->get($user_id)->row();
        return $user_data;
    }

    function PdfGenerator($html,$filename,$paper,$orientation){
        
        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($html);

        $dompdf->setPaper($paper, $orientation);

        $dompdf->render();

        $dompdf->stream($filename, array('Attachment' => 0));
    }

    public function count_stockin()
    {
        $this->ci->load->model('stock_m');
        return $this->ci->stock_m->get_stock_in()->num_rows();
    }
    public function count_stockout()
    {
        $this->ci->load->model('stock_m');
        return $this->ci->stock_m->get_stock_out()->num_rows();
    }

    public function count_karyawan()
    {
        $this->ci->load->model('karyawan_m');
        return $this->ci->karyawan_m->get()->num_rows();
    }

    public function count_penjualan()
    {
        $this->ci->load->model('purchase_m');
        return $this->ci->purchase_m->get()->num_rows();
    }
}