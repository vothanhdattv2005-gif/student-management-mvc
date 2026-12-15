<?php
require_once __DIR__.'/../models/UserModel.php';
class UserController {
private $model;
public function __construct() { if(session_status()===PHP_SESSION_NONE) session_start(); if(!isset($_SESSION['user'])) { header('Location: index.php?action=login'); exit; } $this->model=new UserModel(new DataBase()); if(empty($_SESSION['users_csrf'])) $_SESSION['users_csrf']=bin2hex(random_bytes(32)); }
private function admin(){ if($_SESSION['user']['role']!=='admin'){http_response_code(403);exit('Không có quyền.');} }
private function verify(){ if(!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['users_csrf'],$_POST['csrf'])){http_response_code(403);exit('Yêu cầu không hợp lệ.');} }
private function redirect($msg){$_SESSION['users_message']=$msg;header('Location: index.php?action=users');exit;}
public function index(){$this->admin(); $rows=$this->model->all();$message=$_SESSION['users_message']??'';unset($_SESSION['users_message']);require __DIR__.'/../views/users/index.php';}
public function create(){ $this->form(null); }
public function edit($id=null){$this->admin();if(!is_string($id)||!($row=$this->model->findById($id)))$this->redirect('Không tìm thấy dữ liệu.');$this->form($row);}
private function form($row){$this->admin();$editing=$row!==null;$data=$row??['username'=>'','role'=>'user','password'=>''];$error='';if($_SERVER['REQUEST_METHOD']==='POST'){$this->verify();foreach(['username', 'role', 'password'] as $field){if($editing&&$field==='username')continue;$data[$field]=is_string($_POST[$field]??null)?($field==='password'?$_POST[$field]:trim($_POST[$field])):'';} $id=$data['username']; if(!preg_match('/^[A-Za-z0-9_.-]{1,50}$/D',$id) || !in_array($data['role'],['admin','user'],true) || ((!$editing || $data['password']!=='') && (strlen($data['password'])<6 || strlen($data['password'])>72 || trim($data['password'])!==$data['password'])))$error='Dữ liệu không hợp lệ. Kiểm tra các trường nhập.'; elseif(!$editing&&$this->model->findById($id))$error='Mã hoặc tên đăng nhập đã tồn tại.'; if ($editing && strcasecmp($id,$_SESSION['user']['username'])===0 && $data['role']!=='admin') $error='Không thể tự hạ quyền.'; if(!$error){try{$this->model->save($id,$data,$editing);$this->redirect('Lưu thành công.');}catch(PDOException $e){$error='Không thể lưu dữ liệu.';}}}require __DIR__.'/../views/users/form.php';}
public function delete($id=null){$this->admin();if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;} $this->verify(); if (is_string($id) && strcasecmp($id,$_SESSION['user']['username'])===0) $this->redirect('Không thể tự xóa tài khoản.'); try{$ok=is_string($id)&&$this->model->delete($id);}catch(PDOException $e){$ok=false;} $this->redirect($ok?'Xóa thành công.':'Không thể xóa: dữ liệu không tồn tại hoặc đang được sử dụng.');}
}
