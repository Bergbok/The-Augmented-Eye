import workersLint from '@cloudflare/oxlint-config/vite-plus';
import { cloudflare } from '@cloudflare/vite-plugin';
import { defineConfig } from 'vite-plus';

export default defineConfig({
    plugins: [cloudflare({ viteEnvironment: { name: 'worker' } })],
    environments: {
        worker: { build: { sourcemap: true } },
    },
    fmt: {
        useTabs: false,
        tabWidth: 4,
        singleQuote: true,
        ignorePatterns: ['src/worker/worker.d.ts'],
    },
    lint: {
        extends: [workersLint],
        env: workersLint.env,
        ignorePatterns: [
            ...workersLint.ignorePatterns,
            'src/javascript/**',
            'src/worker/worker.d.ts',
        ],
        options: { typeAware: true, typeCheck: true },
        overrides: [
            {
                // Workers Logs captures console output from the Worker
                files: ['src/worker/**'],
                rules: {
                    'no-console': ['error', { allow: ['log', 'warn', 'error'] }],
                },
            },
        ],
    },
});
