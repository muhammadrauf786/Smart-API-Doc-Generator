<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RouteReflector;
use OpenAI;
use Illuminate\Support\Facades\File;

class GenerateApiDocs extends Command
{
    protected $signature = 'api:docs';
    protected $description = 'Scan API routes and use AI to generate a swagger.yaml file.';

    public function handle(RouteReflector $reflector)
    {
        $this->info("Scanning API routes via Reflection...");
        
        $routesData = $reflector->getApiRoutesData();

        if (empty($routesData)) {
            $this->error("No API routes found.");
            return 1;
        }

        $this->info("Found " . count($routesData) . " API routes. Calling LLM for deduction...");

        $client = OpenAI::client(env('OPENAI_API_KEY', 'mock'));

        $prompt = "You are a senior API architect. I will provide a list of API routes with their raw PHP Controller and FormRequest code. " .
                  "Deduce the required parameters, validation rules, and response types. " .
                  "Generate a valid OpenAPI 3.0 YAML document (`swagger.yaml`). Return ONLY the raw YAML, no markdown wrappers.\n\n" .
                  "Routes Data:\n" . json_encode($routesData);

        try {
            if (env('OPENAI_API_KEY', 'mock') === 'mock') {
                $yaml = "openapi: 3.0.0\ninfo:\n  title: Mock API\n  version: 1.0.0\npaths:\n  /api/test:\n    get:\n      responses:\n        '200':\n          description: OK";
            } else {
                $result = $client->chat()->create([
                    'model' => 'gpt-3.5-turbo-16k', // Large context needed for code
                    'messages' => [['role' => 'user', 'content' => $prompt]]
                ]);
                $yaml = $result->choices[0]->message->content;
            }

            // Clean up possible markdown
            $yaml = preg_replace('/```yaml|```/', '', trim($yaml));
            
            $path = public_path('swagger.yaml');
            File::put($path, $yaml);

            $this->info("API Documentation generated successfully at: public/swagger.yaml");

        } catch (\Exception $e) {
            $this->error("Failed to generate docs: " . $e->getMessage());
        }

        return 0;
    }
}
