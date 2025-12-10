<?php

namespace App\Models;

class CustomerModel extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = ['name', 'email', 'phone', 'address', 'status'];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'email' => 'permit_empty|valid_email',
    ];
    
    public function getActiveCustomers()
    {
        return $this->where('status', 'active')->orderBy('name', 'ASC')->findAll();
    }
}

