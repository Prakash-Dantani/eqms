<?php

namespace App\Services\Training;

use App\Models\Training\TrainingType;

class TrainingTypeService
{

    public function getAll($search=null)
    {

        return TrainingType::when(

            $search,

            function($q) use($search){

                $q->where(

                    'training_type_name',

                    'LIKE',

                    "%{$search}%"

                );

            }

        )

        ->orderBy('display_order')

        ->paginate(10)

        ->withQueryString();

    }


    public function create(array $data)
    {

        return TrainingType::create($data);

    }


    public function getById($id)
    {

        return TrainingType::findOrFail($id);

    }


    public function update($id,array $data)
    {

        $model=$this->getById($id);

        $model->update($data);

        return true;

    }


    public function delete($id)
    {

        return $this->getById($id)->delete();

    }

}