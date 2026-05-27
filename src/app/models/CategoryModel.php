<?php

namespace Blog\Models;
use Blog\Core\Model;

class CategoryModel extends Model
{
    private $id;
    private $name;
    private $created_at;
    protected $table = "category";

    public function getAllCategories()
    {
        return $this->get_row("SELECT * FROM " . $this->table);
    }
    public function createCategory($name)
    {
        $sql = "INSERT INTO " . $this->table . " (name) VALUES (:name)";
        $this->get_row($sql, ['name' => $name]);
    }
    public function deleteCategory($id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $this->get_row($sql, ['id' => $id]);
    }


    public function updateCategory($id, $name)
    {
        $sql = "UPDATE " . $this->table . " SET name = :name WHERE id = :id";
        $this->get_row($sql, ['id' => $id, 'name' => $name]);
    }

    function getId()
    {
        return $this->id;
    }
    function getName()
    {
        return $this->name;
    }
    function getCreatedAt()
    {
        return $this->created_at;
    }
}