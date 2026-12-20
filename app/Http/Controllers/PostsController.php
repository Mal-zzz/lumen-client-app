<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Make request to the Web Service JSON with GET Request.
     *
     * @return \Illuminate\View\View
     */
    public function getRequestJson(Request $request)
    {
        $url = env('API_URL') . '/posts';
        $headers = [
            'Accept: application/json',
            'Authorization: Bearer ' . env('API_TOKEN')
        ];

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Execute
        $result = curl_exec($ch);

        if ($result === false) {
            $error = curl_error($ch);
            curl_close($ch);
            return response("Gagal terhubung ke Web Service: " . $error, 500);
        }
        curl_close($ch);

        $response = json_decode($result, true);

        // ambil isi key 'data' kalau ada, kalau tidak pakai response apa adanya
        $posts = (is_array($response) && isset($response['data'])) ? $response['data'] : $response;

        if (!is_array($response)) {
            return response("Respons Web Service bukan JSON valid:<br><pre>" . htmlspecialchars($result) . "</pre>", 500);
        }

        return view('posts/getRequestJson', ['results' => $posts ?? []]);
    }

    /**
     * Make request to the Web Service JSON with POST Request.
     *
     * @return \Illuminate\View\View
     */
    public function postRequestJson(Request $request)
    {
        $url = env('API_URL') . '/posts';
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . env('API_TOKEN')
        ];
        $data = array(
            "title"   => "Ini adalah Title",
            "content" => "Ini adalah Content",
            "status"  => "published",
            "user_id" => "1"
        );

        // convert to JSON string
        // this because we use content-type application/json with raw body
        // if you use Post Data, dont convert to JSON string
        $dataJSON = json_encode($data);

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Set post data (CURLOPT_POSTFIELDS otomatis membuat request jadi POST)
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);
        // Execute
        $result = curl_exec($ch);

        if ($result === false) {
            $error = curl_error($ch);
            curl_close($ch);
            return response("Gagal terhubung ke Web Service: " . $error, 500);
        }
        curl_close($ch);

        $response = json_decode($result, true);

        // ambil isi key 'data' kalau ada, kalau tidak pakai response apa adanya
        $posts = (is_array($response) && isset($response['data'])) ? $response['data'] : $response;

        if (!is_array($response)) {
            return response("Respons Web Service bukan JSON valid:<br><pre>" . htmlspecialchars($result) . "</pre>", 500);
        }

        return view('posts/postRequestJson', ['result' => $posts ?? []]);
    }





    // ============================ FORM ===========================

    /**
     * Tampilkan form tambah post.
     */
    public function create()
    {
        return view('posts/createPost', [
            'errors' => [],
            'old'    => [],
            'alert'  => null,
        ]);
    }

    /**
     * Terima submit form, lalu POST ke Web Service.
     */
    public function store(Request $request)
    {
        $old = $request->only(['user_id', 'title', 'content', 'status']);

        // Validasi sederhana
        $errors = [];
        if (empty($old['user_id']))  $errors[] = 'User ID wajib diisi.';
        if (empty($old['title']))    $errors[] = 'Title wajib diisi.';
        if (empty($old['content']))  $errors[] = 'Content wajib diisi.';
        if (!in_array($old['status'] ?? '', ['published', 'draft'])) {
            $errors[] = 'Status tidak valid.';
        }

        if (!empty($errors)) {
            return view('posts/createPost', ['errors' => $errors, 'old' => $old, 'alert' => null]);
        }

        $url = env('API_URL', 'http://localhost:8000') . '/posts';
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . env('API_TOKEN'), // sesuaikan dengan autentikasi service kamu
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($old));
        $result   = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($result === false) {
            return view('posts/createPost', [
                'errors' => ['Gagal terhubung ke Web Service: ' . $curlErr],
                'old'    => $old,
                'alert'  => null,
            ]);
        }

        $response = json_decode($result, true);

        if ($httpCode >= 200 && $httpCode < 300) {
            // sukses: kosongkan form
            return view('posts/createPost', [
                'errors' => [],
                'old'    => [],
                'alert'  => 'Post berhasil dibuat.',
            ]);
        }

        // gagal dari sisi API (401, 422, dll)
        $message = is_array($response) && isset($response['message'])
            ? $response['message']
            : 'Request gagal dengan status HTTP ' . $httpCode;

        return view('posts/createPost', [
            'errors' => [$message],
            'old'    => $old,
            'alert'  => null,
        ]);
    }
}
