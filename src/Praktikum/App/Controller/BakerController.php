<?php
declare(strict_types=1);

require_once 'App/Core/BaseController.php';
require_once 'App/Model/OrderingModel.php';

class BakerController extends BaseController
{
   
public function processData(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $orderedArticleId = filter_var(
        $_POST['ordered_article_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $newStatus = filter_var(
        $_POST['status'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $orderedArticleId === false ||
        $orderedArticleId === null ||
        $orderedArticleId <= 0 ||
        !in_array($newStatus, [1, 2], true)
    ) {
        http_response_code(400);
        exit('Ungültige Statusänderung');
    }

    $orderingModel = new OrderingModel();

    $updated = $orderingModel->updateArticleStatus(
        $orderedArticleId,
        $newStatus
    );

    if (!$updated) {
        http_response_code(409);
        exit('Statusänderung nicht möglich');
    }

    header('Location: ' . Router::generateUrl('baker'), true, 303);
    exit;
}


    private function getData(): array
    {
        $orderingModel = new OrderingModel();

        return [
            'title' => 'Bäcker',
            'orders' => $orderingModel->getGroupedOrdersForBaker()
        ];
    }

    public function generateResponse(): void
    {
        $data = $this->getData();

        $this->renderHtml(
            'App/View/baker.view.php',
            ['data' => $data]
        );
    }

    public function handleRequest(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (($_SESSION['role'] ?? null) !== 'baker') {
        header('Location: ' . Router::generateUrl('login'), true, 303);
        exit;
    }

    $this->processData();
    $this->generateResponse();
}
}
