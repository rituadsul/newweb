<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MessageService;

class MessageServiceController extends Controller
{
    public function __construct(protected MessageService $message){

    }

    public function index()
    {
        $data = $this->message->getmessage();
        return $data;
    }
}
