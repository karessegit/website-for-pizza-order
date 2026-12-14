<?php
declare(strict_types=1);

require_once 'App/Core/BaseController.php';
require_once 'App/Model/OrderingModel.php';

class ApiController extends BaseController
{
    private array $route;

    public function __construct(array $route)
    {
        $this->route = $route;
    }

    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            header('Allow: GET');

            $this->renderJson([
                'error' => 'Method Not Allowed'
            ]);

            exit;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function getData(): array
    {
        $orderingId = $_SESSION['ordering_id'] ?? null;

        $resource = $this->route['resource'];
        $parameter = $this->route['parameter'];

        // Normale API-Route: /api
        if ($resource === null && $parameter === null) {

            if ($orderingId === null) {
                return [];
            }

            $orderingModel = new OrderingModel();

            return $orderingModel->getCustomerOrder(
                (int)$orderingId
            );
        }

        // Ressource überprüfen
        if ($resource !== 'ordering') {
            http_response_code(404);

            return ['error' => 'Resource not found'];
        }

        // Bestell-ID überprüfen
        $requestedId = filter_var(
            $parameter,
            FILTER_VALIDATE_INT
        );

        if ($requestedId === false || $requestedId <= 0) {
            http_response_code(400);

            return ['error' => 'Invalid ordering ID'];
        }

        // Zugriffskontrolle
        if ($orderingId === null ||
            $requestedId !== (int)$orderingId) {

            http_response_code(403);

            return ['error' => 'Access denied'];
        }

        $orderingModel = new OrderingModel();

        return $orderingModel->getCustomerOrder(
            $requestedId
        );
    }

    public function generateResponse(): void
    {
        $this->renderJson($this->getData());
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}