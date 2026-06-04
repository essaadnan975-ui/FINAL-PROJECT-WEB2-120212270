<?php
// clinicdesk/controllers/UserController.php

class UserController extends BaseController {
    private $userModel;
    private $doctorModel;
    private $specializationModel;

    public function __construct() {
        Auth::requireRole('admin');
        $this->userModel = new UserModel();
        $this->doctorModel = new DoctorModel();
        $this->specializationModel = new SpecializationModel();
    }

    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $role = isset($_GET['role']) ? $_GET['role'] : null;

        $total = $this->userModel->getTotalUsers($role);
        $paginator = new Paginator($total, $limit, $page);
        
        $users = $this->userModel->getAllUsers($paginator->getOffset(), $limit, $role);

        $data = [
            'title' => 'Manage Users',
            'users' => $users,
            'links' => $paginator->createLinks(7),
            'currentRole' => $role
        ];

        $this->view('admin/users/index', $data);
    }

    public function create() {
        $data = [
            'title' => 'Create User',
            'specializations' => $this->specializationModel->getAll()
        ];
        $this->view('admin/users/create', $data);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'])) {
                Helpers::setFlash('danger', 'Invalid CSRF token.');
                Helpers::redirect('user/create');
            }

            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];
            $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            if ($this->userModel->getUserByEmail($email)) {
                Helpers::setFlash('danger', 'Email already exists.');
                Helpers::redirect('user/create');
            }

            $userData = [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'phone' => $phone,
                'is_active' => $is_active
            ];

            if ($this->userModel->createUser($userData)) {
                $user_id = $this->userModel->getUserByEmail($email)['id']; // A bit hacky, normally get insert_id
                
                if ($role === 'doctor') {
                    $specialization_id = $_POST['specialization_id'];
                    $bio = filter_input(INPUT_POST, 'bio', FILTER_SANITIZE_STRING);
                    $consultation_fee = $_POST['consultation_fee'];
                    $available_days = is_array($_POST['available_days']) ? implode(',', $_POST['available_days']) : '';
                    
                    $this->doctorModel->createDoctor($user_id, $specialization_id, $bio, $consultation_fee, $available_days);
                }
                
                Helpers::setFlash('success', 'User created successfully.');
                Helpers::redirect('user');
            } else {
                Helpers::setFlash('danger', 'Failed to create user.');
                Helpers::redirect('user/create');
            }
        }
    }
    
    public function toggleActive($id) {
        $user = $this->userModel->getUserById($id);
        if ($user) {
            $status = $user['is_active'] == 1 ? 0 : 1;
            $this->userModel->updateUser($id, ['name' => $user['name'], 'email' => $user['email'], 'password' => '', 'role' => $user['role'], 'phone' => $user['phone'], 'is_active' => $status]);
            Helpers::setFlash('success', 'User status updated.');
        }
        Helpers::redirect('user');
    }
}
