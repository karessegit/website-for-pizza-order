<?php
declare(strict_types=1);

require_once 'App/Core/BaseModel.php';

class ArticleModel extends BaseModel
{
    public function getAll(): array
    {
        $sql = "SELECT article_id, name, picture, price FROM article";

        $result = $this->db->query($sql);

        if ($result === false) {
            throw new Exception(
                "Erreur SQL : " . $this->db->error
            );
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}