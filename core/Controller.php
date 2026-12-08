<?php
/** Shared helpers for application controllers. */
abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        $path = VIEW_PATH . '/' . $view . '.php';
        if (!is_file($path)) {
            throw new RuntimeException('View not found: ' . $view);
        }
        extract($data, EXTR_SKIP);
        require $path;
    }
}
