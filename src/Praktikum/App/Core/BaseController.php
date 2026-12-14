<?php
declare(strict_types=1);

abstract class BaseController
{
    protected function renderHtml(
        string $viewFile,
        array $viewData = []
    ): void {
        header('Content-Type: text/html; charset=UTF-8');

        extract($viewData, EXTR_SKIP);

        require $viewFile;
    }

    protected function renderJson(mixed $data): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        echo json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );
    }
}