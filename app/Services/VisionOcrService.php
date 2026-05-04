<?php

namespace App\Services;

use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Feature\Type;
use thiagoalessio\TesseractOCR\TesseractOCR;

class VisionOcrService
{

    public function extractText(string $imagePath): string
    {
        if (!file_exists($imagePath)) {
            throw new \Exception("Image not found: " . $imagePath);
        }

        $text = $this->runTesseract($imagePath);

        // if ($this->isWeakText($text)) {
        //     $text = $this->runGoogleVision($imagePath);
        // }

        return $text;
    }

    private function runTesseract(string $imagePath): string
    {
        try {
            return (new TesseractOCR($imagePath))
                ->executable('D:\Tesseract-OCR\tesseract.exe') 
                ->lang('eng')
                ->psm(6) 
                ->oem(3)
                ->run();
        } catch (\Exception $e) {
            return '';
        }
    }

    /**
     * 💰 Google Vision OCR
     */
    // private function runGoogleVision(string $imagePath): string
    // {
    //     $client = new ImageAnnotatorClient([
    //         'keyFilePath' => config('services.google_vision.key'),
    //     ]);

    //     try {
    //         $imageContent = file_get_contents($imagePath);

    //         $response = $client->batchAnnotateImages([
    //             [
    //                 'image' => ['content' => $imageContent],
    //                 'features' => [
    //                     [
    //                         'type' => Type::DOCUMENT_TEXT_DETECTION,
    //                         'model' => 'builtin/latest' // improves receipt accuracy
    //                     ]
    //                 ]
    //             ]
    //         ]);

    //         $result = $response->getResponses()[0];

    //         if ($result->getError()) {
    //             return '';
    //         }

    //         return $result->getFullTextAnnotation()
    //             ? $result->getFullTextAnnotation()->getText()
    //             : '';

    //     } finally {
    //         $client->close();
    //     }
    // }

    /**
     * 🔍 Detect weak OCR result
     */
    // private function isWeakText(string $text): bool
    // {
    //     $text = trim($text);

    //     if (empty($text) || strlen($text) < 20) {
    //         return true;
    //     }

    //     if (preg_match('/[^A-Za-z0-9\s\.\,\-\:\₱]/', $text)) {
    //         return false; 
    //     }

    //     return false;
    // }
}