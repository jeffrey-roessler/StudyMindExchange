<?php
namespace Models;

use PDO;

require_once __DIR__ . '/../includes/db.php';

class Post
{
    public int $id;
    public int $userId;
    public string $subject;
    public string $text;
    public int $topicId;
    public string $createdAt;
    public ?string $deletedAt;
    public ?string $authorName = null;
    public string $topicName;
    /** @var Comment[] */
    public array $comments = [];
    public int $likeCount = 0;
    public bool $liked = false;

    /**
     * @param string $filter Filter for subject
     * @param int $topicId Id of the topic to fetch posts for
     * @return Post[]
     */
    public static function all_by_topic_id(int $topicId, string $filter = ''): array
    {
        $sql = <<<SQL
            SELECT 
                p.Id as id, 
                p.Subject as subject, 
                p.UserId as userId,
                p.Text as text,
                p.CreatedAt as createdAt, 
                p.TopicId as topicId,
                u.Name as authorName,
                t.Name as topicName
            FROM `Post` p
            JOIN `User` u ON u.Id = p.UserId
            JOIN `Topic` t ON t.Id = p.TopicId
            WHERE p.TopicId = ? 
              AND p.DeletedAt IS NULL
              AND p.Subject LIKE CONCAT('%', ?, '%')
            ORDER BY CreatedAt DESC
        SQL;

        $stmt = db()->prepare($sql);
        $stmt->execute([$topicId, $filter]);

        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public static function find(int $id, ?int $userId = null): ?self
    {
        $sql = <<<SQL
            SELECT 
                p.Id as id, 
                p.Subject as subject, 
                p.UserId as userId,
                p.Text as text,
                p.CreatedAt as createdAt, 
                p.TopicId as topicId,
                u.Name as authorName,
                t.Name as topicName,
                (SELECT COUNT(*) FROM `PostLike` WHERE PostId = p.Id) as likeCount,
                IFNULL((SELECT 1 FROM `PostLike` WHERE PostId = p.Id AND UserId = ?), 0) as liked
            FROM `Post` p
            JOIN `User` u ON u.Id = p.UserId
            JOIN `Topic` t ON t.Id = p.TopicId
            WHERE p.Id = ? 
              AND p.DeletedAt IS NULL
            ORDER BY CreatedAt DESC
        SQL;

        $stmt = db()->prepare($sql);
        $stmt->execute([$userId, $id]);

        $post = $stmt->fetchObject(self::class);

        return $post ?: null;
    }

    public function toggle_like($userId): void
    {
        // Check if the user already liked the comment
        $stmt = db()->prepare('SELECT COUNT(*) FROM `PostLike` WHERE PostId = ? AND UserId = ?');
        $stmt->execute([$this->id, $userId]);
        $liked = (int)$stmt->fetchColumn() > 0;

        if ($liked) {
            // Unlike
            $del = db()->prepare('DELETE FROM `PostLike` WHERE PostId = ? AND UserId = ?');
            $del->execute([$this->id, $userId]);
        } else {
            // Like
            $ins = db()->prepare('INSERT INTO `PostLike` (PostId, UserId) VALUES (?, ?)');
            $ins->execute([$this->id, $userId]);
        }
    }

    public static function create(int $userId, string $subject, string $text, int $topicId): int
    {
        $stmt = db()->prepare('INSERT INTO `Post` (`UserId`, `Subject`, `Text`, `TopicId`, `CreatedAt`) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$userId, $subject, $text, $topicId]);
        return (int)db()->lastInsertId();
    }

    public static function exists(int $id): bool
    {
        $stmt = db()->prepare('SELECT 1 FROM `Post` WHERE `Id` = ?');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() !== false;
    }
}
