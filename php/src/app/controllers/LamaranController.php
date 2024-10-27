<?php

namespace app\controllers;
use app\core\Controller;
use app\core\Application;
use app\exceptions\BaseException;
use app\exceptions\NotFoundException;
use app\exceptions\ForbiddenException;
use app\services\LamaranService;
use app\services\LowonganService;
use app\services\UserService;
use app\core\Request;
use app\middlewares\JobseekerMiddleware;

class LamaranController extends Controller {

    private LamaranService $lamaranService;
    private LowonganService $lowonganService;
    private UserService $userService;
    private string $uploadDir;

    public function __construct()
    {
        $this->viewPageDir = 'lamaran';
        $this->lamaranService = new LamaranService();
        $this->lowonganService = new LowonganService();
        $this->userService = new UserService();
        $this->uploadDir = Application::$BASE_PATH . '/assets//';
        $this->middlewares = [
            'applyPage' => JobseekerMiddleware::class,
            'apply' => JobseekerMiddleware::class,
        ];
    }
    
   
    public function index()
    {
        $data = [];
        $lamaranId = $this->lamaranService->getLamaranIdFromRequest();
        $lamaran = $this->lamaranService->getLamaranByLamaranId($lamaranId);
        $user = $this->userService->getUserById($lamaran['user_id']);

        $lowonganId = $this->lowonganService->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        if (empty($lowongan)) {
            throw new NotFoundException("Tidak ada lowongan dengan ID tersebut!");
        }
        else if (!isset($_SESSION['user_id']) || $lowongan['company_id'] !== $_SESSION['user_id']) {
            throw new ForbiddenException("Anda tidak boleh mengakses lowongan milik perusahaan lain!");
        }

        $data['lamaran'] = $lamaran;
        $data['user'] = $user;

        $this->render('index', $data);
    }

    public function editPage()
    {
        $lowonganId = $this->lowonganService->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        if (empty($lowongan)) {
            throw new NotFoundException("Tidak ada lowongan dengan ID tersebut!");
        }
        else if (!isset($_SESSION['user_id']) || $lowongan['company_id'] !== $_SESSION['user_id']) {
            throw new ForbiddenException("Anda tidak boleh mengakses lamaran lowongan milik perusahaan lain!");
        }
        $this->render('edit');
    }

    public function edit(Request $request)
    {
        $lowonganId = $this->lowonganService->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        if (empty($lowongan)) {
            throw new NotFoundException("Tidak ada lowongan dengan ID tersebut!");
        }
        else if (!isset($_SESSION['user_id']) || $lowongan['company_id'] !== $_SESSION['user_id']) {
            throw new ForbiddenException("Anda tidak boleh mengakses lamaran lowongan milik perusahaan lain!");
        }
        $data = $request->getBody();
        $data['lamaran_id'] = $this->lowonganService->getLowonganIdFromRequest();

        if (!isset($data['status_reason']) || $data['status_reason'] === '') {
            $errors['status_reason'] = "Alasan perubahan status tidak boleh kosong";
            $this->lowonganService->handleInputErrors($errors);
        }

        $this->lamaranService->updateLamaran($data);
    }

    public function applyPage()
    {
        $lowonganId = $this->lowonganService->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        if (empty($lowongan)) {
            throw new NotFoundException("Tidak ada lowongan dengan ID tersebut!");
        }

        $this->render('apply');
    }

    public function apply(Request $request)
    {
        $lowonganId = $this->lowonganService->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        if (empty($lowongan)) {
            throw new NotFoundException("Tidak ada lowongan dengan ID tersebut!");
        }
        $data = [
            'user_id' => $_SESSION['user_id'],
            'lowongan_id' => $this->lowonganService->getLowonganIdFromRequest()
        ];
        $errors = [];
        
        if (!isset($_FILES['file']['name'][0]) || $_FILES['file']['error'][0] !== UPLOAD_ERR_OK) {
            $errors['cv'] = 'File CV wajib diunggah';
            $this->lowonganService->handleInputErrors($errors);
        }

        $cvFilename = $_FILES['file']['name'][0];
        $cvFileExt = explode('.', $cvFilename);
        $cvFileExt = strtolower(end($cvFileExt));

        if ($cvFileExt !== 'pdf') {
            $errors['cv'] = 'File CV harus dalam bentuk .pdf';
            $this->lowonganService->handleInputErrors($errors);
        }
        
        $newFileName = uniqid() . '-' . $cvFilename;
        $targetFilePath = $this->uploadDir . 'pdf//' . $newFileName;

        move_uploaded_file($_FILES['file']['tmp_name'][0], $targetFilePath);

        $data['cv_path'] = 'assets/pdf/' . $newFileName;

        if (isset($_FILES['file']['name'][1]) && $_FILES['file']['error'][1] === UPLOAD_ERR_OK) {
            $videoFilename = $_FILES['file']['name'][1];
            $videoFileExt = explode('.', $videoFilename);
            $videoFileExt = strtolower(end($videoFileExt));

            if ($videoFileExt !== 'mp4') {
                $errors['video'] = 'File video harus dalam bentuk .mp4';
                $this->lowonganService->handleInputErrors($errors);
            }
            
            $newFileName = uniqid() . '-' . $videoFilename;
            $targetFilePath = $this->uploadDir . 'videos//' . $newFileName;

            move_uploaded_file($_FILES['file']['tmp_name'][1], $targetFilePath);

            $data['video_path'] = 'assets/videos/' . $newFileName;
        }

        $this->lamaranService->createLamaran($data);
    }
}