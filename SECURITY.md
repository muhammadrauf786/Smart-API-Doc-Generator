# Security Policy

Supported version: v0.1.0, the initial public release.

This prototype sends raw controller and FormRequest source code to an external model in one prompt, with no redaction or internal route exclusion, and writes unvalidated YAML to a public path. Mock mode overwrites the same file and failures exit with success. Do not run it against a production codebase or publish its output until privacy controls, OpenAPI validation, completeness reporting, and safe writing are built. Report security concerns privately through https://muhammadrauf.com/ai-solutions/ with synthetic reproduction details only.
