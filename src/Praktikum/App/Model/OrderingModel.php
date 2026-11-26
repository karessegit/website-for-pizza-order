<?php
declare(strict_types=1);
require_once 'App/Core/BaseModel.php';

class OrderingModel extends BaseModel
{
    // Enregistrer une nouvelle commande
    public function create(string $address): int
    {
        $sql = "INSERT INTO ordering (address, ordering_time)
                VALUES (?, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $address);
        $stmt->execute();

        $orderingId = $this->db->insert_id;
        $stmt->close();

        return $orderingId;
    }

    // Ajouter une pizza à une commande
    public function addOrderedArticle(
        int $orderingId,
        int $articleId,
        int $status = 0
    ): void {
        $sql = "INSERT INTO ordered_article
                (ordering_id, article_id, status)
                VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "iii",
            $orderingId,
            $articleId,
            $status
        );

        $stmt->execute();
        $stmt->close();

    }
public function getGroupedOrdersForBaker(): array
{
    $sql = "
        SELECT
            oa.ordered_article_id,
            oa.ordering_id,
            a.name AS article_name,
            oa.status,
            o.ordering_time
        FROM ordered_article AS oa
        JOIN article AS a
            ON oa.article_id = a.article_id
        JOIN ordering AS o
            ON oa.ordering_id = o.ordering_id
        WHERE oa.status IN (0, 1)
        ORDER BY o.ordering_time ASC, oa.ordered_article_id ASC
    ";

    $result = $this->db->query($sql);

    return $result->fetch_all(MYSQLI_ASSOC);
}


public function updateArticleStatus(
    int $orderedArticleId,
    int $newStatus
): bool {
    $sql = "
        UPDATE ordered_article
        SET status = ?
        WHERE ordered_article_id = ?
          AND status = ?
    ";

    $previousStatus = $newStatus - 1;

    $stmt = $this->db->prepare($sql);
    $stmt->bind_param(
        "iii",
        $newStatus,
        $orderedArticleId,
        $previousStatus
    );

    $stmt->execute();
    $updated = $stmt->affected_rows === 1;
    $stmt->close();

    return $updated;
}


public function getOrdersForDriver(): array
{
    $sql = "
        SELECT
            oa.ordered_article_id,
            oa.ordering_id,
            a.name AS article_name,
            o.address,
            o.ordering_time,
            oa.status
        FROM ordered_article AS oa
        JOIN article AS a
            ON oa.article_id = a.article_id
        JOIN ordering AS o
            ON oa.ordering_id = o.ordering_id
        WHERE oa.status IN (2, 3)
        ORDER BY o.ordering_time ASC,
                 oa.ordered_article_id ASC
    ";

    $result = $this->db->query($sql);

    return $result->fetch_all(MYSQLI_ASSOC);
}


public function deleteDeliveredArticle(int $orderedArticleId): bool
{
    $sql = "
        DELETE FROM ordered_article
        WHERE ordered_article_id = ?
          AND status = 3
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $orderedArticleId);
    $stmt->execute();

    $deleted = $stmt->affected_rows === 1;
    $stmt->close();

    return $deleted;
}


public function getCustomerOrder(int $orderingId): array
{
    $sql = "
        SELECT
            a.name AS article_name,
            oa.status
        FROM ordered_article AS oa
        JOIN article AS a
            ON oa.article_id = a.article_id
        WHERE oa.ordering_id = ?
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $orderingId);
    $stmt->execute();

    $result = $stmt->get_result();
    $orders = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    return $orders;
}

    }

