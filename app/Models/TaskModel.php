<?php
declare(strict_types=1);
namespace App\Models;
use App\Models\Database;

use PDO;


class TaskModel{
    private PDO $db;
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnexion();
    }

    public function findAll(){
        $stmt = $this->db->prepare("SELECT * FROM tasks ORDER BY date_echeance DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id){
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create(array $data){
        $stmt = $this->db->prepare("INSERT INTO tasks (titre, description, status, date_echeance, priorite) VALUES (:titre, :description, :status, :date_echeance, :priorite)");
        $stmt->bindParam(':titre', $data['titre'], PDO::PARAM_STR);
        $stmt->bindParam(':description', $data['description'], PDO::PARAM_STR);
        $stmt->bindParam(':status', $data['status'], PDO::PARAM_STR);
        $stmt->bindParam(':date_echeance', $data['date_echeance'], PDO::PARAM_STR);
        $stmt->bindParam(':priorite', $data['priorite'], PDO::PARAM_STR);
        return $stmt->execute();

    }

    public function update(int $id, array $data){
        $stmt = $this->db->prepare("UPDATE tasks SET titre = :titre, description = :description, status = :status, date_echeance = :date_echeance, priorite = :priorite WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':titre', $data['titre'], PDO::PARAM_STR);
        $stmt->bindParam(':description', $data['description'], PDO::PARAM_STR);
        $stmt->bindParam(':status', $data['status'], PDO::PARAM_STR);
        $stmt->bindParam(':date_echeance', $data['date_echeance'], PDO::PARAM_STR);
        $stmt->bindParam(':priorite', $data['priorite'], PDO::PARAM_STR);
        return $stmt->execute();

    }

    public function delete(int $id){
        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}