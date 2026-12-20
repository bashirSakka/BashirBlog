<?php

namespace Blog\Models;
use Blog\Core\Model;

class CategoryModel extends Model
{
    private $id;
    private $name;
    private $created_at;
    protected $table = "category";
    public const MAX_NAME = 100;

    public function getAllCategories()
    {
        return $this->get_row("SELECT * FROM " . $this->table) ?: [];
    }
    /** Every category with its number of posts in $post_count. */
    public function getCategoriesWithCounts(): array
    {
        return $this->get_row("SELECT c.*, (SELECT COUNT(*) FROM posts p WHERE p.category_id = c.id) AS post_count
            FROM " . $this->table . " c ORDER BY c.name") ?: [];
    }

    /** Returns false when the name is already taken. */
    public function createCategory($name): bool
    {
        return $this->saveName("INSERT INTO " . $this->table . " (name) VALUES (:name)", ['name' => $name]);
    }

    /** Returns false when the name is already taken. */
    public function updateCategory($id, $name): bool
    {
        return $this->saveName("UPDATE " . $this->table . " SET name = :name WHERE id = :id", ['id' => $id, 'name' => $name]);
    }

    private function saveName(string $sql, array $data): bool
    {
        try {
            $this->get_row($sql, $data);
        } catch (\PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) { // duplicate key
                return false;
            }
            throw $e;
        }
        return true;
    }

    /**
     * Deletes a category, first moving its posts to $moveTo when one is given.
     * Returns false, changing nothing, when posts would be left without a category.
     */
    public function deleteCategory(int $id, int $moveTo = 0): bool
    {
        $con = $this->connect();
        $con->beginTransaction();
        try {
            if ($moveTo && $moveTo !== $id && $this->findById($moveTo, $this->table)) {
                $con->prepare("UPDATE posts SET category_id = :to WHERE category_id = :id")->execute(['to' => $moveTo, 'id' => $id]);
            }
            $posts = $con->prepare("SELECT COUNT(*) FROM posts WHERE category_id = :id");
            $posts->execute(['id' => $id]);
            if ((int) $posts->fetchColumn() > 0) {
                $con->rollBack();
                return false;
            }
            $con->prepare("DELETE FROM " . $this->table . " WHERE id = :id")->execute(['id' => $id]);
            $con->commit();
            return true;
        } catch (\Throwable $e) {
            $con->rollBack();
            throw $e;
        }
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