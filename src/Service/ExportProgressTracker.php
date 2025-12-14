<?php

namespace App\Service;

class ExportProgressTracker
{
    private string $progressFile;
    
    public function __construct(string $exportId)
    {
        $progressDir = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'progress';
        if (!is_dir($progressDir)) {
            @mkdir($progressDir, 0755, true);
        }
        $this->progressFile = $progressDir . DIRECTORY_SEPARATOR . 'export_' . $exportId . '.json';
    }
    
    public function start(int $totalSteps): void
    {
        $this->update(0, $totalSteps, 'Initialisation de l\'export...');
    }
    
    public function update(int $currentStep, int $totalSteps, string $message, array $data = []): void
    {
        $progress = [
            'current_step' => $currentStep,
            'total_steps' => $totalSteps,
            'percentage' => $totalSteps > 0 ? round(($currentStep / $totalSteps) * 100) : 0,
            'message' => $message,
            'data' => $data,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        file_put_contents($this->progressFile, json_encode($progress));
    }
    
    public function complete(string $downloadUrl, string $fileName): void
    {
        $progress = [
            'current_step' => 100,
            'total_steps' => 100,
            'percentage' => 100,
            'message' => 'Export terminé avec succès !',
            'completed' => true,
            'download_url' => $downloadUrl,
            'file_name' => $fileName,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        file_put_contents($this->progressFile, json_encode($progress));
    }
    
    public function error(string $error): void
    {
        $progress = [
            'current_step' => 0,
            'total_steps' => 100,
            'percentage' => 0,
            'message' => $error,
            'error' => true,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        file_put_contents($this->progressFile, json_encode($progress));
    }
    
    public function getProgress(): ?array
    {
        if (!file_exists($this->progressFile)) {
            return null;
        }
        
        $content = file_get_contents($this->progressFile);
        return json_decode($content, true);
    }
    
    public function cleanup(): void
    {
        if (file_exists($this->progressFile)) {
            @unlink($this->progressFile);
        }
    }
    
    public static function generateExportId(): string
    {
        return uniqid('exp_', true);
    }
}
