# Smart API Doc Generator

A Developer Tools package for Laravel. Stop writing Swagger files by hand. This package introduces an artisan command that scans your `routes/api.php` file, uses PHP Reflection to read your Controllers and FormRequests, and asks an LLM to deduce the expected parameters and responses. It then outputs a fully compliant OpenAPI/Swagger YAML file.

## Features
- **Code Reflection:** Reads raw PHP code without executing it, tracing FormRequest dependencies automatically.
- **LLM Deduction:** Understands validation rules (e.g., `email|required`) and converts them to Swagger schemas.
- **Automated YAML Export:** Generates `swagger.yaml` in your public directory.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Setup environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Set your OpenAI key:
   ```text
   OPENAI_API_KEY="sk-..."
   ```
4. Generate the Docs!
   ```bash
   php artisan api:docs
   ```
