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
            o.ordering_id,
            o.address,
            o.ordering_time,
            GROUP_CONCAT(
                a.name
                ORDER BY oa.ordered_article_id
                SEPARATOR ', '
            ) AS article_names,
            SUM(a.price) AS total_price,
            MIN(oa.status) AS status
        FROM ordering AS o
        JOIN ordered_article AS oa
            ON o.ordering_id = oa.ordering_id
        JOIN article AS a
            ON oa.article_id = a.article_id
        GROUP BY
            o.ordering_id,
            o.address,
            o.ordering_time
        HAVING MIN(oa.status) >= 2
           AND MAX(oa.status) <= 3
        ORDER BY o.ordering_time ASC
    ";

    $result = $this->db->query($sql);

    return $result->fetch_all(MYSQLI_ASSOC);
}

public function markOrderInDelivery(int $orderingId): bool
{
    $sql = "
        UPDATE ordered_article
        SET status = 3
        WHERE ordering_id = ?
          AND status = 2
          AND ordering_id NOT IN (
              SELECT ordering_id
              FROM (
                  SELECT ordering_id
                  FROM ordered_article
                  WHERE status NOT IN (2, 3)
              ) AS incomplete_orders
          )
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $orderingId);
    $stmt->execute();

    $updated = $stmt->affected_rows > 0;

    $stmt->close();

    return $updated;
}
public function deleteDeliveredOrder(int $orderingId): bool
{
    $this->db->begin_transaction();

    try {
        $sql = "
            SELECT status
            FROM ordered_article
            WHERE ordering_id = ?
            FOR UPDATE
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $orderingId);
        $stmt->execute();

        $articles = $stmt->get_result()
                         ->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        if (empty($articles)) {
            $this->db->rollback();
            return false;
        }

        foreach ($articles as $article) {
            if ((int)$article['status'] !== 3) {
                $this->db->rollback();
                return false;
            }
        }

        // Alle bestellten Artikel löschen
        $stmt = $this->db->prepare("
            DELETE FROM ordered_article
            WHERE ordering_id = ?
        ");

        $stmt->bind_param("i", $orderingId);
        $stmt->execute();
        $stmt->close();

        // Die gesamte Bestellung löschen
        $stmt = $this->db->prepare("
            DELETE FROM ordering
            WHERE ordering_id = ?
        ");

        $stmt->bind_param("i", $orderingId);
        $stmt->execute();

        $deleted = $stmt->affected_rows === 1;
        $stmt->close();

        if (!$deleted) {
            $this->db->rollback();
            return false;
        }

        $this->db->commit();

        return true;

    } catch (Throwable $e) {
        $this->db->rollback();
        throw $e;
    }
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

