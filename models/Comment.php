<?php
namespace Models;

require_once __DIR__ . '/../includes/db.php';

use PDO;

class Comment
{
    public int $id;
    public int $postId;
    public int $userId;
    public string $authorName;
    public string $text;
    public string $createdAt;
    public ?string $deletedAt;
    public int $likeCount = 0;
    public bool $reported = false;
    public bool $liked = false;

    /**
     * @param int $postId Id of the post to fetch comments for
     * @param int|null $userId Id of the user to check likes and reports for
     * @return Comment[] Returns an array of comments for the given post filtered by reports
     */
    public static function all(int $postId, ?int $userId = null): array
    {
        $sql = <<<SQL
            SELECT 
                c.Id as id,
                c.PostId as postId,
                c.UserId as userId,
                c.Text as text,
                c.CreatedAt as createdAt,
                c.DeletedAt as deletedAt,
                u.Name as authorName,
                (SELECT COUNT(*) FROM `CommentLike` WHERE CommentId = c.Id) as likeCount,
                IFNULL((SELECT 1 FROM `CommentLike` WHERE CommentId = c.Id AND UserId = ?), 0) as liked,
                IFNULL((SELECT 1 FROM `CommentReport` WHERE CommentId = c.Id AND UserId = ?), 0) as reported
            FROM `Comment` c
            JOIN `User` u ON u.Id = c.UserId
            WHERE PostId = ?
                AND DeletedAt IS NULL
                AND (SELECT COUNT(*) FROM `CommentReport` WHERE CommentId = c.Id) < 3
            ORDER BY CreatedAt DESC
        SQL;

        $stmt = db()->prepare($sql);
        $stmt->execute([$userId, $userId, $postId]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public static function find(int $postId, int $id): ?self
    {
        $sql = <<<SQL
            SELECT 
                c.Id as id,
                c.PostId as postId,
                c.UserId as userId,
                c.Text as text,
                c.CreatedAt as createdAt,
                c.DeletedAt as deletedAt
            FROM `Comment` c
            WHERE c.PostId = ?
                AND c.Id = ?
                AND c.DeletedAt IS NULL
        SQL;

        $stmt = db()->prepare($sql);
        $stmt->execute([$postId, $id]);

        $comment = $stmt->fetchObject(self::class);

        return $comment ?: null;
    }

    public static function report(int $commentId, int $userId): void
    {
        $stmt = db()->prepare('INSERT IGNORE INTO `CommentReport` (UserId, CommentId, CreatedAt) VALUES (?, ?, NOW())');
        $stmt->execute([$userId, $commentId]);
    }

    public static function create(int $postId, int $userId, string $text): void
    {
        $stmt = db()->prepare('INSERT INTO `Comment` (PostId, UserId, Text, CreatedAt) VALUES (?, ?, ?, NOW())');

        $stmt->execute([$postId, $userId, $text]);
    }

    public function toggle_like(int $userId): void
    {
        // Check if the user already liked the comment
        $stmt = db()->prepare('SELECT COUNT(*) FROM `CommentLike` WHERE CommentId = ? AND UserId = ?');
        $stmt->execute([$this->id, $userId]);
        $liked = (int)$stmt->fetchColumn() > 0;

        if ($liked) {
            // Unlike
            $del = db()->prepare('DELETE FROM `CommentLike` WHERE CommentId = ? AND UserId = ?');
            $del->execute([$this->id, $userId]);
        } else {
            // Like
            $ins = db()->prepare('INSERT INTO `CommentLike` (CommentId, UserId) VALUES (?, ?)');
            $ins->execute([$this->id, $userId]);
        }
    }

    public function delete(): void
    {
        $stmt = db()->prepare('UPDATE `Comment` SET DeletedAt = NOW() WHERE Id = ?');
        $stmt->execute([$this->id]);
    }
}