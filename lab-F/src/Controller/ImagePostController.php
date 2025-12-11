<?php

namespace App\Controller;

use App\Exception\NotFoundException;
use App\Model\ImagePost;
use App\Model\Post;
use App\Service\Router;
use App\Service\Templating;


class ImagePostController
{
    public function indexAction(Templating $templating, Router $router): ?string
    {
        $imagePosts = ImagePost::findAll();
        $html = $templating->render('imagePost/index.html.php', [
            'imagePosts' => $imagePosts,
            'router' => $router,
        ]);
        return $html;
    }

    public function createAction(?array $requestImagePost, Templating $templating, Router $router): ?string
    {
        if ($requestImagePost) {
            $post = ImagePost::fromArray($requestImagePost);
            // @todo missing validation
            $post->save();

            $path = $router->generatePath('imagePost-index');
            $router->redirect($path);
            return null;
        } else {
            $imagePost = new ImagePost();
        }

        $html = $templating->render('imagePost/create.html.php', [
            'imagePost' => $imagePost,
            'router' => $router,
        ]);
        return $html;
    }

    public function editAction(int $imagePostId, ?array $requestImagePost, Templating $templating, Router $router): ?string
    {
        $imagePost = ImagePost::find($imagePostId);
        if (! $imagePost) {
            throw new NotFoundException("Missing imagePost with id $imagePostId");
        }

        if ($requestImagePost) {
            $imagePost->fill($requestImagePost);
            // @todo missing validation
            $imagePost->save();

            $path = $router->generatePath('imagePost-index');
            $router->redirect($path);
            return null;
        }

        $html = $templating->render('imagePost/edit.html.php', [
            'imagePost' => $imagePost,
            'router' => $router,
        ]);
        return $html;
    }

    public function showAction(int $imagePostId, Templating $templating, Router $router): ?string
    {
        $imagePost = ImagePost::find($imagePostId);
        if (! $imagePost) {
            throw new NotFoundException("Missing post with id $imagePostId");
        }

        $html = $templating->render('imagePost/show.html.php', [
            'imagePost' => $imagePost,
            'router' => $router,
        ]);
        return $html;
    }

    public function deleteAction(int $imagePostId, Router $router): ?string
    {
        $imagePost = ImagePost::find($imagePostId);
        if (! $imagePost) {
            throw new NotFoundException("Missing post with id $imagePostId");
        }

        $imagePost->delete();
        $path = $router->generatePath('imagePost-index');
        $router->redirect($path);
        return null;
    }
}