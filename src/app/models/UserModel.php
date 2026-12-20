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
    private $profession;
    private $gender;
    private $bio;
    private $dob;
    private $avatar;
    private $avatar_style;
    protected $table = 'accounts';
    public const MIN_PASSWORD = 8;


    function updateInfo($id, $name, $pass, $bio, $profession)
    {

        $sql = "UPDATE accounts
SET name = :name,
pass = :pass,
bio = :bio,
profession = :profession
WHERE id = :id";
        $data = [
            'id' => $id,
            'name' => $name,
            'pass' => $pass,
            'bio' => $bio,
            'profession' => $profession
        ];
        return $this->get_row($sql, $data);
    }
    /** Returns false when the name or email is already taken. */
    public function createAccount(string $name, string $email, string $pass, string $status = 'user', string $dob = '', string $profession = '', string $bio = '', string $gender = 'male'): bool
    {
        $variants = \Blog\Core\AvatarHelper::VARIANTS;
        $defaultStyle = $variants[array_rand($variants)];

        $data = [
            'name' => $name,
            'email' => $email,
            'pass' => password_hash($pass, PASSWORD_DEFAULT),
            'status' => $status,
            'profession' => $profession,
            'bio' => $bio,
            'gender' => $gender,
            'avatar_style' => $defaultStyle,
        ];
        // MySQL rejects an empty date, so leave the column at its default when none was given.
        if ($dob !== '') {
            $data['dob'] = $dob;
        }
        try {
            $this->insert($data);
        } catch (\PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) { // duplicate key
                return false;
            }
            throw $e;
        }
        return true;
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
        return $result ? $result : [];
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
    public function getProfession()
    {
        return $this->profession;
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

    public function getAvatar(): ?string
    {
        return $this->avatar ?: null;
    }

    public function getAvatarStyle(): ?string
    {
        return $this->avatar_style ?: null;
    }

    public function updatePassword(int $id, string $pass): void
    {
        $this->get_row(
            "UPDATE accounts SET pass = :pass WHERE id = :id",
            ['pass' => password_hash($pass, PASSWORD_DEFAULT), 'id' => $id]
        );
    }

    public function updateAvatar(int $id, string $fileName): void
    {
        $this->get_row(
            "UPDATE accounts SET avatar = :avatar WHERE id = :id",
            ['avatar' => $fileName, 'id' => $id]
        );
    }

    public function updateAvatarStyle(int $id, string $style): void
    {
        $this->get_row(
            "UPDATE accounts SET avatar_style = :style, avatar = NULL WHERE id = :id",
            ['style' => $style, 'id' => $id]
        );
    }
}