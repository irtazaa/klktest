<?php
 
if ( !defined('BASEPATH')) exit('No direct script access allowed');
class stocktransferin extends CI_Controller {
public function __construct(){
parent::__construct();
$this->load->model('stocktransferins');
        
}
public function index() {
unauth_secure();
CheckVoucherRights('navigationvoucher');
$data['no'] =$this->users->unposttransfer();
$data['modules'] = array('inventory/addstocktransferin');
$data['receivers'] = $this->purchases->fetchByCol('received_by');
$data['approvedby'] = $this->purchases->fetchByCol('approved_by');
$data['preparedby'] = $this->purchases->fetchByCol('prepared_by');
$data['departments'] = $this->departments->fetchAllDepartments();
$name = $this->session->userdata('uname'); 	
$data['did']=$this->users->getdepart_id($name);
$data['title'] = "Stock Transfer Voucher";
$this->load->view('template/header',$data);
$this->load->view('inventory/addstocktransferin',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);
}

}
?>