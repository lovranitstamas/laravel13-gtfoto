<?php

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;

return [
  AppServiceProvider::class,
  Maatwebsite\Excel\ExcelServiceProvider::class,
  //Added to fortify service
  FortifyServiceProvider::class,
];
