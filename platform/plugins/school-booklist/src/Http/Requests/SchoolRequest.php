<?php

namespace Botble\SchoolBooklist\Http\Requests;

use Botble\Support\Http\Requests\Request;

class SchoolRequest extends Request
{
    public function rules()
    {
        $id = $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:schools,slug,' . $id,
            'location' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'status' => 'required|string|in:published,draft',
        ];
    }
}
