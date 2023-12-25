<?php 

namespace App\Interfaces;

interface CRUDInterface
{
    public function all();

    public function create(array $data);

    public function show(int $id);

    public function update(int $id, array $data);

    public function destroy(int $id);

    public function permanentlyDeleteById(int $id);
}
