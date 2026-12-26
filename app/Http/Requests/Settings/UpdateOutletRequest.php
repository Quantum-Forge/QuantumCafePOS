<?php

namespace App\Http\Requests\Settings;

use App\Models\Outlet;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOutletRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('outlet-management.edit') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Outlet $outlet */
        $outlet = $this->route('outlet');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique(Outlet::class, 'name')->ignore($outlet->id)],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
