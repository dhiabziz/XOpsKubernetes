<?php

namespace app\controllers;
use app\core\Controller;
use app\services\LowonganService;

class HomeController extends Controller
{
    private LowonganService $lowonganService;

    public function __construct()
    {
        $this->viewPageDir = 'home';
        $this->lowonganService = new LowonganService();
    }

    public function index()
    {
        // $result = $this->lowonganService->getLowonganByUserId(7);
        // foreach ($result as $row) {
        //     foreach ($row as $col) {
        //         echo $col;
        //     }
        // }

        $this->render('index', ['hello' => 'world']);
    }
}