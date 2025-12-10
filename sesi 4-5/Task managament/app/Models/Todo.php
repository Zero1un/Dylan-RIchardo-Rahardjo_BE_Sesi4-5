<?php
namespace App\Models;

class Todo
{
    private static $storageFile = __DIR__ . '/../../database/todos.json';
    private static $todos = [];
    public $id;
    public $title;
    public $description;
    public $priority;
    public $created_at;
    public $updated_at;

    public function __construct($data = [])
    {
        $this->id = $data['id'] ?? uniqid();
        $this->title = $data['title'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->priority = $data['priority'] ?? 'medium';
        $this->created_at = $data['created_at'] ?? date('Y-m-d H:i:s');
        $this->updated_at = $data['updated_at'] ?? date('Y-m-d H:i:s');
    }

    private static function loadTodos()
    {
        if (file_exists(self::$storageFile)) {
            $json = file_get_contents(self::$storageFile);
            self::$todos = json_decode($json, true) ?? [];
        }
        return array_map(function($todo) {
            return new self($todo);
        }, self::$todos);
    }

    private static function saveTodos()
    {
        $data = array_map(function($todo) {
            return [
                'id' => $todo->id,
                'title' => $todo->title,
                'description' => $todo->description,
                'priority' => $todo->priority,
                'created_at' => $todo->created_at,
                'updated_at' => $todo->updated_at
            ];
        }, self::$todos);
        file_put_contents(self::$storageFile, json_encode($data, JSON_PRETTY_PRINT));
    }

    public static function all()
    {
        return self::loadTodos();
    }

    public static function find($id)
    {
        $todos = self::loadTodos();
        foreach ($todos as $todo) {
            if ($todo->id == $id) {
                return $todo;
            }
        }
        return null;
    }

    public static function create($data)
    {
        self::loadTodos();
        $todo = new self($data);
        self::$todos[] = $todo;
        self::saveTodos();
        return $todo;
    }

    public function update($data)
    {
        $this->title = $data['title'] ?? $this->title;
        $this->description = $data['description'] ?? $this->description;
        $this->priority = $data['priority'] ?? $this->priority;
        $this->updated_at = date('Y-m-d H:i:s');
        
        self::loadTodos();
        foreach (self::$todos as $key => $todo) {
            if ($todo->id == $this->id) {
                self::$todos[$key] = $this;
                break;
            }
        }
        self::saveTodos();
        
        return $this;
    }

    public static function destroy($id)
    {
        self::loadTodos();
        $found = false;
        foreach (self::$todos as $key => $todo) {
            if ($todo->id == $id) {
                unset(self::$todos[$key]);
                $found = true;
                break;
            }
        }
        if ($found) {
            self::$todos = array_values(self::$todos);
            self::saveTodos();
        }
        return $found;
    }
}