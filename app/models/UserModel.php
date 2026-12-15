<?php
// app/models/UserModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class UserModel {
    public $username;
    public $password;
    public $role;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function authenticate($username, $password) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
public function all() { return $this->db->getConnection()->query("SELECT username, role FROM users ORDER BY username")->fetchAll(); }
public function findById($id) { $q=$this->db->getConnection()->prepare("SELECT username, role FROM users WHERE username=?"); $q->execute([$id]); return $q->fetch(); }
public function save($id,$data,$editing) { $pdo=$this->db->getConnection(); if (!$editing) { $q=$pdo->prepare("INSERT INTO users (username,role,password) VALUES (?,?,?)"); return $q->execute([$id,$data['role'],password_hash($data['password'],PASSWORD_DEFAULT)]); } if ($data['password'] !== '') { $q=$pdo->prepare("UPDATE users SET role=?,password=? WHERE username=?"); return $q->execute([$data['role'],password_hash($data['password'],PASSWORD_DEFAULT),$id]); } $q=$pdo->prepare("UPDATE users SET role=? WHERE username=?"); return $q->execute([$data['role'],$id]); }
public function delete($id) { $q=$this->db->getConnection()->prepare("DELETE FROM users WHERE username=?"); $q->execute([$id]); return $q->rowCount()>0; }
}
