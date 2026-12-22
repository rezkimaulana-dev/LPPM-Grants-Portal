<?php

namespace App\Http\Requests\Admin;

class UpdateGrantRequest extends GrantRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->baseRules();
    }
}
