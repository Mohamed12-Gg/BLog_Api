<?php

namespace App\Traits;

trait ApiResponseTrait
{
    public function success($data , $message = "success" , $status =200){
        return response()->json([
            "status" => $status,
            "message" => $message,
            "data" => $data
        ], $status);
    }

    public function error($data , $message = "error" , $status =500){
        return response()->json([
            "status" => $status,
            "message" => $message,
            "data" => $data
        ], $status);
    }


}
