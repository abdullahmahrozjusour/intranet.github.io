<?php


namespace App\Repositories\Request;

use App\Repositories\Core\CoreInterface;

interface RequestInterface extends CoreInterface
{
    public function getLastRequest();

    public function findBySlug(string $slug); // fetch request by slug

    public function updateWorkflow(int $id, array $data); // update hod, manager, implementor, etc.
}
