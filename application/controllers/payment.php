<?php
 

 if ( !defined('BASEPATH')) exit('No direct script access allowed');
class Payment extends CI_Controller {
public function __construct() {
parent::__construct();
$this->load->model('staffs');
$this->load->model('datecloses');
$this->load->model('accounts');
$this->load->model('ledgers');
$this->load->model('payments');
$this->load->model('users');
$this->load->model('levels');


}
public function index() {
unauth_secure();
$data['no_1'] =$this->users->count_unpost();
$data['modules'] = array('accounts/payment');
$data['accountCashs'] = $this->accounts->fetchAll_CashAccount();
$data['l3s'] = $this->levels->fetchAllLevel3();
$data['setting_configur'] = $this->accounts->getsetting_configur();
$data['title'] = 'Cash Voucher';
$this->load->view('template/header',$data);
$this->load->view('accounts/cashpayment',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);

}

public function receipt() {
unauth_secure();
$data['no_1'] =$this->users->count_unpost();
$data['modules'] = array('accounts/payment');
$data['accountCashs'] = $this->accounts->fetchAll_CashAccount();
$data['l3s'] = $this->levels->fetchAllLevel3();
$data['setting_configur'] = $this->accounts->getsetting_configur();
$data['title'] = 'Cash Receipt';
$this->load->view('template/header',$data);
$this->load->view('accounts/cashreceipt',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);

}

public function fetchCashandBank()
{
$from = $_POST['from'];
$to = $_POST['to'];
$sum = $this->payments->fetchCashandBank( $from,$to );
$json = json_encode($sum);
echo $json;
}
public function advance() {
$data['modules'] = array('accounts/advance');

$data['accountCashs'] = $this->accounts->fetchAll_CashAccount();
$data['setting_configur'] = $this->accounts->getsetting_configur();
$data['staffs'] =  $this->staffs->fetchAll();
$data['title'] = 'Employee Advance Voucher';
$this->load->view('template/header',$data);
$this->load->view('accounts/advance',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);
}
public function incentive() {
$data['modules'] = array('accounts/incentive');
$data['accountCashs'] = $this->accounts->fetchAll_CashAccount();
$data['staffs'] =  $this->staffs->fetchAll();
$data['setting_configur'] = $this->accounts->getsetting_configur();
$data['title'] = 'Employee Incentive Voucher';
$this->load->view('template/header',$data);
$this->load->view('accounts/incentive',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);
}

public function penalty() {
$data['modules'] = array('accounts/penalty');
$data['accountCashs'] = $this->accounts->fetchAll_CashAccount();
$data['staffs'] =  $this->staffs->fetchAll();
$data['setting_configur'] = $this->accounts->getsetting_configur();
$data['title'] = 'Employee Plenty Voucher';
$this->load->view('template/header',$data);
$this->load->view('accounts/penalty',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);
}


public function getMaxId() {
if (isset($_POST)) {
$etype = $_POST['etype'];
$company_id = $_POST['company_id'];
$maxId = $this->ledgers->getMaxId($etype,$company_id) +1;
$this->output->set_content_type('application/json')->set_output(json_encode($maxId));
}
}

public function save() {
if (isset($_POST)) {
$saveObj = $_POST['saveObj'];
$dcno = $_POST['dcno'];
$etype = $_POST['etype'];
$voucher_type_hidden = $_POST['voucher_type_hidden'];
$response = array();
$response['error']='';
$chk_date =$_POST['chk_date'];
$vrdate = "2019-01-01";
$vrdate = $saveObj[0]['date'];

if ($voucher_type_hidden == 'new'){
$dcno = $this->ledgers->getMaxId($etype,$saveObj[0]["company_id"]) +1;
$saveObj[0]["dcno"] = $dcno;
}
$result = $this->ledgers->save($saveObj,$dcno,$etype,$voucher_type_hidden);
if ( $result === false ) {
$response['error'] = 'true';
}else {
$response['error'] = 'false';

}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}

public function fetch() {
if (isset($_POST)) {
$dcno = $_POST['dcno'];
$etype = $_POST['etype'];
$company_id = $_POST['company_id'];
$result = $this->ledgers->fetch($dcno,$etype,$company_id);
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
if (isset($_POST)) {
$dcno = $_POST['dcno'];
$etype = $_POST['etype'];
$company_id = $_POST['company_id'];
$result = $this->ledgers->fetch_($dcno,$etype,$company_id);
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

public function deleteVoucher() {
if (isset($_POST)) {
$dcno = $_POST['dcno'];
$etype = $_POST['etype'];
$company_id = $_POST['company_id'];
$result = $this->ledgers->deleteVoucher($dcno,$etype,$company_id);
$response = "";
if ( $result === false ) {
$response = 'false';
}else {
$response = 'true';
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}
public function fetchVoucherRange() {
if (isset($_POST)) {
$etype = $_POST['etype'];
$from = $_POST['from'];
$to = $_POST['to'];
$result = $this->ledgers->fetchVoucherRange($from,$to,$etype,1);
$this->output
->set_content_type('application/json')
->set_output(json_encode($result));
}
}
public function fetchAdvanceReport() {
if (isset($_POST)) {
$pid = $_POST['pid'];
$did = $_POST['did'];
$from = $_POST['from'];
$to = $_POST['to'];
$result = $this->payments->fetchAdvanceReport($from,$to,$did,$pid);
$this->output
->set_content_type('application/json')
->set_output(json_encode($result));
}
}
public function fetchIncentiveReport() {
if (isset($_POST)) {
$pid = $_POST['pid'];
$did = $_POST['did'];
$from = $_POST['from'];
$to = $_POST['to'];
$result = $this->payments->fetchIncentiveReport($from,$to,$pid,$did);
$this->output
->set_content_type('application/json')
->set_output(json_encode($result));
}
}
public function fetchEobiReport() {
if (isset($_POST)) {
$staid = $_POST['staid'];
$did = $_POST['did'];
$from = $_POST['from'];
$to = $_POST['to'];
$result = $this->payments->fetchEobiReport($from,$to,$did,$staid);
$this->output
->set_content_type('application/json')
->set_output(json_encode($result));
}
}
public function fetchSocialSecReport() {
if (isset($_POST)) {
$pid = $_POST['pid'];
$did = $_POST['did'];
$from = $_POST['from'];
$to = $_POST['to'];
$result = $this->payments->fetchSocialSecReport($from,$to,$did,$pid);
$this->output
->set_content_type('application/json')
->set_output(json_encode($result));
}
}
public function chequeIssue()
{
unauth_secure();
$data['modules'] = array('accounts/chequevoucher');
$data['banks'] = $this->accounts->fetchBanks();
$data['setting_configur'] = $this->accounts->getsetting_configur();
$data['l3s'] = $this->levels->fetchAllLevel3();
$data['title'] = 'Cheque Issue';
$this->load->view('template/header',$data);
$this->load->view('accounts/issue_cheque_voucher',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);
}
public function chequeReceive()
{
unauth_secure();
$data['modules'] = array('accounts/rcvchequevoucher');
$data['banks'] = $this->accounts->fetchBanks();
$data['l3s'] = $this->levels->fetchAllLevel3();
$data['setting_configur'] = $this->accounts->getsetting_configur();
$data['title'] = 'Cheque Receive';
$this->load->view('template/header',$data);
$this->load->view('accounts/receive_cheque_voucher',$data);
$this->load->view('template/mainnav');
$this->load->view('template/footer',$data);
}
public function fetchNetChequeSum()
{
$etype = $_POST['etype'];
$company_id = $_POST['company_id'];
$pd_cheque_arr = $this->accounts->fetchNetChequeSum( $etype,$company_id );
$json = json_encode( $pd_cheque_arr );
echo $json;
}
public function fetchChartData()
{
$period = $_POST['period'];
$type = $_POST['etype'];
$company_id = $_POST['company_id'];
$data = $this->payments->fetchChartData($period,$type,$company_id);
$json = json_encode($data);
echo $json;
}
public function fetchTopTenCheques()
{
$etype = $_POST['etype'];
$company_id = $_POST['company_id'];
$date = strtotime("+10 day");
$dateAfterTenDays = date('Y-m-d',$date);
$cheques = $this->accounts->fetchCheques($etype,$dateAfterTenDays,$company_id);
$json = json_encode($cheques);
echo $json;
}
public function saveUnpostPdCheque()
{
if (isset($_POST)) {
$this->ledgers->deleteVoucher($_POST['dcno'],$_POST['etype'],$_POST['company_id']);
$result = $this->accounts->saveCheque($_POST);
$response = array();
if ( $result === false ) {
$response['error'] = 'true';
}else {
$response['error'] = 'false';
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
}
public function savePostPdCheque()
{
$response = array();
$response['error']='';
$chk_date =$_POST['chk_date'];
$vrdate = "2016-01-01";
$vrdate = $_POST['pd_cheque']['mature_date'];
$voucher_type_hidden = $_POST['voucher_type_hidden'];
$DateCloseStatus=false;
if($chk_date!=$vrdate &&$voucher_type_hidden=='edit'){
$DateCloseStatus = $this->datecloses->CheckDateClose($chk_date);
}
if($DateCloseStatus==true){
$response['error'] = 'date close';
}
$DateCloseStatus = $this->datecloses->CheckDateClose($vrdate);
if($DateCloseStatus==true){
$response['error'] = 'date close';
}
if($response['error']!=='date close'){
$this->ledgers->deleteVoucher($_POST['pd_cheque']['dcno'],$_POST['pd_cheque']['etype'],$_POST['pd_cheque']['company_id']);
$effected = $this->ledgers->save($_POST['pledger'],$_POST['pd_cheque']['dcno'],$_POST['pd_cheque']['etype'],$_POST['voucher_type_hidden']);
$result = $this->accounts->saveCheque($_POST['pd_cheque']);
$response = array();
if ( $result === false ) {
$response['error'] = 'true';
}else {
$response['error'] = 'false';
}
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
public function fetchChequeVoucher()
{
$dcno = $_POST['dcno'];
$etype = $_POST['etype'];
$company_id = $_POST['company_id'];
$result = $this->accounts->fetchChequeVoucher( $dcno,$etype,$company_id );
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
public function removeChequeVoucher()
{
$dcno = $_POST['dcno'];

$etype = $_POST['etype'];
$company_id = $_POST['company_id'];
$result = $this->ledgers->deleteVoucher($dcno,$etype,$company_id);
$result = $this->accounts->removeChequeVoucher( $dcno,$etype,$company_id );
$response = "";
if ( $result === false ) {
$response = 'false';
}else {
$response = 'true';
}
$this->output
->set_content_type('application/json')
->set_output(json_encode($response));
}
public function fetchReceiptRangeSum()
{
$from = $_POST['from'];
$to = $_POST['to'];
$sum = $this->payments->fetchReceiptRangeSum( $from,$to );
$json = json_encode($sum);
echo $json;
}
public function fetchPaymentRangeSum()
{
$from = $_POST['from'];
$to = $_POST['to'];
$sum = $this->payments->fetchPaymentRangeSum( $from,$to );
$json = json_encode($sum);
echo $json;
}


public function set_post()
{
    if (isset($_POST)) {
    $dcno = $_POST['dcno'];
    $sum =$this->payments->set_post($dcno);
    $json = json_encode($sum);
    echo $json;
}
}
public function check()
{
if (isset($_POST)) {
    $dcno = $_POST['dcno'];
    $sum=$this->payments->post_chk($dcno);
    $json = json_encode($sum);
    echo $json;
}

}
}

