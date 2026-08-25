<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter ini "menjaga pintu" setiap route yang membutuhkan login.
 * Jika session 'logged_in' belum ada, user otomatis dilempar ke halaman login.
 *
 * Bisa juga dipakai untuk membatasi khusus admin dengan menambahkan
 * argument 'admin' di route, contoh:
 *   $routes->group('', ['filter' => 'auth:admin'], function ($routes) { ... });
 *
 * Jika argument 'admin' diberikan, maka selain harus login, session
 * 'is_admin' juga harus bernilai true. Kalau tidak, user akan ditolak
 * dan diarahkan kembali ke halaman utama.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1) Belum login sama sekali -> lempar ke halaman login
        if (! $session->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2) Route ini butuh admin, tapi yang login bukan admin -> tolak akses
        $needsAdmin = is_array($arguments) && in_array('admin', $arguments, true);

        if ($needsAdmin && ! $session->get('is_admin')) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman admin.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada proses setelah response, dikosongkan.
    }
}
