<?php
namespace App\Http\Controllers;

class HomeController {
    public function index() {
        $data = [
            'judul' => 'Selamat datang oke',
            'status' => 'Aktif'
        ];
        
        // Mengirim data ke view
        return $data; 
    }
}
?>