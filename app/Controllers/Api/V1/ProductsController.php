<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;
use App\Models\ProductModel;

class ProductsController extends BaseApiController
{
    protected $modelName = ProductModel::class;
    protected $format    = 'json';

    public function index()
    {
        $products = $this->model->findAll();
        return $this->sendResponse($products, 'Products retrieved successfully');
    }

    public function show($id = null)
    {
        $product = $this->model->find($id);

        if (!$product) {
            return $this->sendError('Product not found', null, 404);
        }

        return $this->sendResponse($product, 'Product retrieved successfully');
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if ($this->model->insert($data)) {
            $product = $this->model->find($this->model->getInsertID());
            return $this->sendResponse($product, 'Product created successfully', 201);
        }

        return $this->sendError('Validation Failed', $this->model->errors(), 400);
    }

    public function update($id = null)
    {
        $product = $this->model->find($id);

        if (!$product) {
            return $this->sendError('Product not found', null, 404);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        if ($this->model->update($id, $data)) {
            $updatedProduct = $this->model->find($id);
            return $this->sendResponse($updatedProduct, 'Product updated successfully');
        }

        return $this->sendError('Validation Failed', $this->model->errors(), 400);
    }

    public function delete($id = null)
    {
        $product = $this->model->find($id);

        if (!$product) {
            return $this->sendError('Product not found', null, 404);
        }

        if ($this->model->delete($id)) {
            return $this->sendResponse(new \stdClass(), 'Product deleted successfully');
        }

        return $this->sendError('Failed to delete product', null, 500);
    }
}
