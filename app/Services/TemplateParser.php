<?php

namespace App\Services;

class TemplateParser
{
    /**
     * Parse template content and replace variables
     */
    public function parse(string $template, array $variables): string
    {
        $content = $template;
        
        foreach ($variables as $key => $value) {
            $content = str_replace('{' . $key . '}', $value, $content);
        }
        
        return $content;
    }

    /**
     * Extract variables from template content
     */
    public function extractVariables(string $template): array
    {
        preg_match_all('/\{(\w+)\}/', $template, $matches);
        return array_unique($matches[1]);
    }

    /**
     * Validate that all required variables are provided
     */
    public function validateVariables(string $template, array $providedVariables): bool
    {
        $requiredVariables = $this->extractVariables($template);
        $providedKeys = array_keys($providedVariables);
        
        $missingVariables = array_diff($requiredVariables, $providedKeys);
        
        if (!empty($missingVariables)) {
            throw new \Exception('Missing required variables: ' . implode(', ', $missingVariables));
        }
        
        return true;
    }

    /**
     * Get preview of template with sample data
     */
    public function getPreview(string $template, array $sampleData = []): string
    {
        $preview = $template;
        
        foreach ($sampleData as $key => $value) {
            $preview = str_replace('{' . $key . '}', $value, $preview);
        }
        
        // Replace any remaining variables with placeholders
        $preview = preg_replace('/\{\w+\}/', '[VAR]', $preview);
        
        return $preview;
    }
}
