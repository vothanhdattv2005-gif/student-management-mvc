<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name 
                FROM classes c 
                JOIN majors m ON c.major_code = m.major_code 
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    public function create($code, $name, $major) {
        $stmt = $this->db->getConnection()->prepare("INSERT INTO classes (class_code,class_name,major_code) VALUES (?,?,?)");
        return $stmt->execute([$code,$name,$major]);
    }
    public function update($code, $name, $major) {
        $stmt = $this->db->getConnection()->prepare("UPDATE classes SET class_name=?, major_code=? WHERE class_code=?");
        return $stmt->execute([$name,$major,$code]);
    }
    public function delete($code) {
        $pdo = $this->db->getConnection();
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare("SELECT class_code FROM classes WHERE class_code=? FOR UPDATE");
            $lock->execute([$code]);
            if (!$lock->fetch()) { $pdo->rollBack(); return false; }
            $check = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_code=?");
            $check->execute([$code]);
            if ($check->fetchColumn() > 0) { $pdo->rollBack(); return false; }
            $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code=?");
            $stmt->execute([$code]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}
