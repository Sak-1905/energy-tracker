<?php
<<<<<<< HEAD
// SQLite Database Connection
try {
    $db = new PDO("sqlite:database.sqlite");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

=======
// Simple JSON-based Database (Works with current PHP setup)
// Data is compatible with MySQL - can be migrated anytime
class SimpleDB {
    private $dataDir = __DIR__ . '/data';
    
    public function __construct() {
        if (!is_dir($this->dataDir)) {
            mkdir($this->dataDir, 0755, true);
        }
        $this->initializeTables();
    }
    
    private function initializeTables() {
        $files = ['users.json', 'energy_usage.json'];
        foreach ($files as $file) {
            $path = $this->dataDir . '/' . $file;
            if (!file_exists($path)) {
                file_put_contents($path, json_encode([]));
            }
        }
    }
    
    private function getFile($table) {
        return $this->dataDir . '/' . $table . '.json';
    }
    
    private function readTable($table) {
        $file = $this->getFile($table);
        $content = file_get_contents($file);
        return json_decode($content, true) ?? [];
    }
    
    private function writeTable($table, $data) {
        $file = $this->getFile($table);
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
    
    public function prepare($query) {
        return new SimpleStatement($this, $query);
    }
    
    public function exec($query) {
        return true;
    }
    
    public function setAttribute($attr, $value) {
    }
    
    public function insert($table, $data) {
        $records = $this->readTable($table);
        $maxId = 0;
        foreach ($records as $record) {
            if (isset($record['id']) && $record['id'] > $maxId) {
                $maxId = $record['id'];
            }
        }
        $data['id'] = $maxId + 1;
        $data['created_at'] = date('Y-m-d H:i:s');
        $records[] = $data;
        $this->writeTable($table, $records);
        return true;
    }
    
    public function update($table, $data, $where) {
        $records = $this->readTable($table);
        $updated = false;
        foreach ($records as &$record) {
            $matches = true;
            foreach ($where as $key => $value) {
                if (!isset($record[$key]) || $record[$key] != $value) {
                    $matches = false;
                    break;
                }
            }
            if ($matches) {
                $record = array_merge($record, $data);
                $updated = true;
            }
        }
        if ($updated) {
            $this->writeTable($table, $records);
        }
        return $updated;
    }
    
    public function delete($table, $where) {
        $records = $this->readTable($table);
        $records = array_filter($records, function($record) use ($where) {
            foreach ($where as $key => $value) {
                if (!isset($record[$key]) || $record[$key] != $value) {
                    return true;
                }
            }
            return false;
        });
        $this->writeTable($table, array_values($records));
        return true;
    }
    
    public function select($table, $where = null) {
        $records = $this->readTable($table);
        if ($where) {
            $records = array_filter($records, function($record) use ($where) {
                foreach ($where as $key => $value) {
                    if (!isset($record[$key]) || $record[$key] != $value) {
                        return false;
                    }
                }
                return true;
            });
        }
        return array_values($records);
    }
}

class SimpleStatement {
    private $db;
    private $query;
    private $results = [];
    
    public function __construct($db, $query) {
        $this->db = $db;
        $this->query = $query;
    }
    
    public function execute($params = []) {
        $query = strtoupper($this->query);
        
        if (strpos($query, 'SELECT') === 0) {
            return $this->executeSelect($params);
        } elseif (strpos($query, 'INSERT') === 0) {
            return $this->executeInsert($params);
        } elseif (strpos($query, 'UPDATE') === 0) {
            return $this->executeUpdate($params);
        } elseif (strpos($query, 'DELETE') === 0) {
            return $this->executeDelete($params);
        }
        return $this;
    }
    
    private function executeSelect($params) {
        preg_match('/SELECT .+ FROM (\w+)/i', $this->query, $matches);
        $table = $matches[1] ?? null;
        $this->results = [];
        
        if ($table) {
            $records = $this->db->select($table);
            if (strpos($this->query, 'WHERE') !== false) {
                $records = $this->filterResults($records, $params);
            }
            $this->results = $records;
        }
        return $this;
    }
    
    private function executeInsert($params) {
        preg_match('/INSERT INTO (\w+)/i', $this->query, $matches);
        $table = $matches[1] ?? null;
        $data = [];
        
        if (preg_match('/\(([^)]+)\)/', $this->query, $cols)) {
            $columns = array_map('trim', explode(',', $cols[1]));
            foreach ($columns as $i => $col) {
                if (isset($params[$i])) {
                    $data[$col] = $params[$i];
                }
            }
        }
        
        if ($table) {
            $this->db->insert($table, $data);
        }
        return $this;
    }
    
    private function executeUpdate($params) {
        preg_match('/UPDATE (\w+)/i', $this->query, $matches);
        $table = $matches[1] ?? null;
        
        if ($table) {
            $data = [];
            $where = [];
            
            if (preg_match('/SET (.+?) WHERE/i', $this->query, $m)) {
                $sets = array_map('trim', explode(',', $m[1]));
                $idx = 0;
                foreach ($sets as $set) {
                    $parts = explode('=', $set);
                    if (isset($params[$idx])) {
                        $data[trim($parts[0])] = $params[$idx];
                        $idx++;
                    }
                }
            }
            
            if (preg_match('/WHERE (.+)$/i', $this->query, $m)) {
                $condition = $m[1];
                if (strpos($condition, '=') !== false) {
                    $parts = explode('=', $condition);
                    $whereKey = trim($parts[0]);
                    if (isset($params[$idx])) {
                        $where[$whereKey] = $params[$idx];
                    }
                }
            }
            
            $this->db->update($table, $data, $where);
        }
        return $this;
    }
    
    private function executeDelete($params) {
        preg_match('/FROM (\w+)/i', $this->query, $matches);
        $table = $matches[1] ?? null;
        
        if ($table && preg_match('/WHERE (.+)$/i', $this->query, $m)) {
            $condition = $m[1];
            $where = [];
            if (strpos($condition, '=') !== false) {
                $parts = explode('=', $condition);
                $whereKey = trim($parts[0]);
                if (isset($params[0])) {
                    $where[$whereKey] = $params[0];
                }
            }
            $this->db->delete($table, $where);
        }
        return $this;
    }
    
    private function filterResults($records, $params) {
        $filtered = [];
        
        foreach ($records as $record) {
            if (preg_match('/WHERE (.+)$/i', $this->query, $m)) {
                $condition = $m[1];
                if (strpos($condition, '=') !== false && isset($params[0])) {
                    $parts = explode('=', $condition);
                    $key = trim($parts[0]);
                    if (isset($record[$key]) && $record[$key] == $params[0]) {
                        $filtered[] = $record;
                    }
                }
            }
        }
        return $filtered;
    }
    
    public function fetch() {
        if (is_array($this->results) && count($this->results) > 0) {
            return array_shift($this->results);
        }
        return false;
    }
    
    public function fetchAll($mode = null) {
        return $this->results ?? [];
    }
}

$db = new SimpleDB();

>>>>>>> 1047300b1abf56a99a1388ea71862a63888205e9
session_start();
?>
