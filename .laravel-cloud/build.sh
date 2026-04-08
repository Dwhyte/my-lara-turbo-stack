#!/bin/bash
# Laravel Cloud monorepo build script
# Deploys apps/api (Laravel) - paste this into Laravel Cloud Environment > Build settings

set -e

# Step 1: Create a temporary directory
mkdir -p /tmp/monorepo_tmp

# Step 2: Move app subdirectories to temp (mv preserves name: apps/api -> /tmp/monorepo_tmp/api)
mv apps/api /tmp/monorepo_tmp/ 2>/dev/null || true
mv apps/frontend /tmp/monorepo_tmp/ 2>/dev/null || true

# Step 3: Copy api contents into root (per Laravel Cloud monorepo docs)
cp -Rf /tmp/monorepo_tmp/api/{.,}* .

# Step 4: Clean up
rm -rf /tmp/monorepo_tmp

# Step 5: Proceed with standard Laravel build
composer install --no-dev
npm install
npm run build
