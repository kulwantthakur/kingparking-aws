<?php

namespace App\Repositories;


use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Interfaces\CrudInterface;

class BaseRepository implements CRUDInterface{
    protected $model;

    /**
     * BaseRepository constructor.
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function all(){
        return $this->model->all();
    }

    /**
     * Create a model.
     *
     * @return Model
     */
    public function create(array $payload)
    {
        $payload = $this->getTranslatablePayload($payload);

        $model = $this->model->create($payload);

        return $model->fresh();
    }

     /**
     * Show single record.
     */
    public function show($id)
    {
        return $this->model->find($id);
    }

    /**
     * Update existing model.
     */
    public function update(int $modelId, array $payload) : bool
    {

        $payload = $this->getTranslatablePayload($payload);

        $model = $this->findById($modelId);

        return $model->update($payload);
    }

    /**
     * Delete model by id.
     */
    public function destroy(int $modelId) : bool
    {
        return $this->model->destroy($modelId);
    }

    /**
     * Permanently delete model by id.
     */
    public function permanentlyDeleteById(int $modelId) : bool
    {
        return $this->findTrashedById($modelId)->forceDelete();
    }

     /**
     * Find model by id.
     */
    public function findById(
        int $modelId,
        array $columns = ['*'],
        array $relations = [],
        array $appends = []
    ) : ?Model {
        return $this->model
            ->select($columns)
            ->with($relations)
            ->findOrFail($modelId)
            ->append($appends);
    }


    protected function getTranslatablePayload($payload) : array
    {
        $translatables = $this->model->translatable;

        if (isset($translatables) && count($translatables) > 0) {
            foreach ($translatables as $translatable) {
                $trans = [];

                foreach (Language::active()->get() as $lang) {
                    $var = $translatable . '_' . $lang->code;
                    $trans[$lang->code] = $payload[$var];
                }

                $payload[$translatable] = $trans;
            }
        }

        return $payload;
    }
}