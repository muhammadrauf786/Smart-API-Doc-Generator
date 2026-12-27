# Smart API Doc Generator: Laravel OpenAPI Sketch

A Laravel Artisan command sketch that reflects over API routes, reads each controller method and its first FormRequest, sends that code to a model, and writes an OpenAPI YAML file.

Write-up with honest limits: https://muhammadrauf.com/laravel-openapi-generator-api-documentation-yaml/

## Honest scope first

This is a sketch, not a documentation generator to publish from. The output is unvalidated model text. Review and validate it before anyone builds a client against it.

- The YAML is never checked. It is not parsed, not validated against the OpenAPI schema, not linted, and never compared with the actual route list. Invented endpoints, missing endpoints, wrong verbs, and guessed schemas all pass. An empty reply or refusal becomes the documentation file with a success message. Fully compliant is not earned by this code.
- Routes disappear silently. Closure routes are skipped, multi-verb routes keep only the first verb, and reflection failures are swallowed with no skipped list. The committed sample route points at an example controller that does not exist, so it vanishes without a word.
- Reflection reads the method, not the contract. Docblocks and attributes above the method are excluded. Traits, parent classes, DTOs, JsonResource classes, enums, casts, policies, and service layer validation are never read, so response schemas must be guessed.
- Route metadata is thrown away. Middleware, authentication, scopes, throttle limits, parameter constraints, route model binding, domain, and route names are not captured, so security schemes cannot be documented from facts.
- One giant prompt carries raw code. Every controller method and FormRequest file goes to an external model in a single request, with no chunking, token budget, redaction, internal route exclusion, or consent notice. The result is written to the public directory, exposing your full API surface.
- Mock mode overwrites the real file. Without a key, a fixed one endpoint mock document replaces the same public file, while the command output still announces success with no mock warning.
- Failure still exits success. Provider errors are printed but the command returns 0, so CI passes on broken generation. Only an empty route list fails.
- It is not yet a package. The composer file declares a project, with no service provider, package discovery, publishable configuration, or Swagger UI route. The Laravel shell is missing: no artisan, bootstrap, configuration, environment example, sample controller, views, lockfile, or tests. The front controller is a mock requiring a bootstrap file that does not exist.
- Typed signatures can crash the scan. Union or intersection typed parameters break the FormRequest finder, and only exceptions are caught, not errors.

## What is in the code

- GenerateApiDocs Artisan command with the api:docs signature.
- RouteReflector service that walks registered routes and slices controller method source.
- Sample API and web route files.
- Requirements document and mock front controller.

## Installation

The committed code cannot assemble until the missing Laravel shell, configuration, environment example, and sample controller are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Smart-API-Doc-Generator.git
cd Smart-API-Doc-Generator
composer install
```

Use a throwaway application with synthetic endpoints. Never run it against a production codebase until redaction, internal route exclusion, validation, and safe writing are built, because raw source code is sent to an external model and the result is written to a public path.

## Configuration

Environment variable name referenced by the code:

- `OPENAI_API_KEY`

No environment example or boot time validation is committed. The key is read directly from the environment with mock as the default, which breaks under Laravel configuration caching. The model name is hardcoded with no timeout, retry, or cost ceiling configuration.

## Testing

No test suite is committed. Before real use, add fixture routes covering closures, multi-verb routes, missing controllers, union typed parameters, FormRequests, JsonResources, authenticated and internal endpoints, then tests for YAML parsing, OpenAPI validation, route completeness, mock labelling, failure exit codes, and safe file writing.

Dependencies, Laravel, and model calls were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Assemble the Laravel shell or convert to a real package with provider, configuration, sample controller, lockfile, and tests.
2. Make reflection complete and loud: every route accounted for, skipped routes listed, all verbs, middleware, constraints, binding, resources, enums, and docblocks captured.
3. Generate the OpenAPI skeleton deterministically from framework metadata. Use the model only for descriptions and examples, per operation, with redaction and exclusions.
4. Validate before writing: YAML parse, OpenAPI validation, lint, and documented operations diffed against the route table. Fail on mismatch.
5. Write safely: dry run, diff preview, backup, atomic replace, mock output separate, failure exit codes CI can trust.
6. Add documentation drift detection in CI.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Synthetic endpoints only in issues, tests, and examples.

## License

MIT, see [LICENSE](LICENSE).
