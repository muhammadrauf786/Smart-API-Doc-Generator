# Product Requirements Document (PRD)

**Project Title:** Smart API Doc Generator
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** Backend Developers, API Consumers.

## 1. Executive Summary & Objective
Developers hate writing API documentation. The "Smart API Doc Generator" is an Artisan command that scans all routes in `routes/api.php` and the corresponding Controller methods. It passes the raw PHP code to the LLM, which automatically deduces the required parameters, response formats, and generates a fully compliant OpenAPI/Swagger YAML file.

## 2. Core Features & Capabilities
- **Route Reflection:** Uses Laravel's `Route::getRoutes()` and PHP's `ReflectionClass` to read the source code of the controller methods without executing them.
- **AI Deduction:** The LLM reads the controller logic (e.g., `$request->validate(['email' => 'required'])`) to figure out what the API expects.
- **Swagger Export:** Outputs a `swagger.yaml` file that can be rendered using the Swagger UI package.

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11.
- **Paradigm:** Automated Documentation / AST parsing.
- **Dependencies:** `openai-php/client`, `darkaonline/l5-swagger` (optional for UI).

### 3.1 Required Directory Structure
```text
Smart_API_Doc_Generator/
├── Smart_API_Doc_Generator_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Console/Commands/GenerateApiDocs.php
│   └── Services/RouteReflector.php
├── public/
│   └── index.php
└── routes/
    ├── api.php
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "Developer Tools" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Init Smart API Doc Generator`.
  - **Commit 2:** Message: `Implement Reflection API for route parsing`.
  - **Commit 3:** Message: `Add LLM parameter deduction and Swagger YAML export`.

## 5. Security & Edge Cases
- **Custom Form Requests:** In modern Laravel, validation is often moved out of the Controller into a `FormRequest` class. The `RouteReflector` MUST be smart enough to inspect the method signature, find the `FormRequest` class, and pass *that* code to the LLM as well, otherwise the AI won't know what the parameters are.
