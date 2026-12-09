<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table            = 'employees';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'phone',
        'department_id',
        'job_title',
        'employment_type',
        'status',
        'salary',
        'hire_date',
        'address',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Fetch employees joined with department info, supporting search & filters.
     */
    public function searchEmployees(
        ?string $query = null,
        ?int $departmentId = null,
        ?string $status = null,
        string $sort = 'newest'
    ): array {
        $builder = $this->db->table('employees e')
            ->select('e.*, d.name AS department_name, d.code AS department_code')
            ->join('departments d', 'd.id = e.department_id', 'left');

        if ($query !== null && trim($query) !== '') {
            $term = trim($query);
            $builder->groupStart()
                ->like('e.first_name', $term)
                ->orLike('e.last_name', $term)
                ->orLike("CONCAT(e.first_name, ' ', e.last_name)", $term)
                ->orLike('e.email', $term)
                ->orLike('e.employee_code', $term)
                ->orLike('e.job_title', $term)
                ->orLike('d.name', $term)
                ->groupEnd();
        }

        if ($departmentId !== null && $departmentId > 0) {
            $builder->where('e.department_id', $departmentId);
        }

        if ($status !== null && $status !== '' && in_array($status, ['Active', 'On Leave', 'Inactive'], true)) {
            $builder->where('e.status', $status);
        }

        switch ($sort) {
            case 'name_asc':
                $builder->orderBy('e.first_name', 'ASC')->orderBy('e.last_name', 'ASC');
                break;
            case 'salary_desc':
                $builder->orderBy('e.salary', 'DESC');
                break;
            case 'hire_asc':
                $builder->orderBy('e.hire_date', 'ASC');
                break;
            case 'newest':
            default:
                $builder->orderBy('e.id', 'DESC');
                break;
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Fetch a single employee with department details.
     */
    public function findWithDepartment(int $id): ?array
    {
        $row = $this->db->table('employees e')
            ->select('e.*, d.name AS department_name, d.code AS department_code, d.manager_name AS department_manager')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->where('e.id', $id)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    /**
     * Generate the next sequential employee code (e.g., EMP-1015).
     */
    public function generateNextCode(): string
    {
        $row = $this->selectMax('id')->first();
        $nextNum = 1001 + (int) ($row['id'] ?? 0);

        return 'EMP-' . $nextNum;
    }

    /**
     * Aggregate dashboard metrics.
     */
    public function getDashboardStats(): array
    {
        $total      = $this->countAllResults(false);
        $active     = $this->where('status', 'Active')->countAllResults(false);
        $onLeave    = $this->where('status', 'On Leave')->countAllResults(false);
        $payrollRow = $this->selectSum('salary')->where('status !=', 'Inactive')->first();

        return [
            'total_employees' => $total,
            'active_count'    => $active,
            'on_leave_count'  => $onLeave,
            'annual_payroll'  => (float) ($payrollRow['salary'] ?? 0),
        ];
    }
}
