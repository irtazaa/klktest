<?php
 

 if ( !defined('BASEPATH')) exit('No direct script access allowed');
class Consumption extends CI_Controller {
public function __construct() {
parent::__construct();
$this->load->model('accounts');
$this->load->model('items');
$this->load->model('jobs');
$this->load->model('departments');
$this->load->model('purchases');
$this->load->model('ledgers');
$this->load->model('users');
}
public function index() {
unauth_secure();
$data['modules'] = array('inventory/addconsumption');
$data['receivers'] = $this->purchases->fetchByCol('received_by');
$data['itemreceivers'] = $this->purchases->fetchByColFromStkDetail('received_by');
$data['workdetails'] = $this->purchases->fetchByColFromStkDetail('workdetail');
$data['departments'] = $this->departments->fetchAllDepartments();
$data['items'] =[];
$data['title'] = 'Issuance/Consumption Voucher';
$this->load->view('template/header',$data);
$this->load->view('inventory/addconsumption',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);
}

public function rtn() {

$data['modules'] = array('inventory/addconsumptionrtn');
$data['receivers'] = $this->purchases->fetchByCol('received_by');
$data['itemreceivers'] = $this->purchases->fetchByColFromStkDetail('received_by');
$data['departments'] = $this->departments->fetchAllDepartments();
$data['items'] =[];
$data['title'] = 'Issuance Return';
$this->load->view('template/header',$data);
$this->load->view('inventory/addconsumptionrtn',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);
}

public function issue() {

$data['modules'] = array('inventory/consumption_req');
$data['receivers'] = $this->purchases->fetchByCol('received_by');
$data['itemreceivers'] = $this->purchases->fetchByColFromStkDetail('received_by');
$data['departments'] = $this->departments->fetchAllDepartments();
$data['items'] =[];
$data['title'] = 'Issuance Requisition';
$this->load->view('template/header',$data);
$this->load->view('inventory/consumption_req',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);
}

public function getMaxVrno() {
$company_id = $_POST['company_id'];
$result = $this->purchases->getMaxVrno('consumption',$company_id) +1;
$this->output->set_content_type('application/json')->set_output(json_encode($result));
}
public function getMaxVrnoa() {
$company_id = $_POST['company_id'];
$result = $this->purchases->getMaxVrnoa('consumption',$company_id) +1;
$this->output->set_content_type('application/json')->set_output(json_encode($result));
}

public function getMaxVrnoo() {
$company_id = $_POST['company_id'];
$result = $this->purchases->getMaxVrno('consumption_return',$company_id) +1;
$this->output->set_content_type('application/json')->set_output(json_encode($result));
}
public function getMaxVrnoaa() {
$company_id = $_POST['company_id'];
$result = $this->purchases->getMaxVrnoa('consumption_return',$company_id) +1;
$this->output->set_content_type('application/json')->set_output(json_encode($result));
}

public function getMaxVrno_() {
$company_id = $_POST['company_id'];
$result = $this->purchases->getMaxVrno('issue_req',$company_id) +1;
$this->output->set_content_type('application/json')->set_output(json_encode($result));
}
public function getMaxVrnoa_() {
$company_id = $_POST['company_id'];
$result = $this->purchases->getMaxVrnoa('issue_req',$company_id) +1;
$this->output->set_content_type('application/json')->set_output(json_encode($result));
}
public function save() {
if (isset($_POST)) {
$stockmain = $_POST['stockmain'];
$stockdetail = $_POST['stockdetail'];
$vrnoa = $_POST['vrnoa'];
$voucher_type_hidden = $_POST['voucher_type_hidden'];
if ($voucher_type_hidden=='new'){
$vrnoa = $this->purchases->getMaxVrnoa('consumption',$stockmain['company_id']) +1;
}
if(isset($_POST['ledger'])){
$ledger = json_decode($_POST['ledger'],true);
$result = $this->ledgers->save($ledger,$vrnoa,'consumption',$voucher_type_hidden);
}else{
$ledger = "";
}
$result = $this->purchases->save($stockmain,$stockdetail,$vrnoa,'consumption');
$response = array();
if ( $result === false ) {
$response['error'] = 'true';
}else {
$response = $result;
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}

public function savee() {
if (isset($_POST)) {
$stockmain = $_POST['stockmain'];
$stockdetail = $_POST['stockdetail'];
$vrnoa = $_POST['vrnoa'];
$result = $this->purchases->save($stockmain,$stockdetail,$vrnoa,'consumption_return');
$response = array();
if ( $result === false ) {
$response['error'] = 'true';
}else {
$response = $result;
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}

public function save_() {
if (isset($_POST)) {
$stockmain = $_POST['stockmain'];
$stockdetail = $_POST['stockdetail'];
$vrnoa = $_POST['vrnoa'];
$result = $this->purchases->save($stockmain,$stockdetail,$vrnoa,'issue_req');
$response = array();
if ( $result === false ) {
$response['error'] = 'true';
}else {
$response = $result;
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}

public function fetch() {
if (isset( $_POST )) {
$vrnoa = $_POST['vrnoa'];
$company_id = $_POST['company_id'];
$result = $this->purchases->fetch($vrnoa,'consumption',$company_id);
$response = "";
if ( $result === false ) {
$response = 'false';
}else {
$response = $result;
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}
public function delete() {
if (isset( $_POST )) {
$vrnoa = $_POST['vrnoa'];
$company_id = $_POST['company_id'];
$result = $this->purchases->delete($vrnoa,'consumption',$company_id);
$response = "";
if ( $result === false ) {
$response = 'false';
}else {
$response = $result;
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}

public function fetchh() {
if (isset( $_POST )) {
$vrnoa = $_POST['vrnoa'];
$company_id = $_POST['company_id'];
$result = $this->purchases->fetch($vrnoa,'consumption_return',$company_id);
$response = "";
if ( $result === false ) {
$response = 'false';
}else {
$response = $result;
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}

public function fetch_() {
if (isset( $_POST )) {
$vrnoa = $_POST['vrnoa'];
$company_id = $_POST['company_id'];
$result = $this->purchases->fetch_($vrnoa,'issue_req',$company_id);
$response = "";
if ( $result === false ) {
$response = 'false';
}else {
$response = $result;
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}

public function deletee() {
if (isset( $_POST )) {
$vrnoa = $_POST['vrnoa'];
$company_id = $_POST['company_id'];
$result = $this->purchases->delete($vrnoa,'consumption_return',$company_id);
$response = "";
if ( $result === false ) {
$response = 'false';
}else {
$response = $result;
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}

public function delete_() {
if (isset( $_POST )) {
$vrnoa = $_POST['vrnoa'];
$company_id = $_POST['company_id'];
$result = $this->purchases->delete($vrnoa,'issue_req',$company_id);
$response = "";
if ( $result === false ) {
$response = 'false';
}else {
$response = $result;
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}

}

?>