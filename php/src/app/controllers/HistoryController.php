<?php

namespace app\controllers;
use app\core\Application;
use app\core\Controller;
use app\services\LowonganService;
use app\services\UserService;
use app\services\LamaranService;
use app\exceptions\NotFoundException;

class HistoryController extends Controller {

    private LowonganService $lowonganService;
    private UserService $userService;
    private LamaranService $lamaranService;

    public function __construct()
    {
        $this->viewPageDir = 'history';
        $this->lowonganService = new LowonganService();
        $this->userService = new UserService();
        $this->lamaranService = new LamaranService();
    }
    
   
    public function index()
    {
        $hasLoggedIn = !empty($_SESSION['username']);
        $role = $hasLoggedIn ? $_SESSION['role'] : 'guest';
        
        $role = $this->userService->getCurrentRole();

        $data = $this->lowonganData();

        $this->render('index', $data);
    }

    public function lowonganData()
    {
       
        $data = $this->lamaranService->isUserMelamar($_SESSION['user_id']);


        foreach ($data as $row)
        {
        
                $createdAt = new \DateTime($row['created_at']);
                $row['created_at'] = $createdAt;
        }
        

        return $data;
    }

    public function search()
    {
        $options = Application::$app->request->getQueryParams();
        $result = $this->lowonganService->getLowongan($options);
        $data = $this->lowonganData($result);
        return $this->renderComponent('home/lowongan-card', $data);
    }

}
