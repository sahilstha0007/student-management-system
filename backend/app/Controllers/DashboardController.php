<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Student;

class DashboardController extends Controller
{
    private $studentModel;

    public function __construct()
    {
        parent::__construct();
        // This line protects the page!
        $this->requireAuth();
        $this->studentModel = new Student();
    }

    public function index()
    {
        $totalStudents = $this->studentModel->countAll();
        $departments = $this->studentModel->getDepartments();
        $totalDepartments = count($departments);

        $today = date("Y-m-d");
        $todayAdditions = $this->studentModel->countAll("", "", $today);

        $recentStudents = $this->studentModel->getAll(5, 0);

        $this->view
            ->setData([
                "totalStudents" => $totalStudents,
                "totalDepartments" => $totalDepartments,
                "todayAdditions" => $todayAdditions,
                "recentStudents" => $recentStudents,
                "title" => "Dashboard",
            ])
            ->render("dashboard/index");
    }
}
