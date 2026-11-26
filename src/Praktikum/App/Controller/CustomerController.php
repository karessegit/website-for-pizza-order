<?php
declare(strict_types=1);

require_once 'App/Core/BaseController.php';
require_once 'App/Model/OrderingModel.php';

class CustomerController extends BaseController
{
    public function processData(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function getData(): array
    {
        $orderingId = $_SESSION['ordering_id'] ?? null;
        $orders = [];

        if ($orderingId !== null) {
            $orderingModel = new OrderingModel();
            $orders = $orderingModel->getCustomerOrder(
                (int)$orderingId
            );
        }

        return [
            'title' => 'Kundenstatus',
            'ordering_id' => $orderingId,
            'orders' => $orders
        ];
    }

    public function generateResponse(): void
    {
        $data = $this->getData();

        $this->renderHtml(
            'App/View/customer.view.php',
            ['data' => $data]
        );
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}
