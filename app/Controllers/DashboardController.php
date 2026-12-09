<?php

namespace App\Controllers;

use App\Models\DepartmentModel;
use App\Models\EmployeeModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $employeeModel   = new EmployeeModel();
        $departmentModel = new DepartmentModel();

        $stats       = $employeeModel->getDashboardStats();
        $departments = $departmentModel->getDepartmentsWithStats();
        $recentHires = $employeeModel->searchEmployees(null, null, null, 'newest');

        return view('dashboard/index', [
            'title'       => 'Overview — Northstar PeopleOS',
            'activeNav'   => 'dashboard',
            'stats'       => $stats,
            'departments' => $departments,
            'recentHires' => array_slice($recentHires, 0, 6),
        ]);
    }
}
