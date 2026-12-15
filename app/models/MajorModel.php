<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
public function findById($id) { $q=$this->db->getConnection()->prepare("SELECT major_code, major_name FROM majors WHERE major_code=?"); $q->execute([$id]); return $q->fetch(); }
public function save($id,$data,$editing) { $q=$this->db->getConnection()->prepare($editing ? "UPDATE majors SET major_name=? WHERE major_code=?" : "INSERT INTO majors (major_name,major_code) VALUES (?,?)"); return $q->execute([$data['major_name'],$id]); }
public function delete($id) { $pdo=$this->db->getConnection(); $pdo->beginTransaction(); try { $q=$pdo->prepare("SELECT major_code FROM majors WHERE major_code=? FOR UPDATE"); $q->execute([$id]); if (!$q->fetch()) { $pdo->rollBack(); return false; } $q=$pdo->prepare("SELECT class_code FROM classes WHERE major_code=? FOR UPDATE"); $q->execute([$id]); if ($q->fetch()) { $pdo->rollBack(); return false; } $q=$pdo->prepare("DELETE FROM majors WHERE major_code=?"); $q->execute([$id]); $pdo->commit(); return true; } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; } }
}
