<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\GetProductDetailRequest;
use App\Http\Requests\Product\InsertProductRequest;
use App\Services\Product\GetProductDetailService;
use App\Services\Product\GetProductService;
use App\Services\Product\InsertProductService;
use Illuminate\Http\JsonResponse;

class ProductController
{
    public function getProduct(GetProductService $service): JsonResponse
    {
        return $service->handle();
    }

    public function getProductDetail(GetProductDetailService $service, GetProductDetailRequest $request): JsonResponse
    {
        return $service->handle($request);
    }

    public function insertProduct(InsertProductService $service, InsertProductRequest $request): JsonResponse
    {
        return $service->handle($request);
    }
}
