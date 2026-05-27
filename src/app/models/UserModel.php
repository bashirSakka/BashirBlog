<?php
namespace Blog\Models;
use Blog\Core\Model;

class UserModel extends Model
{
    private $id;
    private $email;
    private $pass;
    private $status;
    private $created_at;
    private $name;
    private $skills;
    private $gender;
    private $bio;
    private $dob;
    protected $table = 'accounts';


    function updateInfo($id, $name, $pass, $bio, $skills)
    {

        $sql = "UPDATE accounts
SET name = :name,
pass = :pass,
bio = :bio,
skills = :skills
WHERE id = :id";
        $data = [
            'id' => $id,
            'name' => $name,
            'pass' => $pass,
            'bio' => $bio,
            'skills' => $skills
        ];
        return $this->get_row($sql, $data);
    }
    public function createAccount(string $name, string $email, string $pass, string $status = 'user'): void
    {
        $sql = "INSERT INTO accounts (name, email, pass, status) VALUES (:name, :email, :pass, :status)";
        $this->get_row($sql, ['name' => $name, 'email' => $email, 'pass' => $pass, 'status' => $status]);
    }

    public function findByEmail(string $email): mixed
    {
        $result = $this->get_row(
            "SELECT id, status, pass FROM " . $this->table . " WHERE email = :email LIMIT 1",
            ['email' => $email]
        );
        return $result ? $result[0] : false;
    }
    public function getAboutInfo($id)
    {

        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $result = $this->get_row(
            $sql,
            ['id' => $id]

        );
        return $result ? $result[0] : false;
    }
    public function getUsers()
    {

        $sql = "SELECT * FROM " . $this->table . " WHERE status = 'user'";
        $result = $this->get_row(
            $sql


        );
        return $result ? $result : false;
    }
    public function getId()
    {
        return $this->id;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getPass()
    {
        return $this->pass;
    }
    public function getStatus()
    {
        return $this->status;
    }
    public function getSkills()
    {
        return $this->skills;
    }
    public function getCreatedAt()
    {
        return $this->created_at;
    }
    public function getName()
    {
        return $this->name;
    }
    public function getGender()
    {
        return $this->gender;
    }
    public function getBio()
    {
        return $this->bio;
    }
    public function getDob()
    {
        return $this->dob;
    }

}