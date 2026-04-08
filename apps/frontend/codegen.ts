import type { CodegenConfig } from '@graphql-codegen/cli'
import { config as loadEnv } from 'dotenv'
import { resolve } from 'node:path'
import { fileURLToPath } from 'node:url'

const __dirname = fileURLToPath(new URL('.', import.meta.url))
loadEnv({ path: resolve(__dirname, '.env') })
loadEnv({ path: resolve(__dirname, '.env.local') })

/** Local HTTPS (e.g. mkcert) — opt in so production URLs still verify normally. */
if (process.env.GRAPHQL_CODEGEN_TLS_INSECURE === '1') {
  process.env.NODE_TLS_REJECT_UNAUTHORIZED = '0'
}

const schemaUrl =
  process.env.VITE_API_URL?.trim() || 'https://api.my-lara-turbo-stack.test/graphql'

const config: CodegenConfig = {
  schema: schemaUrl,
  documents: ['src/features/**/graphql.ts'],
  ignoreNoDocuments: true,
  generates: {
    'src/generated/graphql.ts': {
      plugins: ['typescript', 'typescript-operations'],
      config: {
        useTypeImports: true,
        skipTypename: false,
        enumsAsTypes: true,
        avoidOptionals: {
          field: true,
          inputValue: false,
          object: false,
          defaultValue: false,
        },
        scalars: {
          DateTime: 'string',
          JSON: 'Record<string, unknown>',
          Upload: 'File',
        },
      },
    },
  },
}

export default config
