<?php

class Upload
{
    private const ALLOWED = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public static function certificate(?array $file): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Falha no upload do arquivo.');
        }

        if (($file['size'] ?? 0) > (int) Config::get('MAX_UPLOAD_SIZE', 5242880)) {
            throw new RuntimeException('Arquivo excede o tamanho maximo permitido.');
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp) ?: '';
        if (!isset(self::ALLOWED[$mime])) {
            throw new RuntimeException('Tipo de arquivo nao permitido.');
        }

        $dir = (string) Config::get('UPLOAD_DIR');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = sha1((string) microtime(true) . random_bytes(12)) . '.' . self::ALLOWED[$mime];
        $destination = rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $name;

        if (!move_uploaded_file($tmp, $destination)) {
            throw new RuntimeException('Nao foi possivel salvar o arquivo enviado.');
        }

        return $name;
    }
}
