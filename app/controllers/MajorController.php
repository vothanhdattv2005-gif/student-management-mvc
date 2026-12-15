<?php
require_once __DIR__.'/../models/MajorModel.php';
class MajorController {
private $model;
public function __construct() { if(session_status()===PHP_SESSION_NONE) session_start(); if(!isset($_SESSION['user'])) { header('Location: index.php?action=login'); exit; } $this->model=new MajorModel(new DataBase()); if(empty($_SESSION['majors_csrf'])) $_SESSION['majors_csrf']=bin2hex(random_bytes(32)); }
private function admin(){ if($_SESSION['user']['role']!=='admin'){http_response_code(403);exit('Không có quyền.');} }
private function verify(){ if(!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['majors_csrf'],$_POST['csrf'])){http_response_code(403);exit('Yêu cầu không hợp lệ.');} }
private function redirect($msg){$_SESSION['majors_message']=$msg;header('Location: index.php?action=majors');exit;}
public function index(){ $rows=$this->model->all();$message=$_SESSION['majors_message']??'';unset($_SESSION['majors_message']);require __DIR__.'/../views/majors/index.php';}
public function create(){ $this->form(null); }
public function edit($id=null){$this->admin();if(!is_string($id)||!($row=$this->model->findById($id)))$this->redirect('Không tìm thấy dữ liệu.');$this->form($row);}
private function form($row){$this->admin();$editing=$row!==null;$data=$row??['major_code'=>'','major_name'=>''];$error='';if($_SERVER['REQUEST_METHOD']==='POST'){$this->verify();foreach(['major_code', 'major_name'] as $field){if($editing&&$field==='major_code')continue;$data[$field]=is_string($_POST[$field]??null)?($field==='password'?$_POST[$field]:trim($_POST[$field])):'';} $id=$data['major_code']; if(!preg_match('/^[A-Za-z0-9_-]{1,5}$/D',$id) || $data['major_name']==='' || mb_strlen($data['major_name'])>100)$error='Dữ liệu không hợp lệ. Kiểm tra các trường nhập.'; elseif(!$editing&&$this->model->findById($id))$error='Mã hoặc tên đăng nhập đã tồn tại.';  if(!$error){try{$this->model->save($id,$data,$editing);$this->redirect('Lưu thành công.');}catch(PDOException $e){$error='Không thể lưu dữ liệu.';}}}require __DIR__.'/../views/majors/form.php';}
public function delete($id=null){$this->admin();if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;} $this->verify();  try{$ok=is_string($id)&&$this->model->delete($id);}catch(PDOException $e){$ok=false;} $this->redirect($ok?'Xóa thành công.':'Không thể xóa: dữ liệu không tồn tại hoặc đang được sử dụng.');}
}
