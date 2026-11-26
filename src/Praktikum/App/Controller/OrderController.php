<?php
declare(strict_types=1);
require_once 'App/Core/BaseController.php';
require_once 'App/Model/ArticleModel.php';
require_once 'App/Model/OrderingModel.php';

class OrderController extends BaseController
{
    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $address = trim($_POST['address'] ?? '');
        $quantities = $_POST['quantity'] ?? [];

        if ($address === '' || !is_array($quantities)) {
            http_response_code(400);
            exit('Ungültige Bestellung');
        }

        $selectedArticles = [];

        foreach ($quantities as $articleId => $quantity) {
            $id = filter_var(
                $articleId,
                FILTER_VALIDATE_INT
            );

            $amount = filter_var(
                $quantity,
                FILTER_VALIDATE_INT
            );

            if ($id === false || $id <= 0 ||
                $amount === false || $amount < 0 ||
                $amount > 20) {
                http_response_code(400);
                exit('Ungültige Menge');
            }

            if ($amount > 0) {
                $selectedArticles[$id] = $amount;
            }
        }

        if (empty($selectedArticles)) {
            http_response_code(400);
            exit('Bitte mindestens eine Pizza auswählen.');
        }

        $orderingModel = new OrderingModel();
        $orderingId = $orderingModel->create($address);

        foreach ($selectedArticles as $articleId => $quantity) {
            for ($i = 0; $i < $quantity; $i++) {
                $orderingModel->addOrderedArticle(
                    $orderingId,
                    $articleId,
                    0
                );
            }
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['ordering_id'] = $orderingId;

        header('Location: ' . Router::generateUrl('customer'));
        exit;
    }

    private function getData(): array
    {
        $articleModel = new ArticleModel();

        return [
            'title' => 'Pizza bestellen',
            'articles' => $articleModel->getAll()
        ];
    }

    public function generateResponse(): void
    {
        $data = $this->getData();

        $this->renderHtml(
            'App/View/order.view.php',
            ['data' => $data]
        );
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}
