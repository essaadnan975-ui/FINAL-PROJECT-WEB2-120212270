<?php
// clinicdesk/controllers/SpecializationController.php

class SpecializationController extends BaseController {
    private $specializationModel;

    public function __construct() {
        Auth::requireRole('admin');
        $this->specializationModel = new SpecializationModel();
    }

    public function index() {
        $data = [
            'title' => 'Manage Specializations',
            'specializations' => $this->specializationModel->getAll()
        ];
        $this->view('admin/specializations/index', $data);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'])) {
                Helpers::setFlash('danger', 'Invalid CSRF token.');
                Helpers::redirect('specialization');
            }

            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);

            if ($this->specializationModel->create($name)) {
                Helpers::setFlash('success', 'Specialization added.');
            } else {
                Helpers::setFlash('danger', 'Failed to add specialization.');
            }
            Helpers::redirect('specialization');
        }
    }

    public function delete($id) {
        // Checking for constraints ideally, but sticking to basic delete
        try {
            if ($this->specializationModel->delete($id)) {
                Helpers::setFlash('success', 'Specialization deleted.');
            } else {
                Helpers::setFlash('danger', 'Failed to delete specialization.');
            }
        } catch (\mysqli_sql_exception $e) {
            Helpers::setFlash('danger', 'Cannot delete specialization because doctors are assigned to it.');
        }
        Helpers::redirect('specialization');
    }
}
