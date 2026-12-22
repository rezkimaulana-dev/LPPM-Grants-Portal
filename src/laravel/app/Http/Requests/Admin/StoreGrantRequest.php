<?php

namespace App\Http\Requests\Admin;

class StoreGrantRequest extends GrantRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->baseRules();
    }
}
