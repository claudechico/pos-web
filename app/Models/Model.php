<?php

namespace App\Models;

class Model
{
    protected $table;
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $beforeInsert = [];
    protected $beforeUpdate = [];
    
    private static $db = null;
    private $lastInsertId = null;
    private $errors = [];
    
    public function getDb()
    {
        return $this->db();
    }
    
    protected function db()
    {
        if (self::$db === null) {
            // Load database config
            require_once APPPATH . 'Config/Database.php';
            $dbConfigClass = new \Config\Database();
            $dbConfig = $dbConfigClass->default;
            
            $host = $dbConfig['hostname'] ?? 'localhost';
            $dbname = $dbConfig['database'] ?? 'pos';
            $username = $dbConfig['username'] ?? 'root';
            $password = $dbConfig['password'] ?? '';
            $port = $dbConfig['port'] ?? 3306;
            
            try {
                // Try socket connection first (common on Linux)
                $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
                self::$db = new \PDO($dsn, $username, $password);
                self::$db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                self::$db->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
            } catch (\PDOException $e) {
                // Try with socket if regular connection fails
                if (strpos($e->getMessage(), 'No such file or directory') !== false) {
                    try {
                        // Try using socket path (common on Linux)
                        $socket = '/var/run/mysqld/mysqld.sock'; // Common socket path
                        if (file_exists($socket)) {
                            $dsn = "mysql:unix_socket=$socket;dbname=$dbname;charset=utf8mb4";
                            self::$db = new \PDO($dsn, $username, $password);
                            self::$db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                            self::$db->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
                        } else {
                            throw $e;
                        }
                    } catch (\PDOException $e2) {
                        die("Database connection failed: " . $e2->getMessage() . "<br>Please check your database configuration in app/Config/Database.php");
                    }
                } else {
                    die("Database connection failed: " . $e->getMessage() . "<br>Please check your database configuration in app/Config/Database.php");
                }
            }
        }
        return self::$db;
    }
    
    public function find($id)
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    public function findAll()
    {
        $stmt = $this->db()->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }
    
    public function first()
    {
        $stmt = $this->db()->query("SELECT * FROM {$this->table} LIMIT 1");
        return $stmt->fetch() ?: null;
    }
    
    public function where($field, $value = null)
    {
        // If only one argument and it contains comparison operators, treat as raw where
        if ($value === null && (strpos($field, '<=') !== false || strpos($field, '>=') !== false || 
            strpos($field, '<') !== false || strpos($field, '>') !== false || 
            strpos($field, '=') !== false)) {
            // Raw where clause
            $qb = new QueryBuilder($this->db(), $this->table, $this->primaryKey);
            $qb->addRawWhere($field);
            return $qb;
        }
        
        return new QueryBuilder($this->db(), $this->table, $this->primaryKey, $field, $value);
    }
    
    public function like($field, $value, $side = 'both')
    {
        return new QueryBuilder($this->db(), $this->table, $this->primaryKey, $field, $value, 'like', $side);
    }
    
    public function orLike($field, $value, $side = 'both')
    {
        return new QueryBuilder($this->db(), $this->table, $this->primaryKey, $field, $value, 'orLike', $side);
    }
    
    public function insert($data)
    {
        // Run beforeInsert callbacks
        foreach ($this->beforeInsert as $callback) {
            if (method_exists($this, $callback)) {
                $data = $this->$callback(['data' => $data]);
                $data = $data['data'];
            }
        }
        
        // Add timestamps
        if ($this->useTimestamps) {
            $data[$this->createdField] = date('Y-m-d H:i:s');
            if ($this->updatedField) {
                $data[$this->updatedField] = date('Y-m-d H:i:s');
            }
        }
        
        // Filter allowed fields
        $data = array_intersect_key($data, array_flip($this->allowedFields));
        
        $fields = array_keys($data);
        $values = array_values($data);
        $placeholders = array_fill(0, count($fields), '?');
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($values);
        
        $this->lastInsertId = $this->db()->lastInsertId();
        return $this->lastInsertId;
    }
    
    public function update($id, $data)
    {
        // Run beforeUpdate callbacks
        foreach ($this->beforeUpdate as $callback) {
            if (method_exists($this, $callback)) {
                $data = $this->$callback(['data' => $data, 'id' => $id]);
                $data = $data['data'];
            }
        }
        
        // Add updated timestamp
        if ($this->useTimestamps && $this->updatedField) {
            $data[$this->updatedField] = date('Y-m-d H:i:s');
        }
        
        // Filter allowed fields
        $data = array_intersect_key($data, array_flip($this->allowedFields));
        
        $fields = array_keys($data);
        $values = array_values($data);
        $values[] = $id;
        
        $set = implode(' = ?, ', $fields) . ' = ?';
        $sql = "UPDATE {$this->table} SET $set WHERE {$this->primaryKey} = ?";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function delete($id)
    {
        $stmt = $this->db()->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?");
        return $stmt->execute([$id]);
    }
    
    public function countAllResults()
    {
        $stmt = $this->db()->query("SELECT COUNT(*) as count FROM {$this->table}");
        $result = $stmt->fetch();
        return (int)$result['count'];
    }
    
    public function getInsertID()
    {
        return $this->lastInsertId;
    }
    
    public function errors()
    {
        return $this->errors;
    }
    
    public function select($fields)
    {
        return new QueryBuilder($this->db(), $this->table, $this->primaryKey, null, null, 'select', null, $fields);
    }
    
    public function selectSum($field, $alias = null)
    {
        $alias = $alias ?: $field;
        $qb = new QueryBuilder($this->db(), $this->table, $this->primaryKey);
        $qb->setSelect("SUM($field) as $alias");
        return $qb;
    }
    
    public function selectCount($field, $alias = null)
    {
        $alias = $alias ?: $field;
        $qb = new QueryBuilder($this->db(), $this->table, $this->primaryKey);
        $qb->setSelect("COUNT($field) as $alias");
        return $qb;
    }
    
    public function orderBy($field, $direction = 'ASC')
    {
        $qb = new QueryBuilder($this->db(), $this->table, $this->primaryKey);
        $qb->orderBy($field, $direction);
        return $qb;
    }
}

// Query Builder for chaining
class QueryBuilder
{
    private $db;
    private $table;
    private $primaryKey;
    private $conditions = [];
    private $rawConditions = [];
    private $selectFields = '*';
    private $orderBy = [];
    private $limit = null;
    private $joins = [];
    
    public function __construct($db, $table, $primaryKey, $field = null, $value = null, $type = 'where', $side = 'both', $select = null, $orderField = null, $orderDir = 'ASC')
    {
        $this->db = $db;
        $this->table = $table;
        $this->primaryKey = $primaryKey;
        
        if ($field !== null) {
            $this->conditions[] = ['field' => $field, 'value' => $value, 'type' => $type, 'side' => $side];
        }
        
        if ($select !== null) {
            $this->selectFields = $select;
        }
        
        if ($orderField !== null) {
            $this->orderBy[] = "$orderField $orderDir";
        }
    }
    
    public function setSelect($fields)
    {
        $this->selectFields = $fields;
        return $this;
    }
    
    public function where($field, $value)
    {
        $this->conditions[] = ['field' => $field, 'value' => $value, 'type' => 'where', 'side' => 'both'];
        return $this;
    }
    
    public function orWhere($field, $value)
    {
        $this->conditions[] = ['field' => $field, 'value' => $value, 'type' => 'orWhere', 'side' => 'both'];
        return $this;
    }
    
    public function addRawWhere($condition)
    {
        $this->rawConditions[] = $condition;
        return $this;
    }
    
    public function orLike($field, $value, $side = 'both')
    {
        $this->conditions[] = ['field' => $field, 'value' => $value, 'type' => 'orLike', 'side' => $side];
        return $this;
    }
    
    public function join($table, $condition, $type = 'LEFT')
    {
        $this->joins[] = "$type JOIN $table ON $condition";
        return $this;
    }
    
    public function orderBy($field, $direction = 'ASC')
    {
        $this->orderBy[] = "$field $direction";
        return $this;
    }
    
    public function limit($limit)
    {
        $this->limit = (int)$limit;
        return $this;
    }
    
    public function selectSum($field, $alias = null)
    {
        $alias = $alias ?: $field;
        if ($this->selectFields === '*') {
            $this->selectFields = "SUM($field) as $alias";
        } else {
            $this->selectFields .= ", SUM($field) as $alias";
        }
        return $this;
    }
    
    public function selectCount($field, $alias = null)
    {
        $alias = $alias ?: $field;
        if ($this->selectFields === '*') {
            $this->selectFields = "COUNT($field) as $alias";
        } else {
            $this->selectFields .= ", COUNT($field) as $alias";
        }
        return $this;
    }
    
    public function first()
    {
        $this->limit = 1;
        $results = $this->execute();
        return $results[0] ?? null;
    }
    
    public function findAll()
    {
        return $this->execute();
    }
    
    private function execute()
    {
        $sql = "SELECT {$this->selectFields} FROM {$this->table}";
        
        // Add joins
        foreach ($this->joins as $join) {
            $sql .= " $join";
        }
        
        // Add conditions
        $params = [];
        $where = [];
        
        // Add raw conditions first (no parameters)
        foreach ($this->rawConditions as $rawCondition) {
            $where[] = $rawCondition;
        }
        
        // Add parameterized conditions
        if (!empty($this->conditions)) {
            foreach ($this->conditions as $index => $condition) {
                $field = $condition['field'];
                $value = $condition['value'];
                $type = $condition['type'];
                $side = $condition['side'];
                
                // Check if this is the first condition (excluding raw conditions)
                $isFirstCondition = (empty($where) && $index === 0);
                
                if ($type === 'like' || $type === 'orLike') {
                    $likeValue = $side === 'before' ? "%$value" : ($side === 'after' ? "$value%" : "%$value%");
                    if ($type === 'orLike' && !empty($where)) {
                        $where[] = " OR $field LIKE ?";
                    } else {
                        $where[] = "$field LIKE ?";
                    }
                    $params[] = $likeValue;
                } elseif ($type === 'orWhere') {
                    // Only add OR if there are existing conditions
                    if (!empty($where)) {
                        // Check if field already contains an operator
                        if (preg_match('/\s*(>=|<=|>|<|!=|=)\s*$/', trim($field), $matches)) {
                            $where[] = " OR " . trim($field) . " ?";
                        } else {
                            $where[] = " OR $field = ?";
                        }
                    } else {
                        // First condition, treat as regular WHERE
                        if (preg_match('/\s*(>=|<=|>|<|!=|=)\s*$/', trim($field), $matches)) {
                            $where[] = trim($field) . " ?";
                        } else {
                            $where[] = "$field = ?";
                        }
                    }
                    $params[] = $value;
                } else {
                    // Check if field already contains an operator (>=, <=, >, <, !=, =)
                    // Pattern matches operators at the end of the field string
                    if (preg_match('/\s*(>=|<=|>|<|!=|=)\s*$/', trim($field), $matches)) {
                        // Field already has operator, use it directly (operator is already in $field)
                        $where[] = trim($field) . " ?";
                    } else {
                        // No operator, add = by default
                        $where[] = "$field = ?";
                    }
                    $params[] = $value;
                }
            }
        }
        
        if (!empty($where)) {
            // Join conditions properly: raw conditions first, then AND for regular conditions
            $whereClause = [];
            $hasRaw = false;
            foreach ($where as $condition) {
                if (strpos($condition, ' OR ') === 0 || strpos($condition, 'OR ') === 0) {
                    // OR condition - append directly
                    $whereClause[] = $condition;
                } elseif (strpos($condition, 'AND ') === 0 || strpos($condition, 'and ') === 0) {
                    // AND condition - append directly
                    $whereClause[] = $condition;
                } else {
                    // Regular condition - add AND if not first
                    if (!empty($whereClause)) {
                        $whereClause[] = 'AND ' . $condition;
                    } else {
                        $whereClause[] = $condition;
                    }
                }
            }
            $sql .= " WHERE " . implode(' ', $whereClause);
        }
        
        // Add order by
        if (!empty($this->orderBy)) {
            $sql .= " ORDER BY " . implode(', ', $this->orderBy);
        }
        
        // Add limit
        if ($this->limit !== null) {
            $sql .= " LIMIT " . $this->limit;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
        
        // If it's a single aggregate function, return the first row
        if (strpos($this->selectFields, 'SUM(') !== false || strpos($this->selectFields, 'COUNT(') !== false) {
            return $results[0] ?? [];
        }
        
        return $results;
    }
}

