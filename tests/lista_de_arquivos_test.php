<?php

// Diretório base a ser vasculhado
$directory = '/home/walmirsilva/growthcodeoficial/KaririCode-Framework/kariricode-query/tests';

// Caminho para o arquivo de saída
$outputFile = 'lista_de_arquivos_tests.txt';

// Função para percorrer o diretório recursivamente e copiar conteúdo dos arquivos

// Função para percorrer o diretório recursivamente e copiar conteúdo dos arquivos
function scanDirectoryAndCopyContent($dir, &$outputFileHandle)
{
    $files = scandir($dir);
    foreach ($files as $file) {
        if ('.' != $file && '..' != $file) {
            $filePath = $dir . '/' . $file;
            if (is_dir($filePath)) {
                scanDirectoryAndCopyContent($filePath, $outputFileHandle);
            } else {
                // Verifica se o tamanho do arquivo é maior que zero
                if (filesize($filePath) > 0) {
                    // Abre o arquivo atual para leitura
                    $fileHandle = fopen($filePath, 'r');
                    if ($fileHandle) {
                        // Lê o conteúdo do arquivo
                        $content = fread($fileHandle, filesize($filePath));
                        fwrite($outputFileHandle, $content . "\n\n");
                        // Fecha o arquivo atual
                        fclose($fileHandle);
                    } else {
                        echo "Não foi possível abrir o arquivo: $filePath\n";
                    }
                } else {
                    echo "Arquivo vazio: $filePath\n";
                }
            }
        }
    }
}

// Abre o arquivo de saída para escrita
$outputFileHandle = fopen($outputFile, 'w');

if (!$outputFileHandle) {
    exit("Não foi possível abrir o arquivo de saída para escrita: $outputFile\n");
}

// Executa a função para escanear o diretório e copiar conteúdo dos arquivos
scanDirectoryAndCopyContent($directory, $outputFileHandle);

// Fecha o arquivo de saída
fclose($outputFileHandle);

echo "Arquivo gerado com sucesso: $outputFile\n";
