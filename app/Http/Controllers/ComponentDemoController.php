<?php

namespace App\Http\Controllers;

use app\Services\GreetingService;
use app\Services\MathService;
use app\Services\InfoService;

class ComponentDemoController extends Controller
{
    public function index(
        GreetingService $greet,
        MathService $math,
        InfoService $info,
        
    ){
        return [
            "info" =>$info->getSystemInfo(),
            "greeting"=>$greet->greet("Student"),
            "sum"=> $math->add(10, 20)
        ];
    }
}
