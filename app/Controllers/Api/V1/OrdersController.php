<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class OrdersController extends BaseApiController
{
    protected $modelName = OrderModel::class;
    protected $format    = 'json';

    public function index()
    {
        $orders = $this->model->findAll();
        $orderItemModel = new OrderItemModel();

        foreach ($orders as &$order) {
            $order['items'] = $orderItemModel->where('order_id', $order['id'])->findAll();
        }

        return $this->sendResponse($orders, 'Orders retrieved successfully');
    }

    public function show($id = null)
    {
        $order = $this->model->find($id);

        if (!$order) {
            return $this->sendError('Order not found', null, 404);
        }

        $orderItemModel = new OrderItemModel();
        $order['items'] = $orderItemModel->where('order_id', $id)->findAll();

        return $this->sendResponse($order, 'Order retrieved successfully');
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (empty($data['user_id']) || empty($data['items']) || !is_array($data['items'])) {
            return $this->sendError('Validation Failed', ['error' => 'user_id and an array of items are required'], 400);
        }

        $userModel = new UserModel();
        if (!$userModel->find($data['user_id'])) {
            return $this->sendError('Validation Failed', ['user_id' => 'Invalid user_id'], 400);
        }

        $productModel = new ProductModel();
        $orderItemModel = new OrderItemModel();
        
        $db = \Config\Database::connect();
        $db->transStart();

        $totalAmount = 0;
        $processedItems = [];

        foreach ($data['items'] as $item) {
            if (empty($item['product_id']) || empty($item['quantity'])) {
                $db->transRollback();
                return $this->sendError('Validation Failed', ['items' => 'product_id and quantity are required for each item'], 400);
            }

            $product = $productModel->find($item['product_id']);
            if (!$product) {
                $db->transRollback();
                return $this->sendError('Validation Failed', ['items' => "Product ID {$item['product_id']} not found"], 400);
            }

            if ($product['stock'] < $item['quantity']) {
                $db->transRollback();
                return $this->sendError('Validation Failed', ['items' => "Insufficient stock for product ID {$item['product_id']}"], 400);
            }

            $subtotal = $product['price'] * $item['quantity'];
            $totalAmount += $subtotal;

            $processedItems[] = [
                'product_id' => $product['id'],
                'quantity'   => $item['quantity'],
                'price'      => $product['price']
            ];

            $productModel->update($product['id'], ['stock' => $product['stock'] - $item['quantity']]);
        }

        $orderData = [
            'user_id'      => $data['user_id'],
            'status'       => 'pending',
            'total_amount' => $totalAmount
        ];

        $this->model->insert($orderData);
        $orderId = $this->model->getInsertID();

        foreach ($processedItems as &$pItem) {
            $pItem['order_id'] = $orderId;
        }
        $orderItemModel->insertBatch($processedItems);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->sendError('Failed to create order', null, 500);
        }

        $order = $this->model->find($orderId);
        $order['items'] = $orderItemModel->where('order_id', $orderId)->findAll();

        return $this->sendResponse($order, 'Order created successfully', 201);
    }

    public function update($id = null)
    {
        $order = $this->model->find($id);

        if (!$order) {
            return $this->sendError('Order not found', null, 404);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        if (isset($data['status'])) {
            if ($this->model->update($id, ['status' => $data['status']])) {
                $updatedOrder = $this->model->find($id);
                return $this->sendResponse($updatedOrder, 'Order updated successfully');
            }
            return $this->sendError('Validation Failed', $this->model->errors(), 400);
        }

        return $this->sendError('Validation Failed', ['error' => 'Only status update is supported'], 400);
    }

    public function delete($id = null)
    {
        $order = $this->model->find($id);

        if (!$order) {
            return $this->sendError('Order not found', null, 404);
        }

        $orderItemModel = new OrderItemModel();
        $productModel = new ProductModel();
        
        $db = \Config\Database::connect();
        $db->transStart();

        $items = $orderItemModel->where('order_id', $id)->findAll();
        foreach ($items as $item) {
            $product = $productModel->find($item['product_id']);
            if ($product) {
                $productModel->update($product['id'], ['stock' => $product['stock'] + $item['quantity']]);
            }
        }

        $this->model->delete($id);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->sendError('Failed to delete order', null, 500);
        }

        return $this->sendResponse(new \stdClass(), 'Order deleted successfully');
    }
}
