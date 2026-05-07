<?php
namespace App\Http\Controllers;

class HomeController {
    public function index() {
        $data = [
            'judul' => 'Selamat Datang di Web usman',
            'status' => 'Aktif'
        ];
        
        // Mengirim data ke view
        return $data; 
    }
}
?>