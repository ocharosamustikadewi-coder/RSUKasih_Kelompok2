<?php
namespace App\Http\Controllers;

class ContactController extends Controller
{
    public function index()
    {
        return view('kontak'); // arahkan ke resources/views/kontak.blade.php
    }
}
?>