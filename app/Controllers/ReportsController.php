<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ReportsController extends BaseController
{
  public function getReport1()
  {
    return view('Reports/reporte1');
  }
}