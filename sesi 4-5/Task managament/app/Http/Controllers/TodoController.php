<?php
namespace App\Http\Controllers;

use App\Models\Todo;
use App\Http\Requests\TodoRequest;

class TodoController
{
    public function index()
    {
        header('Content-Type: application/json');
        $todos = Todo::all();
        echo json_encode([
            'success' => true,
            'data' => $todos,
            'count' => count($todos)
        ]);
    }

    public function store()
    {
        header('Content-Type: application/json');
        
        // Get input data
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate
        $request = new TodoRequest($input);
        
        if ($request->fails()) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'errors' => $request->errors()
            ]);
            return;
        }

        // Create todo
        $todo = Todo::create($request->valid());
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Todo created successfully',
            'data' => $todo
        ]);
    }

    public function show($id)
    {
        header('Content-Type: application/json');
        
        $todo = Todo::find($id);
        
        if (!$todo) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Todo not found'
            ]);
            return;
        }
        
        echo json_encode([
            'success' => true,
            'data' => $todo
        ]);
    }

    public function update($id)
    {
        header('Content-Type: application/json');
        
        // Check if todo exists
        $todo = Todo::find($id);
        if (!$todo) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Todo not found'
            ]);
            return;
        }

        // Get input data
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate
        $request = new TodoRequest($input);
        
        if ($request->fails()) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'errors' => $request->errors()
            ]);
            return;
        }

        // Update todo
        $updatedTodo = $todo->update($request->valid());
        
        echo json_encode([
            'success' => true,
            'message' => 'Todo updated successfully',
            'data' => $updatedTodo
        ]);
    }

    public function destroy($id)
    {
        header('Content-Type: application/json');
        
        if (Todo::destroy($id)) {
            echo json_encode([
                'success' => true,
                'message' => 'Todo deleted successfully'
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Todo not found'
            ]);
        }
    }
}