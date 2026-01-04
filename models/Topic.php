<?php
namespace Models;

use PDO;

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../models/post.php';

class Topic
{
    public int $id;
    public string $name;
    /** @var post[] */
    public array $posts = [];

    /**
     * Returns all topics
     * @return Topic[]
     */
    public static function all(): array
    {
        $stmt = db()->query('SELECT Name as name, Id as id from `Topic` ORDER BY `Name`');
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    /**
     * Returns all topics with their posts
     * @return Topic[]
     */
    public static function all_with_posts(?string $filter = ''): array
    {
        $topics = self::all();
        foreach ($topics as $topic) {
            $topic->posts = Post::all_by_topic_id($topic->id, $filter);
        }
        return $topics;
    }

    public static function exists(int $id): bool
    {
        $stmt = db()->prepare('SELECT 1 FROM `Topic` WHERE `Id` = ?');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() !== false;
    }
}