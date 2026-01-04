<?php

namespace Controllers;

use Models\Topic;
use Models\Comment;
use Models\Post;

class PostController
{
    public function create(): void
    {
        require_login();

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify()) {
                $error = 'Ungültiges Formular-Token.';
                http_response_code(400);
            } else {
                $subject = trim((string)($_POST['subject'] ?? ''));
                $text = trim((string)($_POST['text'] ?? ''));
                $topicId = (int)($_POST['topic'] ?? 0);
                if ($subject === '' || $text === '' || $topicId <= 0) {
                    $error = 'Bitte alle Felder ausfüllen.';
                    http_response_code(400);
                } elseif (mb_strlen($subject) > 255) {
                    $error = 'Betreff darf maximal 255 Zeichen lang sein.';
                    http_response_code(400);
                } elseif (mb_strlen($text) > 10000) {
                    $error = 'Text darf maximal 10.000 Zeichen lang sein.';
                    http_response_code(400);
                } elseif (!Topic::exists($topicId)) {
                    $error = 'Das ausgewählte Thema existiert nicht.';
                    http_response_code(404);
                } else {
                    $u = current_user();
                    $postId = Post::create($u->id, $subject, $text, $topicId);

                    $this->view($postId);
                    return;
                }
            }
        }

        $topics = Topic::all();

        view('new_post', [
            'error' => $error,
            'title' => 'Neuer Beitrag',
            'topics' => $topics
        ]);
    }

    public function view(int $id): void
    {
        if ($id <= 0) {
            not_found('Post nicht gefunden');
        }

        $u = current_user();

        $post = Post::find($id, $u->id ?? null);

        if ($post === null) {
            not_found('Post nicht gefunden');
        } else {
            $comments = Comment::all($id, $u->id ?? null);
            $post->comments = $comments;

            view('post', [
                'post' => $post,
                'title' => $post->subject
            ]);
        }
    }

    public function toggleLike(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_login();

            if (!csrf_verify()) {
                bad_request('Ungültiges Formular-Token.');
            } else {
                if ($id <= 0) {
                    not_found('Post nicht gefunden');
                } else {
                    $post = post::find($id);

                    if ($post === null) {
                        not_found('Post nicht gefunden');
                    }

                    $u = current_user();

                    $post->toggle_like($u->id);
                    $this->view($post->id);
                }
            }
        } else {
            method_not_allowed();
        }
    }
}
