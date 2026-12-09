<?php

namespace App\Controllers;

use App\Models\DepartmentModel;
use App\Models\EmployeeModel;

class DepartmentController extends BaseController
{
    protected DepartmentModel $departmentModel;

    public function __construct()
    {
        $this->departmentModel = new DepartmentModel();
    }

    public function index()
    {
        $search      = $this->request->getGet('q');
        $departments = $this->departmentModel->getDepartmentsWithStats($search);

        return view('departments/index', [
            'title'       => 'Departments — Northstar PeopleOS',
            'activeNav'   => 'departments',
            'departments' => $departments,
            'search'      => $search ?? '',
        ]);
    }

    /**
     * AJAX endpoint for live department search.
     */
    public function search()
    {
        $search      = $this->request->getGet('q');
        $departments = $this->departmentModel->getDepartmentsWithStats($search);

        $rowsHtml = view('departments/_table_rows', [
            'departments' => $departments,
        ]);

        return $this->response->setJSON([
            'count'     => count($departments),
            'rows_html' => $rowsHtml,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function create()
    {
        return view('departments/form', [
            'title'      => 'New Department — Northstar PeopleOS',
            'activeNav'  => 'departments',
            'mode'       => 'create',
            'department' => null,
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
        $this->departmentModel->insert($data);

        return redirect()->to('/departments')
            ->with('success', $data['name'] . ' department has been created.');
    }

    public function edit(int $id)
    {
        $department = $this->departmentModel->find($id);

        if (! $department) {
            return redirect()->to('/departments')
                ->with('error', 'Department not found.');
        }

        return view('departments/form', [
            'title'      => 'Edit ' . $department['name'] . ' — Northstar PeopleOS',
            'activeNav'  => 'departments',
            'mode'       => 'edit',
            'department' => $department,
        ]);
    }

    public function update(int $id)
    {
        $department = $this->departmentModel->find($id);

        if (! $department) {
            return redirect()->to('/departments')
                ->with('error', 'Department not found.');
        }

        $rules = $this->validationRules($id);

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->extractPayload();
        $this->departmentModel->update($id, $data);

        return redirect()->to('/departments')
            ->with('success', $data['name'] . ' department has been updated.');
    }

    public function delete(int $id)
    {
        $department = $this->departmentModel->find($id);

        if (! $department) {
            return redirect()->to('/departments')
                ->with('error', 'Department not found.');
        }

        $employeeModel = new EmployeeModel();
        $assignedCount = $employeeModel->where('department_id', $id)->countAllResults();

        if ($assignedCount > 0) {
            return redirect()->to('/departments')
                ->with('error', "Cannot delete {$department['name']} while {$assignedCount} employee(s) are assigned to it. Reassign them first.");
        }

        $this->departmentModel->delete($id);

        return redirect()->to('/departments')
            ->with('success', $department['name'] . ' department has been deleted.');
    }

    private function validationRules(?int $ignoreId = null): array
    {
        $codeUnique = $ignoreId ? "is_unique[departments.code,id,{$ignoreId}]" : 'is_unique[departments.code]';
        $nameUnique = $ignoreId ? "is_unique[departments.name,id,{$ignoreId}]" : 'is_unique[departments.name]';

        return [
            'code' => [
                'label'  => 'Department Code',
                'rules'  => "required|alpha_numeric|min_length[2]|max_length[16]|{$codeUnique}",
                'errors' => ['is_unique' => 'This department code is already in use.'],
            ],
            'name' => [
                'label'  => 'Department Name',
                'rules'  => "required|min_length[2]|max_length[100]|{$nameUnique}",
                'errors' => ['is_unique' => 'A department with this name already exists.'],
            ],
            'manager_name' => [
                'label' => 'Department Lead',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'location' => [
                'label' => 'Office Location',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'budget' => [
                'label' => 'Annual Budget',
                'rules' => 'required|numeric|greater_than_equal_to[0]',
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'permit_empty|max_length[1000]',
            ],
        ];
    }

    private function extractPayload(): array
    {
        return [
            'code'         => strtoupper(trim((string) $this->request->getPost('code'))),
            'name'         => trim((string) $this->request->getPost('name')),
            'manager_name' => trim((string) $this->request->getPost('manager_name')) ?: null,
            'location'     => trim((string) $this->request->getPost('location')) ?: null,
            'budget'       => (float) $this->request->getPost('budget'),
            'description'  => trim((string) $this->request->getPost('description')) ?: null,
        ];
    }
}
