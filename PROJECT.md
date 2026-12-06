# Project Coding Instructions

Before making or changing code in this project, read this file and follow its guidance.

## Readable formatting

- Write code in a clear, structured, human-readable style.
- Use normal line breaks and indentation. Do not compress a class, function, or multiple statements onto one line.
- Keep namespace declarations, imports, class declarations, properties, and methods on separate, clearly spaced lines.
- Put method bodies on separate lines, even when they contain only one statement.
- Break long expressions and chained calls across lines when that improves readability.
- Follow the conventions of the language and framework already used by the surrounding code.
- Preserve existing behavior when formatting or refactoring code.
- Avoid unrelated formatting changes when editing a file.

## Before coding

- Read this file before each coding task in this repository.
- Inspect the relevant files and follow their existing project conventions alongside these instructions.

## Environment variables

- Add new environment variables to the bottom of `.env`, inside a commented block marked `# =======START=========` and `# =======END=========`.
- Add the same variable names and safe example values to `.env.example` in the matching marked block.
- Keep the variable names and overall settings in `.env` and `.env.example` synchronized. Do not copy local secrets, API keys, or passwords into `.env.example`.
- Read environment values through a config file; do not call `env()` directly from application code or Blade templates.
