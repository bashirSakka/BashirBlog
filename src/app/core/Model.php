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
        $keys = array_keys($data);
        $keys_not = array_keys($data_not);
        $query = "SELECT * FROM " . $this->table . " WHERE ";
        foreach ($keys as $key) {
            $query .= $key . " = :" . $key . " AND ";
        }
        foreach ($keys_not as $key) {
            $query .= $key . " != :" . $key . " AND ";
        }
        $query = trim($query, " AND ");
        $query .= " LIMIT " . $this->limit . " OFFSET " . $this->offset;
        return $this->get_row($query, $data);
    }
    public function first($data)
    {

    }
    public function insert($data)
    {



    }
    public function update($id, $data)
    {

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