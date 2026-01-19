<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;

class ImportService
{
    public function import(string $filePath, array $rules, callable $mapper, callable $creator)
    {
        $rows = array_map(fn($line) => str_getcsv($line, ';'), file($filePath));

        if (count($rows) < 2) {
            return 0;
        }

        $rows[0][0] = preg_replace('/^\xEF\xBB\xBF/', '', $rows[0][0]);
        $header = array_map('trim', array_shift($rows));

        $created = 0;
        $errors = [];

        foreach ($rows as $lineNumber => $row) {
            if (count($row) < count($header)) {
                continue;
            }

            $data = array_combine($header, $row);
//            $validator = Validator::make($data, $rules, [
//                'email.unique' => "Email {$data['email']} уже существует"
//            ]);
//
//            if ($validator->fails()) {
//                $errors[$lineNumber + 2] = $validator->errors()->all();
//                continue;
//            }

            $creator($mapper($data));
            $created++;
        }

        return $created;
    }
}
