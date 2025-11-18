<?php

namespace App\Http\Controllers;

use App\DataTables\OrdersDataTable; 

class OrderController extends Controller
{
    public function index(OrdersDataTable $dataTable)
    {
        return $dataTable->render('orders.index');
    }
}
