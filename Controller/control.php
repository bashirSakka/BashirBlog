<?php













function getComment(int $comment_id)
{
    $pdo = $GLOBALS['pdo']; // your PDO pdoection
    $sql = "SELECT * FROM comments WHERE id = :id ";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $comment_id);
    $stmt->execute();

    // Fetch as object (optional: use your Comment class)
    $comment = $stmt->fetchObject('Comment');
    return $comment; // returns null if not found
}

function updateComment(int $comment_id, string $newBody)
{
    $pdo = $GLOBALS['pdo'];
    $sql = "UPDATE comments SET body = :body WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':body', $newBody);
    $stmt->bindValue(':id', $comment_id);
    return $stmt->execute();
}


function getUserCommentsCount($user_id)
{
    $pdo = $GLOBALS['pdo'];

    $sql = "SELECT COUNT(*) FROM comments WHERE user_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();

    return $stmt->fetchColumn();
}


?>