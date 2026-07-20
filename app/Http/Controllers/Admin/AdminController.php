<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

abstract class AdminController extends Controller
{
    protected function adminView(string $view, array $data = [])
    {
        return view("web.admin.{$view}", array_merge([
            'pageTitle' => '',
            'breadcrumb' => [],
        ], $data));
    }
}
