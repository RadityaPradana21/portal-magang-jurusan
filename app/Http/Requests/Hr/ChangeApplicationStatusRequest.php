<?php

namespace App\Http\Requests\Hr;

use App\Models\Application;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ChangeApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $application = $this->route('application');

        return $this->user()?->role === 'hr'
            && $this->user()?->status === 'active'
            && $application instanceof Application
            && Gate::allows('updateStatusForHr', $application);
    }

    public function rules(): array
    {
        $application = $this->route('application');
        $transitions = [
            'submitted' => ['reviewed', 'rejected'],
            'reviewed' => ['shortlisted', 'rejected'],
            'shortlisted' => ['interview', 'rejected'],
            'interview' => ['accepted', 'rejected'],
        ];
        $allowed = $application instanceof Application
            ? ($transitions[$application->status] ?? [])
            : [];

        return [
            'status' => ['required', Rule::in($allowed)],
        ];
    }
}
