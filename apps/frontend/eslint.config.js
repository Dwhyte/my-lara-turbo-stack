import tseslint from 'typescript-eslint'
import globals from 'globals'
import vueParser from 'vue-eslint-parser'

/**
 * Identifier length only (see `.cursor/rules/identifiers.mdc`).
 * We intentionally do not extend `eslint-plugin-vue` presets here — those add style / Vue rules
 * unrelated to naming. Vue SFCs still parse via `vue-eslint-parser` + TypeScript in `<script>`.
 */
export default tseslint.config(
  {
    ignores: ['dist/**', 'node_modules/**', 'src/generated/**', '**/route-map.d.ts'],
  },
  {
    files: ['src/**/*.ts'],
    languageOptions: {
      ecmaVersion: 'latest',
      sourceType: 'module',
      parser: tseslint.parser,
      globals: {
        ...globals.browser,
      },
    },
    rules: {
      'id-length': [
        'error',
        {
          min: 2,
          properties: 'never',
          exceptions: ['_', 'e'],
        },
      ],
    },
  },
  {
    files: ['src/**/*.vue'],
    languageOptions: {
      ecmaVersion: 'latest',
      sourceType: 'module',
      parser: vueParser,
      parserOptions: {
        parser: tseslint.parser,
      },
      globals: {
        ...globals.browser,
        definePage: 'readonly',
      },
    },
    rules: {
      'id-length': [
        'error',
        {
          min: 2,
          properties: 'never',
          exceptions: ['_', 'e'],
        },
      ],
    },
  }
)
