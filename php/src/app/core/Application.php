<?php

namespace app\core;
use app\exceptions\BaseException;

class Application
{
    public static Application $app;
    public static Database $db;
    public static array $config;
    public static string $BASE_PATH;
    public Router $router;
    public Request $request;
    public Response $response;


    public function __construct(array $config, string $base_path)
    {
        self::$app = $this;
        self::$db = new Database($config['db']);
        self::$config = $config;
        self::$BASE_PATH = $base_path;
        $this->router = new Router();
        $this->request = new Request();
        $this->response = new Response();
    }

    public function run()
    {
        try {
            echo $this->router->resolve($this->request);
        }
        catch (BaseException $e) {
            $e->handle();
        }
        catch (\Exception $e) {
            echo $e->getMessage();
        }
    }
}