<?php

namespace App\Repositories\Request;

use App\Repositories\Core\CoreRepository;
use App\Models\Request;

class RequestRepository extends CoreRepository implements RequestInterface
{
    public function __construct(Request $model)
    {
        parent::__construct($model);
    }

    public function getLastRequest()
    {
        return $this->model
            ->orderBy('created_at', 'DESC')
            ->first();
    }

    /**
     * Find a request by slug (requestId)
     */
    public function findBySlug(string $slug)
    {
        return $this->model->where('requestId', $slug)->first();
    }

    /**
     * Update workflow-related fields (HOD, manager, implementor, etc.)
     */
    public function updateWorkflow(int $id, array $data)
    {
        $request = $this->model->find($id);
        if (!$request) {
            return null;
        }

        $request->update($data);
        return $request;
    }
}
