<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GetController extends BaseController
{
    public function index($param)
    {
        $data = [
            'username'=>"anik",
            'password'=>'123456',
            'param'=>$param,

        ];
       return view('login', $data);

    }

    public function paramInt($param)
    {
        echo "<h1>your id is: {$param}</h1>";
    }

    public function doubleParam($param1, $param2)
    {
        $text = <<<TEXT
        
        <h1>Your Details here:</h1>
        <h2>Your Name is : {$param1}</h2>
        <h2>Your ID is : {$param2}</h2>

TEXT;
        echo $text."\n";

    }

    public  function query()
    {
        $product_id = $this->request->getVar('id');
        $product_price = $this->request->getVar('price');

        $text = <<<TEXT
<h1>your product id is: {$product_id}</h1>
<h1>your product price is: {$product_price}</h1>
TEXT;
        echo $text."\n";

    }


}
