<?php
namespace Blog\Core;

#[\AllowDynamicProperties]
class Model
{
    use Database;
    protected $table = 'users';
    protected $offset = 0;
    protected $limit = 10;

    public function where($data, $data_not = [])
    {
        $conditions = [];
        $params = [];
        // Distinct prefixes so the same column can appear in both $data and $data_not.
        foreach ($data as $key => $value) {
            $conditions[] = "`$key` = :w_$key";
            $params["w_$key"] = $value;
        }
        foreach ($data_not as $key => $value) {
            $conditions[] = "`$key` != :n_$key";
            $params["n_$key"] = $value;
        }
        $query = "SELECT * FROM " . $this->table;
        if ($conditions) {
            $query .= " WHERE " . implode(' AND ', $conditions);
        }
        $query .= " LIMIT " . (int) $this->limit . " OFFSET " . (int) $this->offset;
        return $this->get_row($query, $params);
    }
    public function first($data)
    {
        $rows = $this->where($data);
        return $rows ? $rows[0] : false;
    }
    public function insert($data)
    {
        $cols = array_keys($data);
        $query = "INSERT INTO " . $this->table
            . " (`" . implode('`, `', $cols) . "`) VALUES (:" . implode(', :', $cols) . ")";
        return $this->get_row($query, $data);
    }
    public function update($id, $data)
    {
        $sets = [];
        $params = ['id' => $id];
        foreach ($data as $key => $value) {
            $sets[] = "`$key` = :s_$key";
            $params["s_$key"] = $value;
        }
        if (!$sets) {
            return false;
        }
        $query = "UPDATE " . $this->table . " SET " . implode(', ', $sets) . " WHERE id = :id";
        return $this->get_row($query, $params);
    }
    public function deleteById($id, $chosen_table)
    {
        $sql = "DELETE FROM " . $chosen_table . " WHERE id = :id";
        return $this->get_row($sql, ['id' => $id]);
    }
    public function findById($id, $chosen_table)
    {
        $query = "SELECT * FROM " . $chosen_table . " WHERE id = :id";
        return $this->get_row($query, ['id' => $id]);
    }
}