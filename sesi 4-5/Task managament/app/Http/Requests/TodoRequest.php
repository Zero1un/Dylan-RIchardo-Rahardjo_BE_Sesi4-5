<?php
namespace App\Http\Requests;

class TodoRequest
{
    private $data;
    private $errors = [];

    public function __construct($input)
    {
        $this->data = $input;
        $this->validate();
    }

    private function validate()
    {
        // Title validation
        if (empty($this->data['title'])) {
            $this->errors['title'] = 'Title is required';
        } elseif (strlen($this->data['title']) > 255) {
            $this->errors['title'] = 'Title cannot exceed 255 characters';
        }

        // Priority validation
        if (empty($this->data['priority'])) {
            $this->errors['priority'] = 'Priority is required';
        } elseif (!in_array($this->data['priority'], ['low', 'medium', 'high'])) {
            $this->errors['priority'] = 'Priority must be low, medium, or high';
        }

        // Description validation (optional)
        if (isset($this->data['description']) && !is_string($this->data['description'])) {
            $this->errors['description'] = 'Description must be a string';
        }
    }

    public function fails()
    {
        return !empty($this->errors);
    }

    public function errors()
    {
        return $this->errors;
    }

    public function valid()
    {
        return [
            'title' => $this->data['title'] ?? '',
            'description' => $this->data['description'] ?? '',
            'priority' => $this->data['priority'] ?? 'medium'
        ];
    }
}