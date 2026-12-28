<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pageId = $this->route('page')?->id;

        return [
            'key' => ['required', 'string', 'max:100', Rule::unique('pages', 'key')->ignore($pageId)],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string'],
        ];
    }
}
