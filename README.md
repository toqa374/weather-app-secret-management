# Weather App Secret Management — Securing API Keys in PHP

A practical cybersecurity demonstration illustrating the risks of hardcoding API keys in source code and how to protect sensitive credentials using environment variables (`.env`), Git ignore rules (`.gitignore`), and server routing restrictions (`router.php`).

---

## Project Overview

This repository contains two versions of a simple PHP Weather Web Application powered by the **OpenWeatherMap API**:

1. **Vulnerable Version (`vulnerability.php`)** — Demonstrates common security mistakes that lead to API key exposure.
2. **Secure Version (`fixed.php` + `router.php`)** — Demonstrates best practices for storing, loading, and protecting API secrets.

---

## Repository Structure

```text
├── fixed.php           # Secure weather application loading API key from .env
├── router.php          # PHP built-in server router blocking access to dot-files (.env, .git)
├── vulnerability.php   # Intentionally vulnerable demo showing API key exposure
├── .gitignore          # Excludes .env from Git tracking
├── .env.example        # Template showing required environment variables (no real secrets)
└── README.md           # Project documentation
Security Comparison: Vulnerable vs. SecureSecurity AspectVulnerable (vulnerability.php)Secure (fixed.php + router.php)API Key StorageHardcoded directly inside PHP (const API_KEY = '...')Stored externally in a local .env file loaded via loadEnv()Version Control (Git)Key gets committed and remains in Git history.env is ignored via .gitignore and never pushed to GitHubError HandlingException messages print the full request URL including appid=<API_KEY>Error messages display only the HTTP status and message without leaking the URLHTML OutputExposes the key inside an HTML <!-- DEBUG: ... --> commentAll debug comments exposing secrets are removedWeb Server AccessHidden files are not explicitly restrictedrouter.php blocks requests to any path starting with . (403 Forbidden)How to Run Locally1. Clone the RepositoryBashgit clone [https://github.com/toqa374/weather-app-secret-management.git](https://github.com/toqa374/weather-app-secret-management.git)
cd weather-app-secret-management
2. Configure Your Environment VariableCreate a .env file in the root directory (or copy .env.example) and add your OpenWeatherMap API key:مقتطف الرمزOPENWEATHER_API_KEY=your_api_key_here
3. Start the PHP Built-in ServerRun the application using router.php so hidden files like .env are protected:Bashphp -S localhost:8000 router.php
4. Test Both VersionsSecure App: Open http://localhost:8000/fixed.phpDot-File Protection Test: Open http://localhost:8000/.env (returns 403 Forbidden)Vulnerable Demo App: Open http://localhost:8000/vulnerability.php (for educational comparison only)Secret Detection & Prevention Toolsgit-secrets: Pre-commit hook used to prevent accidentally committing API keys or passwords into Git.TruffleHog: Secret scanner used to inspect Git commit history for previously exposed credentials.Team MembersToqa Alrawahi (ID: 2316233)Aya said aljahwary (ID: 2316751)Disclaimer: vulnerability.php is included strictly for educational and demonstration purposes. Never deploy hardcoded credentials or verbose error messages in production environments.# weather-app-secret-management
A PHP security demo comparing vulnerable hardcoded API keys with secure secret management using .env, .gitignore, and custom routing (router.php).
