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
    private $email_verified_at;
    protected $table = 'accounts';
    public const MIN_PASSWORD = 8;
    private const MAX_LENGTHS = ['name' => 50, 'email' => 50, 'profession' => 100, 'bio' => 225];

    /** A message about the first value too long for its column, or null when all fit. */
    public static function tooLong(array $values): ?string
    {
        foreach ($values as $field => $value) {
            if (mb_strlen($value) > self::MAX_LENGTHS[$field]) {
                return ucfirst($field) . ' can have at most ' . self::MAX_LENGTHS[$field] . ' characters';
            }
        }
        return null;
    }

    /** Runs a write; returns false when it would repeat a name or email that is already taken. */
    private function saveUnique(callable $write): bool
    {
        try {
            $write();
        } catch (\PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) { // duplicate key
                return false;
            }
            throw $e;
        }
        return true;
    }

    /** Returns false when the name is already taken. */
    function updateInfo($id, $name, $pass, $bio, $profession): bool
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
        return $this->saveUnique(fn() => $this->get_row($sql, $data));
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
            // Admins are created by another admin, so only people who sign up confirm their address.
            'email_verified_at' => VERIFY_EMAIL && $status !== 'admin' ? null : date('Y-m-d H:i:s'),
        ];
        // MySQL rejects an empty date, so leave the column at its default when none was given.
        if ($dob !== '') {
            $data['dob'] = $dob;
        }
        return $this->saveUnique(fn() => $this->insert($data));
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

    /** One page of accounts for the admin list, each with its number of posts in $post_count. */
    public function getUsersPage(string $search, int $limit, int $offset): array
    {
        [$where, $params] = $this->searchFilter($search);
        return $this->get_row("SELECT a.*, (SELECT COUNT(*) FROM posts p WHERE p.user_id = a.id) AS post_count
            FROM accounts a" . $where . " ORDER BY a.name, a.id LIMIT $limit OFFSET $offset", $params) ?: [];
    }

    public function countUsers(string $search): int
    {
        [$where, $params] = $this->searchFilter($search);
        return (int) $this->get_row("SELECT COUNT(*) AS num FROM accounts a" . $where, $params)[0]->num;
    }

    private function searchFilter(string $search): array
    {
        if ($search === '') {
            return ['', []];
        }
        $like = '%' . addcslashes($search, '\\%_') . '%'; // treat % and _ as ordinary characters
        return [' WHERE a.name LIKE :name OR a.email LIKE :email', ['name' => $like, 'email' => $like]];
    }

    /** Changes a role only when the account still has the one the admin saw. */
    public function changeStatus(int $id, string $from, string $to): bool
    {
        $change = $this->connect()->prepare("UPDATE accounts SET status = :new WHERE id = :id AND status = :old");
        $change->execute(['new' => $to, 'id' => $id, 'old' => $from]);
        return $change->rowCount() === 1;
    }

    public function isLastAdmin(int $id): bool
    {
        return (bool) $this->get_row("SELECT 1 AS found FROM accounts WHERE id = :id AND status = 'admin'", ['id' => $id])
            && !$this->get_row("SELECT 1 AS found FROM accounts WHERE id != :id AND status = 'admin' LIMIT 1", ['id' => $id]);
    }

    /** Deletes an account with its posts, comments, likes, saved posts and pictures. */
    public function deleteAccount(int $id): void
    {
        $posts = $this->get_row("SELECT image_name FROM posts WHERE user_id = :id", ['id' => $id]) ?: [];

        // Explicit for every table: likes has no foreign key to accounts.
        $con = $this->connect();
        $con->beginTransaction();
        try {
            foreach (['likes', 'comments', 'saved_posts'] as $child) {
                $con->prepare("DELETE FROM $child WHERE post_id IN (SELECT id FROM posts WHERE user_id = :id)")->execute(['id' => $id]);
                $con->prepare("DELETE FROM $child WHERE user_id = :id")->execute(['id' => $id]);
            }
            $con->prepare("DELETE FROM posts WHERE user_id = :id")->execute(['id' => $id]);
            $con->prepare("DELETE FROM accounts WHERE id = :id")->execute(['id' => $id]);
            $con->commit();
        } catch (\Throwable $e) {
            $con->rollBack();
            throw $e;
        }

        // Remove files only after the database delete succeeded.
        $postModel = new PostModel();
        foreach ($posts as $post) {
            $postModel->removeImageFile($post->image_name);
        }
        foreach (glob(FILELOAD . 'avatars/avatar_' . $id . '.*') as $avatar) {
            @unlink($avatar);
        }
    }

    public function markVerified(int $id): void
    {
        $this->get_row("UPDATE accounts SET email_verified_at = NOW() WHERE id = :id", ['id' => $id]);
    }

    /** Returns false when the email is already taken. */
    public function updateEmail(int $id, string $email): bool
    {
        return $this->saveUnique(fn() => $this->get_row(
            "UPDATE accounts SET email = :email, email_verified_at = NOW() WHERE id = :id",
            ['email' => $email, 'id' => $id]
        ));
    }

    public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    public function needsVerification(): bool
    {
        return VERIFY_EMAIL && $this->email_verified_at === null;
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