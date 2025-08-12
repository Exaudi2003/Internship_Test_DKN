<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BankController extends Controller
{
    private $filePath = 'data/tabungan.txt'; // Lokasi utama file aktif

    public function __construct()
    {
        // Pastikan file utama tersedia, jika tidak buat contoh
        if (!Storage::disk('local')->exists($this->filePath)) {
            Storage::disk('local')->makeDirectory('data');
            $sample = [
                "Nomor Rekening|Nama|Saldo Tabungan",
                "0010203001|Mulyono Sutarmono|133000000",
                "0010203002|Yana Mulyana|0",
                "0010203003|Mulyani Pertiwi|2250000"
            ];
            Storage::disk('local')->put($this->filePath, implode("\n", $sample));
        }
    }

    private function readFile()
    {
        $contents = Storage::disk('local')->get($this->filePath);
        $lines = preg_split('/\r\n|\n|\r/', trim($contents));

        if (count($lines) === 0) {
            return ['headers' => [], 'rows' => []];
        }

        $headers = array_map('trim', explode('|', array_shift($lines)));
        $rows = [];

        foreach ($lines as $line) {
            if (trim($line) === '') continue;
            $cells = array_map('trim', explode('|', $line));
            $assoc = [];
            foreach ($headers as $i => $h) {
                $assoc[$h] = $cells[$i] ?? '';
            }
            $rows[] = $assoc;
        }

        return ['headers' => $headers, 'rows' => $rows];
    }

    public function read()
    {
        $data = $this->readFile();
        return view('read', $data);
    }

    public function edit()
    {
        $data = $this->readFile();
        return view('edit', $data);
    }

    public function update(Request $request)
    {
        $headers = $request->input('headers', []);
        $rowsInput = $request->input('rows', []);

        $lines = [];
        if (!empty($headers)) {
            $lines[] = implode('|', $headers);
        }

        foreach ($rowsInput as $row) {
            $cells = [];
            $allEmpty = true;
            foreach ($headers as $h) {
                $val = isset($row[$h]) ? $row[$h] : '';
                $val = str_replace('|', ' ', $val);
                $val = trim($val);
                if ($val !== '') $allEmpty = false;
                $cells[] = $val;
            }
            if ($allEmpty) continue;
            $lines[] = implode('|', $cells);
        }

        Storage::disk('local')->put($this->filePath, implode("\n", $lines) . "\n");

        return redirect()->route('read')->with('success', 'Data berhasil disimpan!');
    }

    public function uploadForm()
    {
        return view('upload');
    }

    public function uploadFile(Request $request)
    {
        $request->validate([
            'txtfile' => 'required|file|mimes:txt|max:2048',
        ]);

      
        Storage::disk('local')->makeDirectory('data');

    
        $request->file('txtfile')->storeAs('data', 'tabungan.txt', 'local');

    
        $timestamp = now()->format('Y-m-d_H-i-s');
        $request->file('txtfile')->storeAs('data', "tabungan_{$timestamp}.txt", 'local');

        return redirect()->route('read')->with('success', 'File berhasil diupload dan disimpan ke storage!');
    }
}
