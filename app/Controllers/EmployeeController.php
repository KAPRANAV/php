<?php

namespace App\Controllers;

use App\Models\DepartmentModel;
use App\Models\EmployeeModel;

class EmployeeController extends BaseController
{
    protected EmployeeModel $employeeModel;
    protected DepartmentModel $departmentModel;

    public function __construct()
    {
        $this->employeeModel   = new EmployeeModel();
        $this->departmentModel = new DepartmentModel();
    }

    public function index()
    {
        $query        = $this->request->getGet('q');
        $departmentId = $this->request->getGet('department_id');
        $status       = $this->request->getGet('status');
        $sort         = $this->request->getGet('sort') ?: 'newest';

        $employees   = $this->employeeModel->searchEmployees(
            $query,
            $departmentId ? (int) $departmentId : null,
            $status,
            $sort
        );
        $departments = $this->departmentModel->orderBy('name', 'ASC')->findAll();

        return view('employees/index', [
            'title'        => 'Employees — Northstar PeopleOS',
            'activeNav'    => 'employees',
            'employees'    => $employees,
            'departments'  => $departments,
            'filters'      => [
                'q'             => $query ?? '',
                'department_id' => $departmentId ?? '',
                'status'        => $status ?? '',
                'sort'          => $sort,
            ],
        ]);
    }

    /**
     * AJAX endpoint for live search, filtering, and sorting.
     */
    public function search()
    {
        $query        = $this->request->getGet('q');
        $departmentId = $this->request->getGet('department_id');
        $status       = $this->request->getGet('status');
        $sort         = $this->request->getGet('sort') ?: 'newest';

        $employees = $this->employeeModel->searchEmployees(
            $query,
            $departmentId ? (int) $departmentId : null,
            $status,
            $sort
        );

        $rowsHtml = view('employees/_table_rows', [
            'employees' => $employees,
        ]);

        return $this->response->setJSON([
            'count'     => count($employees),
            'rows_html' => $rowsHtml,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function show(int $id)
    {
        $employee = $this->employeeModel->findWithDepartment($id);

        if (! $employee) {
            return redirect()->to('/employees')
                ->with('error', 'Employee record not found.');
        }

        return view('employees/show', [
            'title'     => $employee['first_name'] . ' ' . $employee['last_name'] . ' — Northstar PeopleOS',
            'activeNav' => 'employees',
            'employee'  => $employee,
        ]);
    }

    public function create()
    {
        $departments = $this->departmentModel->orderBy('name', 'ASC')->findAll();

        return view('employees/form', [
            'title'       => 'Add Employee — Northstar PeopleOS',
            'activeNav'   => 'employees',
            'mode'        => 'create',
            'employee'    => null,
            'nextCode'    => $this->employeeModel->generateNextCode(),
            'departments' => $departments,
        ]);
    }

    public function store()
    {
        $rules = $this->validationRules();

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->extractPayload();
        $this->employeeModel->insert($data);

        return redirect()->to('/employees')
            ->with('success', $data['first_name'] . ' ' . $data['last_name'] . ' has been added to the directory.');
    }

    public function edit(int $id)
    {
        $employee = $this->employeeModel->find($id);

        if (! $employee) {
            return redirect()->to('/employees')
                ->with('error', 'Employee record not found.');
        }

        $departments = $this->departmentModel->orderBy('name', 'ASC')->findAll();

        return view('employees/form', [
            'title'       => 'Edit ' . $employee['first_name'] . ' ' . $employee['last_name'] . ' — Northstar PeopleOS',
            'activeNav'   => 'employees',
            'mode'        => 'edit',
            'employee'    => $employee,
            'nextCode'    => $employee['employee_code'],
            'departments' => $departments,
        ]);
    }

    public function update(int $id)
    {
        $employee = $this->employeeModel->find($id);

        if (! $employee) {
            return redirect()->to('/employees')
                ->with('error', 'Employee record not found.');
        }

        $rules = $this->validationRules($id);

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->extractPayload();
        $this->employeeModel->update($id, $data);

        return redirect()->to('/employees')
            ->with('success', $data['first_name'] . ' ' . $data['last_name'] . '\'s profile has been updated.');
    }

    public function delete(int $id)
    {
        $employee = $this->employeeModel->find($id);

        if (! $employee) {
            return redirect()->to('/employees')
                ->with('error', 'Employee record not found.');
        }

        $fullName = $employee['first_name'] . ' ' . $employee['last_name'];
        $this->employeeModel->delete($id);

        return redirect()->to('/employees')
            ->with('success', $fullName . ' has been removed from the directory.');
    }

    private function validationRules(?int $ignoreId = null): array
    {
        $codeUnique  = $ignoreId ? "is_unique[employees.employee_code,id,{$ignoreId}]" : 'is_unique[employees.employee_code]';
        $emailUnique = $ignoreId ? "is_unique[employees.email,id,{$ignoreId}]" : 'is_unique[employees.email]';

        return [
            'employee_code' => [
                'label'  => 'Employee ID',
                'rules'  => "required|min_length[3]|max_length[20]|{$codeUnique}",
                'errors' => ['is_unique' => 'This Employee ID is already assigned.'],
            ],
            'first_name' => [
                'label' => 'First Name',
                'rules' => 'required|min_length[2]|max_length[80]',
            ],
            'last_name' => [
                'label' => 'Last Name',
                'rules' => 'required|min_length[2]|max_length[80]',
            ],
            'email' => [
                'label'  => 'Work Email',
                'rules'  => "required|valid_email|max_length[150]|{$emailUnique}",
                'errors' => ['is_unique' => 'Another employee is already using this email address.'],
            ],
            'phone' => [
                'label' => 'Phone Number',
                'rules' => 'permit_empty|max_length[30]',
            ],
            'department_id' => [
                'label'  => 'Department',
                'rules'  => 'required|is_natural_no_zero',
                'errors' => ['is_natural_no_zero' => 'Please select a department.'],
            ],
            'job_title' => [
                'label' => 'Job Title',
                'rules' => 'required|min_length[2]|max_length[120]',
            ],
            'employment_type' => [
                'label' => 'Employment Type',
                'rules' => 'required|in_list[Full-time,Part-time,Contract]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,On Leave,Inactive]',
            ],
            'salary' => [
                'label' => 'Annual Salary',
                'rules' => 'required|numeric|greater_than_equal_to[0]',
            ],
            'hire_date' => [
                'label' => 'Hire Date',
                'rules' => 'required|valid_date[Y-m-d]',
            ],
            'address' => [
                'label' => 'Address',
                'rules' => 'permit_empty|max_length[255]',
            ],
        ];
    }

    private function extractPayload(): array
    {
        return [
            'employee_code'   => strtoupper(trim((string) $this->request->getPost('employee_code'))),
            'first_name'      => trim((string) $this->request->getPost('first_name')),
            'last_name'       => trim((string) $this->request->getPost('last_name')),
            'email'           => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'           => trim((string) $this->request->getPost('phone')) ?: null,
            'department_id'   => (int) $this->request->getPost('department_id'),
            'job_title'       => trim((string) $this->request->getPost('job_title')),
            'employment_type' => (string) $this->request->getPost('employment_type'),
            'status'          => (string) $this->request->getPost('status'),
            'salary'          => (float) $this->request->getPost('salary'),
            'hire_date'       => (string) $this->request->getPost('hire_date'),
            'address'         => trim((string) $this->request->getPost('address')) ?: null,
        ];
    }
}
