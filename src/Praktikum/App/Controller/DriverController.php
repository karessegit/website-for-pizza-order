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

    $orderingId = filter_var(
        $_POST['ordering_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $action = $_POST['action'] ?? '';

    if (
        $orderingId === false ||
        $orderingId === null ||
        $orderingId <= 0
    ) {
        http_response_code(400);
        exit('Ungültige Bestellnummer');
    }

    $orderingModel = new OrderingModel();

    if ($action === 'unterwegs') {

        $success = $orderingModel->markOrderInDelivery(
            $orderingId
        );

    } elseif ($action === 'ausgeliefert') {

        $success = $orderingModel->deleteDeliveredOrder(
            $orderingId
        );

    } else {
        http_response_code(400);
        exit('Ungültige Aktion');
    }

    if (!$success) {
        http_response_code(409);
        exit('Aktion nicht möglich');
    }

    header(
        'Location: ' . Router::generateUrl('driver'),
        true,
        303
    );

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
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (($_SESSION['role'] ?? null) !== 'driver') {
        header('Location: ' . Router::generateUrl('login'), true, 303);
        exit;
    }

    $this->processData();
    $this->generateResponse();
}
}
