<?php

namespace App\Model;

use App\Service\Config;

class ImagePost
{
    private ?int $id = null;
    private ?string $imageUrl = null;
    private ?string $caption = null;
    private ?string $content = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): ImagePost
    {
        $this->id = $id;
        return $this;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;

    }

    public function setImageUrl(?string $imageUrl): ImagePost
    {
        $this->imageUrl = $imageUrl;
        return $this;
    }

    public function getCaption(): ?string
    {
        return $this->caption;

    }

    public function setCaption(?string $caption): ImagePost
    {
        $this->caption = $caption;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;

    }

    public function setContent(?string $content): ImagePost
    {
        $this->content = $content;
        return $this;
    }

    public static function fromArray($array) : ImagePost
    {
        $imagePost = new self();
        $imagePost->fill($array);

        return $imagePost;
    }

    public function fill($array): ImagePost
    {
        if (isset($array['id']) && ! $this->getId()) {
            $this->setId($array['id']);
        }
        if (isset($array['imageUrl'])) {
            $this->setImageUrl($array['imageUrl']);
        }
        if (isset($array['caption'])) {
            $this->setCaption($array['caption']);
        }
        if (isset($array['content'])) {
            $this->setContent($array['content']);
        }

        return $this;
    }

    public static function findAll(): array
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM imagePost';
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $imagePosts = [];
        $imagePostsArray = $statement->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($imagePostsArray as $imagePostArray) {
            $imagePosts[] = self::fromArray($imagePostArray);
        }

        return $imagePosts;
    }

    public static function find($id): ?ImagePost
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM imagePost WHERE id = :id';
        $statement = $pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $imagePostArray = $statement->fetch(\PDO::FETCH_ASSOC);
        if (! $imagePostArray) {
            return null;
        }
        $imagePost = ImagePost::fromArray($imagePostArray);

        return $imagePost;
    }


    public function save(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        if (! $this->getId()) {
            $sql = "INSERT INTO imagePost (imageUrl, caption, content) VALUES (:imageUrl ,:caption, :content)";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                'imageUrl' => $this->getImageUrl(),
                'caption' => $this->getCaption(),
                'content' => $this->getContent(),
            ]);

            $this->setId($pdo->lastInsertId());
        } else {
            $sql = "UPDATE imagePost SET imageUrl = :imageUrl, caption = :caption, content = :content WHERE id = :id";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                ':imageUrl' => $this->getImageUrl(),
                ':caption' => $this->getCaption(),
                ':content' => $this->getContent(),
                ':id' => $this->getId(),
            ]);
        }
    }

    public function delete(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = "DELETE FROM imagePost WHERE id = :id";
        $statement = $pdo->prepare($sql);
        $statement->execute([
            ':id' => $this->getId(),
        ]);

        $this->setId(null);
        $this->setImageUrl(null);
        $this->setCaption(null);
        $this->setContent(null);
    }


}