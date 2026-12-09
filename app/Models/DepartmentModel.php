<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartmentModel extends Model
{
    protected $table            = 'departments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code',
        'name',
        'manager_name',
        'location',
        'budget',
        'description',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Return all departments with headcount and payroll total.
     */
    public function getDepartmentsWithStats(?string $search = null): array
    {
        $builder = $this->db->table('departments d')
            ->select('d.*, COUNT(e.id) AS employee_count, COALESCE(SUM(e.salary), 0) AS total_salary')
            ->join('employees e', 'e.department_id = d.id', 'left')
            ->groupBy('d.id')
            ->orderBy('d.name', 'ASC');

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $builder->groupStart()
                ->like('d.name', $term)
                ->orLike('d.code', $term)
                ->orLike('d.manager_name', $term)
                ->orLike('d.location', $term)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }
}
