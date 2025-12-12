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
        $this->requireAuth();
        $this->studentModel = new Student();
    }

    public function index()
    {
        // 1. Statistics (Counters)
        $totalStudents = $this->studentModel->countAll();
        $departments = $this->studentModel->getDepartments();
        $totalDepartments = count($departments);

        $today = date("Y-m-d");
        $todayAdditions = $this->studentModel->countAll("", "", $today);

        // 2. Pagination Logic for the "Student List" widget
        $page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;
        $perPage = 5; // Show 5 items per page on dashboard
        $offset = ($page - 1) * $perPage;

        // Fetch paginated data
        $paginatedStudents = $this->studentModel->getAll($perPage, $offset);

        // Calculate total pages
        $totalPages = ceil($totalStudents / $perPage);

        // 3. Pass everything to View
        $this->view
            ->setData([
                "totalStudents" => $totalStudents,
                "totalDepartments" => $totalDepartments,
                "todayAdditions" => $todayAdditions,
                // Pagination Data
                "recentStudents" => $paginatedStudents,
                "currentPage" => $page,
                "totalPages" => $totalPages,
                "title" => "Dashboard",
            ])
            ->render("dashboard/index");
    }
}
