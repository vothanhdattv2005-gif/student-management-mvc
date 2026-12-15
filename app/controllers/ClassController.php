<?php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
class ClassController {
    private $model;
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) { header('Location: index.php?action=login'); exit; }
        $db = new DataBase();
        $this->model = new ClassModel($db);
        $this->majorModel = new MajorModel($db);
        if (empty($_SESSION['class_csrf'])) $_SESSION['class_csrf'] = bin2hex(random_bytes(32));
    }
    private function admin() {
        if ($_SESSION['user']['role'] !== 'admin') { http_response_code(403); exit('Bạn không có quyền thực hiện chức năng này.'); }
    }
    private function verify() {
        if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['class_csrf'], $_POST['csrf'])) { http_response_code(403); exit('Yêu cầu không hợp lệ.'); }
    }
    private function redirect($message) {
        $_SESSION['class_message'] = $message;
        header('Location: index.php?action=classes'); exit;
    }
    public function index() {
        $classes = $this->model->all();
        $message = $_SESSION['class_message'] ?? '';
        unset($_SESSION['class_message']);
        require __DIR__ . '/../views/classes/index.php';
    }
    public function create() { $this->form(null); }
    public function edit($id = null) {
        $this->admin();
        if (!is_string($id) || !($row = $this->model->findById($id))) $this->redirect('Không tìm thấy lớp.');
        $this->form($row);
    }
    private function form($row) {
        $this->admin();
        $editing = $row !== null;
        $majors = $this->majorModel->all();
        $data = $row ?? ['class_code'=>'','class_name'=>'','major_code'=>''];
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verify();
            foreach ($data as $key => $value) {
                if ($editing && $key === 'class_code') continue;
                $data[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
            }
            if (!preg_match('/^[A-Za-z0-9_-]{1,15}$/D', $data['class_code']) || $data['class_name'] === '' || mb_strlen($data['class_name']) > 100 || !in_array($data['major_code'], array_column($majors,'major_code'), true)) {
                $error = 'Kiểm tra mã lớp (1–15 ký tự chữ, số, gạch), tên lớp (1–100 ký tự) và chuyên ngành.';
            } elseif (!$editing && $this->model->findById($data['class_code'])) {
                $error = 'Mã lớp đã tồn tại!';
            } else {
                try {
                    if ($editing) $this->model->update($data['class_code'],$data['class_name'],$data['major_code']);
                    else $this->model->create($data['class_code'],$data['class_name'],$data['major_code']);
                    $this->redirect($editing ? 'Cập nhật lớp thành công.' : 'Thêm lớp thành công.');
                } catch (PDOException $e) { $error = 'Không thể lưu lớp. Vui lòng kiểm tra dữ liệu.'; }
            }
        }
        require __DIR__ . '/../views/classes/' . ($editing ? 'edit.php' : 'create.php');
    }
    public function delete($id = null) {
        $this->admin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Chỉ chấp nhận POST.'); }
        $this->verify();
        try { $ok = is_string($id) && $this->model->delete($id); }
        catch (PDOException $e) { $ok = false; }
        $this->redirect($ok ? 'Xóa lớp thành công.' : 'Không thể xóa: lớp không tồn tại hoặc đang có sinh viên.');
    }
}
