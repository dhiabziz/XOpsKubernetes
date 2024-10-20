<?php

namespace app\core;

class Controller
{
    protected const VIEW_DIR = __DIR__ . "/../views/";
    protected string $viewPageDir;
    protected array $middlewares = [];

    public function render(string $viewFile, array $data = []) {
        $viewPath = self::VIEW_DIR . $this->viewPageDir . "/" . $viewFile . ".php";
        $layoutPath = self::VIEW_DIR . "layouts/layout.php";
        $pageStyle = $viewFile;
        $pageTitle = ucwords($viewFile);

        if (!file_exists($viewPath)) {
            throw new \Exception("Failed to load view: File $viewFile not found.");
        }

        extract($data);
        
        ob_start();
        include_once($viewPath);
        $content = ob_get_clean();

        include_once($layoutPath);
    }

    public function renderComponent(string $componentFile, array $data = [])
    {
        extract($data);
        
        ob_start();
        include_once self::VIEW_DIR . "/components/$componentFile.php";
        return ob_get_clean();
    }

    public function getMiddlewares() {
        return $this->middlewares;
    }
}