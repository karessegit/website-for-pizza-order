<?php
declare(strict_types=1);

require_once 'App/Core/BaseController.php';
require_once 'App/Model/OrderingModel.php';

class DriverController extends BaseController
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

    $action = $_POST['action'] ?? '';

    if (
        $orderedArticleId === false ||
        $orderedArticleId === null ||
        $orderedArticleId <= 0
    ) {
        http_response_code(400);
        exit('Ungültige Artikel-ID');
    }

    $orderingModel = new OrderingModel();

    if ($action === 'unterwegs') {
        // Status 2 -> 3
        $success = $orderingModel->updateArticleStatus(
            $orderedArticleId,
            3
        );

    } elseif ($action === 'ausgeliefert') {
        // Supprimer uniquement si status = 3
        $success = $orderingModel->deleteDeliveredArticle(
            $orderedArticleId
        );

    } else {
        http_response_code(400);
        exit('Ungültige Aktion');
    }

    if (!$success) {
        http_response_code(409);
        exit('Aktion nicht möglich');
    }

    // POST / Redirect / GET
   header('Location: ' . Router::generateUrl('driver'), true, 303);
    exit;
}


    private function getData(): array
    {
        $orderingModel = new OrderingModel();

        return [
            'title' => 'Fahrer',
            'orders' => $orderingModel->getOrdersForDriver()
        ];
    }

    public function generateResponse(): void
    {
        $data = $this->getData();

        $this->renderHtml(
            'App/View/driver.view.php',
            ['data' => $data]
        );
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}
