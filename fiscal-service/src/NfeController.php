<?php
require_once __DIR__ . '/NfeService.php';

class NfeController
{
    private NfeService $service;

    public function __construct()
    {
        $this->service = new NfeService();
    }

    public function emitir(array $body): array
    {
        if (empty($body['ref'])) {
            http_response_code(400);
            return ['error' => 'Campo ref é obrigatório'];
        }

        return $this->service->emitirNFe($body);
    }

    public function cancelar(array $body): array
    {
        if (empty($body['chave']) || empty($body['justificativa'])) {
            http_response_code(400);
            return ['error' => 'Campos chave e justificativa são obrigatórios'];
        }

        return $this->service->cancelarNfe($body);
    }

    public function status(string $ref): array
    {
        return $this->service->consultarStatus($ref);
    }

    public function xml(string $ref): void
    {
        $xmlPath = $this->service->getXmlPath($ref);
        if (!$xmlPath || !file_exists($xmlPath)) {
            http_response_code(404);
            echo json_encode(['error' => 'XML não encontrado']);
            return;
        }

        header('Content-Type: application/xml');
        header('Content-Disposition: attachment; filename="nfe-' . $ref . '.xml"');
        readfile($xmlPath);
    }

    public function danfe(string $ref): void
    {
        $pdfPath = $this->service->getDanfePath($ref);
        if (!$pdfPath || !file_exists($pdfPath)) {
            http_response_code(404);
            echo json_encode(['error' => 'DANFE não encontrado']);
            return;
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="danfe-' . $ref . '.pdf"');
        readfile($pdfPath);
    }
}
