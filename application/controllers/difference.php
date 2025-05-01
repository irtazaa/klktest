<?php
 
if ( !defined('BASEPATH')) exit('No direct script access allowed');
class difference extends CI_Controller {
public function __construct(){
parent::__construct();
$this->load->model('differences');
        
}
public function index()
{
$data['item'] =$this->differences->loaddata();
$this->load->view('template/header');
$this->load->view('difference',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer');

}

public function balance(){
    if (isset($_POST)) {
        $vrnoa = $_POST['vrnoa'];
        $qty = $_POST['qty'];
        $balance = $_POST['balance'];
        $sum=$this->differences->balance($vrnoa,$qty,$balance);
        $json = json_encode($sum);
        echo $json;
    }
    }






}
?>