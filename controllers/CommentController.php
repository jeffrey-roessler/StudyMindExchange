<?php

namespace Controllers;

use Models\Comment;
use Models\Post;

class CommentController
{
    public function create(int $postId): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_login();

            if (!csrf_verify()) {
                bad_request('Ungültiges Formular-Token.');
            } else {
                if ($postId <= 0) {
                    not_found('Post nicht gefunden');
                }

                $content = trim($_POST['comment'] ?? '');

                if (empty($content)) {
                    bad_request('Der Kommentar darf nicht leer sein.', '/post/' . $postId);
                } elseif (mb_strlen($content) > 5000) {
                    bad_request('Kommentar darf maximal 5.000 Zeichen lang sein.', '/post/' . $postId);
                } elseif (!Post::exists($postId)) {
                    not_found('Post nicht gefunden');
                } else {
                    $u = current_user();

                    Comment::create($postId, $u->id, $content);
                    redirect('/post/' . $postId);
                }
            }
        } else {
            method_not_allowed();
        }
    }

    public function toggleLike(int $postId, int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_login();

            if (!csrf_verify()) {
                bad_request('Ungültiges Formular-Token.');
            } else {
                if ($postId <= 0) {
                    not_found('Kommentar nicht gefunden');
                } elseif ($id <= 0) {
                    not_found('Kommentar nicht gefunden', '/post/' . $postId);
                } else {
                    $comment = Comment::find($postId, $id);

                    if ($comment === null) {
                        not_found('Kommentar nicht gefunden', '/post/' . $postId);
                    }

                    $u = current_user();

                    if ($u->id === $comment->userId) {
                        bad_request('Sie können Ihren eigenen Kommentar nicht liken.', '/post/' . $postId);
                    }

                    $comment->toggle_like($u->id);
                    redirect('/post/' . $comment->postId);
                }
            }
        } else {
            method_not_allowed();
        }
    }

    public function report(int $postId, int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_login();

            if (!csrf_verify()) {
                bad_request('Ungültiges Formular-Token.');
            } else {
                if ($postId <= 0) {
                    not_found('Kommentar nicht gefunden');
                } elseif ($id <= 0) {
                    not_found('Kommentar nicht gefunden', '/post/' . $postId);
                } else {
                    $comment = Comment::find($postId, $id);

                    if ($comment === null) {
                        not_found('Kommentar nicht gefunden', '/post/' . $postId);
                    }

                    $u = current_user();

                    if ($u->id === $comment->userId) {
                        bad_request('Sie können Ihren eigenen Kommentar nicht melden.', '/post/' . $postId);
                    }

                    Comment::report($comment->id, $u->id);
                    redirect('/post/' . $comment->postId);
                }
            }
        } else {
            method_not_allowed();
        }
    }

    public function delete(int $postId, int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_login();

            if (!csrf_verify()) {
                bad_request('Ungültiges Formular-Token.');
            } else {
                if ($postId <= 0) {
                    not_found('Kommentar nicht gefunden');
                } elseif ($id <= 0) {
                    not_found('Kommentar nicht gefunden');
                } else {
                    $comment = Comment::find($postId, $id);

                    if ($comment === null) {
                        not_found('Kommentar nicht gefunden', '/post/' . $postId);
                    }

                    if ($comment->userId !== current_user()->id) {
                        not_found('Kommentar nur vom Ersteller löschbar', '/post/' . $postId);
                    }

                    $comment->delete();
                    redirect('/post/' . $comment->postId);
                }
            }
        } else {
            method_not_allowed();
        }
    }
}
