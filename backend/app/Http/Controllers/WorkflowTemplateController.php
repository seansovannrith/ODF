<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WorkflowTemplate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkflowTemplateController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(
            $request->user()->can('user_management_access') || $request->user()->can('document_create'),
            403
        );

        return WorkflowTemplate::with('finalApprover:id,name,name_kh')
            ->orderBy('name')
            ->get();
    }

    public function store(Request $request)
    {
        $this->authorizeManage($request);
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;

        return response()->json(
            WorkflowTemplate::create($data)->load('finalApprover:id,name,name_kh'),
            201
        );
    }

    public function update(Request $request, WorkflowTemplate $workflowTemplate)
    {
        $this->authorizeManage($request);
        $workflowTemplate->update($this->validated($request, $workflowTemplate));

        return $workflowTemplate->fresh()->load('finalApprover:id,name,name_kh');
    }

    public function destroy(Request $request, WorkflowTemplate $workflowTemplate)
    {
        $this->authorizeManage($request);
        $workflowTemplate->delete();

        return response()->noContent();
    }

    protected function authorizeManage(Request $request): void
    {
        abort_unless($request->user()->can('user_management_access'), 403);
    }

    protected function validated(Request $request, ?WorkflowTemplate $template = null): array
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('workflow_templates')->ignore($template?->id),
            ],
            'reviewer_ids' => 'present|array',
            'reviewer_ids.*' => 'integer|distinct|exists:users,id',
            'final_approver_id' => 'required|integer|exists:users,id',
        ]);

        $approver = User::findOrFail($data['final_approver_id']);
        abort_unless($approver->hasPermission('document_approve_access'), 422, 'The selected final approver is not authorized.');
        abort_if(in_array((int) $data['final_approver_id'], array_map('intval', $data['reviewer_ids']), true), 422, 'The final approver cannot also be a reviewer.');

        return $data;
    }
}
