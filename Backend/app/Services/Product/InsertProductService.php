<?php

namespace App\Services\Product;

use App\Exceptions\BaseException;
use App\Http\Requests\Product\InsertProductRequest;
use App\Models\Product;
use App\Models\ProductImage;
use App\Utils\ResponseUtil;
use App\Utils\UserUtil;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class InsertProductService
{
    /**
     * @throws Throwable
     */
    public function handle(InsertProductRequest $request): JsonResponse
    {
        $list_rollback_file_path = [];
        $id_user = UserUtil::getCurrentIdUser();

        $connection = DB::connection('mysql');
        $connection->beginTransaction();
        try {
            $name = $request->validated('name');
            $description = $request->validated('description');
            $price = $request->validated('price');
            $quantity = $request->validated('quantity');
            $file_thumbnail = $request->file('file_thumbnail');
            $list_image = $request->file('list_image');

            $thumbnail_file_path = null;
            if ($file_thumbnail) {
                $thumbnail_file_path = 'products/' . Str::ulid() . '.' . $file_thumbnail->extension();
                Storage::disk('public')->put($thumbnail_file_path, file_get_contents($file_thumbnail));
                $list_rollback_file_path[] = $thumbnail_file_path;
            }

            $product = Product::query()->create([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'quantity' => $quantity,
                'lock_quantity' => 0,
                'shipped_quantity' => 0,
                'thumbnail_location' => $thumbnail_file_path,
                'updated_by' => $id_user,
            ]);

            if (!empty($list_image)) {
                foreach ($list_image as $image) {
                    $image_file_path = 'products/' . Str::ulid() . '.' . $image->extension();
                    Storage::disk('public')->put($image_file_path, file_get_contents($image));
                    $list_rollback_file_path[] = $image_file_path;

                    ProductImage::query()->create([
                        'id_product' => $product->id,
                        'image_location' => $image_file_path,
                        'updated_by' => $id_user,
                    ]);
                }
            }

            $connection->commit();
            return ResponseUtil::success(message: 'Product inserted successfully.');

        } catch (Throwable $throwable) {
            $connection->rollBack();

            if (!empty($list_rollback_file_path)) {
                Storage::disk('public')->delete($list_rollback_file_path);
            }

            throw new BaseException($throwable->getMessage(), $throwable->getCode());
        }
    }
}
