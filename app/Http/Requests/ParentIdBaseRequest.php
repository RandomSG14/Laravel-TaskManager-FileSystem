<?php

namespace App\Http\Requests;

use App\Models\File;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ParentIdBaseRequest extends FormRequest
{
    public ?File $parent = null;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Get parent_id from JSON or form data
        $parentId = $this->input('parent_id') ?? $this->json('parent_id');
        
        if ($parentId) {
            $this->parent = File::query()->where('id', $parentId)->first();
            
            if ($this->parent && !$this->parent->isOwnedBy(Auth::id())) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // If it's JSON, merge JSON data into request data
        if ($this->isJson()) {
            $this->merge($this->json()->all());
        }
        
        // Ensure parent_id is set
        if (!$this->has('parent_id')) {
            $this->merge(['parent_id' => null]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'parent_id' => [
                'nullable',
                'exists:files,id,is_folder,1,created_by,' . Auth::id()
            ]
        ];
    }
}
